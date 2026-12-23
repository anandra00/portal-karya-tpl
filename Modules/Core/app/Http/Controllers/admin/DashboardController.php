<?php

namespace Modules\Core\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class DashboardController extends Controller
{
    public function index()
    {
        $ajuan_karya = \Modules\Karya\Models\Karya::where('status_validasi', 'submission')->count();
        $karya_terunggah = \Modules\Karya\Models\Karya::where('status_validasi', 'accepted')->count();

        $pengunjung = null;
        try {
            $pengunjung = Redis::get('visitor_count');
        } catch (\Throwable $e) {
            // Redis opsional
        }

        if (is_null($pengunjung)) {
            $pengunjung = \Modules\Core\Models\Visitor::count();
            try {
                Redis::set('visitor_count', $pengunjung);
            } catch (\Throwable $e) {
                // Abaikan bila Redis tidak tersedia
            }
        }

        $karya_by_kategori = \Modules\Karya\Models\Karya::selectRaw('kategori, count(*) as count')
            ->where('status_validasi', 'accepted')
            ->groupBy('kategori')
            ->get()
            ->toArray();

        $data = \Modules\Core\Models\Visitor::selectRaw('DATE(visited_at) as date, count(*) as count')
            ->where('visited_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $kunjungan_harian = [];
        for ($i = 6; $i >= 0; $i--) {
            $dateStr = now()->subDays($i)->format('Y-m-d');
            $formattedDate = now()->subDays($i)->translatedFormat('d M');
            $match = $data->firstWhere('date', $dateStr);
            $kunjungan_harian[] = [
                'label' => $formattedDate,
                'count' => $match ? $match->count : 0,
            ];
        }

        $visitor_devices = Cache::remember('visitor_devices_stats', 300, function () {
            $userAgents = \Modules\Core\Models\Visitor::select('user_agent')->get();
            $browsers = ['Chrome' => 0, 'Safari' => 0, 'Firefox' => 0, 'Edge' => 0, 'Opera' => 0, 'Lainnya' => 0];
            $devices = ['Desktop' => 0, 'Mobile' => 0, 'Tablet' => 0];

            foreach ($userAgents as $v) {
                $browser = $v->browser;
                $device = $v->device;
                $browsers[isset($browsers[$browser]) ? $browser : 'Lainnya']++;
                if (isset($devices[$device])) {
                    $devices[$device]++;
                }
            }

            return [
                'browsers' => array_filter($browsers, fn ($count) => $count > 0),
                'devices' => array_filter($devices, fn ($count) => $count > 0),
            ];
        });

        $latest_karyas = \Modules\Karya\Models\Karya::orderBy('created_at', 'desc')->limit(5)->get();
        $latest_activities = \Modules\Core\Models\ActivityLog::orderBy('created_at', 'desc')->limit(5)->get();

        $telemetry = Cache::remember('telemetry_data', 300, function () {
            $disk_path = base_path();
            $disk_total = @disk_total_space($disk_path);
            $disk_free = @disk_free_space($disk_path);

            $formatBytes = function (float $bytes): string {
                $units = ['B', 'KB', 'MB', 'GB', 'TB'];
                $bytes = max($bytes, 0);
                $pow = $bytes > 0 ? floor(log($bytes) / log(1024)) : 0;
                $pow = min($pow, count($units) - 1);
                $bytes /= pow(1024, $pow);
                return round($bytes, 1) . ' ' . $units[$pow];
            };

            $diskAvailable = ($disk_total !== false && $disk_total > 0 && $disk_free !== false);
            $diskUsed = $diskAvailable ? ($disk_total - $disk_free) : 0;
            $diskPercent = $diskAvailable ? round(($diskUsed / $disk_total) * 100, 1) : null;

            try {
                DB::connection()->getPdo();
                $db_status = 'Connected';
            } catch (\Throwable $e) {
                $db_status = 'Disconnected';
            }

            $driver = DB::connection()->getDriverName();
            $driverLabel = match ($driver) {
                'sqlite' => 'SQLite',
                'mysql' => 'MySQL',
                'mariadb' => 'MariaDB',
                'pgsql' => 'PostgreSQL',
                default => strtoupper($driver),
            };

            return [
                'disk_available' => $diskAvailable,
                'disk_total' => $diskAvailable ? $formatBytes($disk_total) : 'Tidak tersedia',
                'disk_free' => $diskAvailable ? $formatBytes($disk_free) : 'Tidak tersedia',
                'disk_used' => $diskAvailable ? $formatBytes($diskUsed) : 'Tidak tersedia',
                'disk_used_percent' => $diskPercent,
                'db_status' => $db_status,
                'db_driver' => $driverLabel,
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'server_os' => PHP_OS_FAMILY,
                'laravel_env' => app()->environment(),
            ];
        });

        return view('admin.dashboard', compact(
            'ajuan_karya',
            'karya_terunggah',
            'pengunjung',
            'karya_by_kategori',
            'kunjungan_harian',
            'visitor_devices',
            'latest_karyas',
            'latest_activities',
            'telemetry'
        ));
    }

    public function backupDatabase()
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            if (!$dbPath || !is_file($dbPath)) {
                return back()->with('error', 'Berkas database SQLite tidak ditemukan.');
            }
            $filename = 'backup_portal_trpl_' . date('Y-m-d_H-i-s') . '.sqlite';
            return response()->streamDownload(function () use ($dbPath) {
                $stream = fopen($dbPath, 'rb');
                if ($stream !== false) {
                    fpassthru($stream);
                    fclose($stream);
                }
            }, $filename, [
                'Content-Type' => 'application/octet-stream',
            ]);
        }

        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            return back()->with('error', 'Backup otomatis belum didukung untuk driver database: ' . $driver);
        }

        $databaseName = (string) config("database.connections.{$driver}.database");
        $filename = 'backup_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $databaseName) . '_' . date('Y-m-d_H-i-s') . '.sql';

        $headers = [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($databaseName) {
            $tables = DB::select('SHOW TABLES');
            $file = fopen('php://output', 'w');

            fwrite($file, "-- Database Backup for {$databaseName}\n");
            fwrite($file, '-- Generated on ' . date('Y-m-d H:i:s') . " WIB\n\n");

            foreach ($tables as $table) {
                $tableName = array_values((array) $table)[0];
                $safeTable = '`' . str_replace('`', '``', (string) $tableName) . '`';

                fwrite($file, "-- Table structure for {$safeTable}\n");
                $createTable = DB::select("SHOW CREATE TABLE {$safeTable}");
                $createTableArray = (array) $createTable[0];
                fwrite($file, "DROP TABLE IF EXISTS {$safeTable};\n");
                fwrite($file, $createTableArray['Create Table'] . ";\n\n");

                $rows = DB::table($tableName)->get();
                if ($rows->count() > 0) {
                    fwrite($file, "-- Dumping data for table {$safeTable}\n");
                    foreach ($rows as $row) {
                        $values = array_map(function ($value) {
                            if (is_null($value)) {
                                return 'NULL';
                            }
                            return DB::connection()->getPdo()->quote((string) $value);
                        }, (array) $row);

                        fwrite($file, "INSERT INTO {$safeTable} VALUES (" . implode(', ', $values) . ");\n");
                    }
                    fwrite($file, "\n");
                }
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
