<?php

namespace Modules\Core\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->get();
        return view('admin.admin-users.list', compact('admins'));
    }

    public function create()
    {
        return view('admin.admin-users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', Password::min(12)->uncompromised()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'admin',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.list')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        if ((int) $id === (int) auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang aktif.');
        }

        User::where('id', $id)->where('role', 'admin')->delete();
        return back()->with('success', 'Akun admin berhasil dihapus.');
    }

    public function lihatPengunjung(Request $request)
    {
        $users = User::where('role', 'user')->orderBy('created_at', 'desc')->get();
        $visitors = \Modules\Core\Models\Visitor::orderBy('visited_at', 'desc')->paginate(15, ['*'], 'page_visitors');

        return view('admin.pengunjung.index', compact('users', 'visitors'));
    }

    public function clearVisitorLogs()
    {
        \Modules\Core\Models\Visitor::truncate();
        return redirect()->route('lihatpengunjung')->with('success', 'Seluruh log kunjungan berhasil dihapus.');
    }

    public function exportPengunjung()
    {
        $users = User::where('role', 'user')->get();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Pengunjung');

        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', 'LAPORAN DATA PENGUNJUNG');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '101B36']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(38);

        $sheet->mergeCells('A2:E2');
        $sheet->setCellValue('A2', 'Portal Teknologi Rekayasa Perangkat Lunak - Sekolah Vokasi IPB University');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(24);

        $sheet->mergeCells('A3:E3');
        $sheet->setCellValue('A3', 'Diekspor pada: ' . now()->translatedFormat('d F Y, H:i:s') . ' WIB');
        $sheet->getStyle('A3')->applyFromArray([
            'font' => ['size' => 9, 'color' => ['rgb' => '4B5565']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ]);

        $columns = ['No', 'Nama', 'Email', 'Role', 'Tanggal Mendaftar'];
        $colLetters = ['A', 'B', 'C', 'D', 'E'];
        $headerRow = 5;

        foreach ($columns as $i => $col) {
            $sheet->setCellValue($colLetters[$i] . $headerRow, $col);
        }

        $sheet->getStyle("A{$headerRow}:E{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '101B36']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => '28334D']]],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        $row = $headerRow + 1;
        $no = 1;
        foreach ($users as $user) {
            $sheet->setCellValue("A{$row}", $no);
            $sheet->setCellValue("B{$row}", ImageUploader::sanitizeSpreadsheetCell($user->name));
            $sheet->setCellValue("C{$row}", ImageUploader::sanitizeSpreadsheetCell($user->email));
            $sheet->setCellValue("D{$row}", ucfirst((string) $user->role));
            $sheet->setCellValue("E{$row}", $user->created_at ? $user->created_at->format('d-m-Y H:i') : '-');

            $bgColor = ($no % 2 === 0) ? 'F6F5F0' : 'FFFFFF';
            $sheet->getStyle("A{$row}:E{$row}")->applyFromArray([
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN, 'color' => ['rgb' => 'DCDAD1']]],
                'alignment' => ['vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(22);
            $row++;
            $no++;
        }

        $footerRow = $row + 1;
        $sheet->mergeCells("A{$footerRow}:E{$footerRow}");
        $sheet->setCellValue("A{$footerRow}", "Total: {$users->count()} pengguna | © " . date('Y') . ' Program Studi TRPL SV IPB');
        $sheet->getStyle("A{$footerRow}")->applyFromArray([
            'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '4B5565']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ]);

        $widths = [6, 26, 32, 12, 20];
        foreach ($colLetters as $i => $letter) {
            $sheet->getColumnDimension($letter)->setWidth($widths[$i]);
        }

        $filename = 'laporan_pengunjung_' . date('Y-m-d_H-i-s') . '.xlsx';
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
