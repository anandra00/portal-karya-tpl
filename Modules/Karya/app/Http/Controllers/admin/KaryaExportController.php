<?php

namespace Modules\Karya\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Support\ImageUploader;
use Modules\Karya\Models\Karya;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class KaryaExportController extends Controller
{
    public function exportExcel()
    {
        $karyas = Karya::with('user')
            ->whereIn('status_validasi', ['accepted', 'rejected'])
            ->orderBy('created_at', 'desc')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Karya');

        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'LAPORAN DATA KARYA MAHASISWA');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '101B36']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(38);

        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', 'Portal Teknologi Rekayasa Perangkat Lunak - Sekolah Vokasi IPB University');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(24);

        $sheet->mergeCells('A3:H3');
        $sheet->setCellValue('A3', 'Diekspor pada: ' . now()->translatedFormat('d F Y, H:i:s') . ' WIB');
        $sheet->getStyle('A3')->applyFromArray([
            'font' => ['size' => 9, 'color' => ['rgb' => '4B5565']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(3)->setRowHeight(20);

        $columns = ['No', 'Judul Karya', 'Tahun', 'Tim Pembuat', 'Kategori', 'Status', 'Pengunggah', 'Tanggal Upload'];
        $colLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        $headerRow = 5;

        foreach ($columns as $i => $col) {
            $sheet->setCellValue($colLetters[$i] . $headerRow, $col);
        }

        $sheet->getStyle("A{$headerRow}:H{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '101B36']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '28334D']]],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        $row = $headerRow + 1;
        $no = 1;
        foreach ($karyas as $karya) {
            $sheet->setCellValue("A{$row}", $no);
            $sheet->setCellValue("B{$row}", ImageUploader::sanitizeSpreadsheetCell($karya->judul));
            $sheet->setCellValue("C{$row}", $karya->tahun);
            $sheet->setCellValue("D{$row}", ImageUploader::sanitizeSpreadsheetCell($karya->tim_pembuat));
            $sheet->setCellValue("E{$row}", ImageUploader::sanitizeSpreadsheetCell($karya->kategori ?? '-'));
            $sheet->setCellValue("F{$row}", ucfirst((string) $karya->status_validasi));
            $sheet->setCellValue("G{$row}", ImageUploader::sanitizeSpreadsheetCell($karya->user->name ?? 'Tidak diketahui'));
            $sheet->setCellValue("H{$row}", $karya->created_at ? $karya->created_at->format('d-m-Y H:i') : '-');

            $bgColor = ($no % 2 === 0) ? 'F6F5F0' : 'FFFFFF';
            $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DCDAD1']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            $statusColor = match ($karya->status_validasi) {
                'accepted' => '067647',
                'rejected' => 'B42318',
                'submission' => 'B54708',
                default => '4B5565',
            };
            $sheet->getStyle("F{$row}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => $statusColor]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            $sheet->getRowDimension($row)->setRowHeight(22);
            $row++;
            $no++;
        }

        $footerRow = $row + 1;
        $sheet->mergeCells("A{$footerRow}:H{$footerRow}");
        $sheet->setCellValue("A{$footerRow}", "Total: {$karyas->count()} karya | © " . date('Y') . " Program Studi TRPL SV IPB");
        $sheet->getStyle("A{$footerRow}")->applyFromArray([
            'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '4B5565']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $widths = [6, 36, 8, 25, 18, 14, 20, 18];
        foreach ($colLetters as $i => $letter) {
            $sheet->getColumnDimension($letter)->setWidth($widths[$i]);
        }

        $filename = 'laporan_karya_' . date('Y-m-d_H-i-s') . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
