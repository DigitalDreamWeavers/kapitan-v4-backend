<?php

namespace App\Exports\BarangayDocument;

use App\Models\BarangayTemplate;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;

class BarangayDocumentReportExport implements FromQuery, WithMapping, WithHeadings, WithEvents, WithTitle, Responsable
{
    use Exportable;
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $filters;
    protected $selectedColumns;

    public function __construct(array $filters = [], array $selectedColumns = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = BarangayTemplate::with([
            'documents' => function ($q) {
                if (!blank($this->filters['date_from'] ?? null) && !blank($this->filters['date_to'] ?? null)) {
                    $q->whereBetween('created_at', [
                        $this->filters['date_from'] . ' 00:00:00',
                        $this->filters['date_to'] . ' 23:59:59'
                    ]);
                }
            }
        ]);

        return $query;
    }

    public function map($template): array
    {
        return [
            $template->name,
            $template->documents->count(),
        ];
    }

    public function headings(): array
    {
        return [
            'Document Name',
            'Count',
        ];
    }

    public function title(): string
    {
        return 'BARANGAY DOCUMENTS';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;
                $colCount = 2;
                $colEnd = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colCount);

                $sheet->insertNewRowBefore(1, 5);

                $sheet->mergeCells("A1:{$colEnd}1");
                $sheet->setCellValue("A1", 'BARANGAY COMPREHENSIVE MANAGEMENT PLATFORM (BCMP)');
                $sheet->getDelegate()->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                        'color' => ['rgb' => '0070C0'],
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $sheet->mergeCells("A2:{$colEnd}2");
                $sheet->setCellValue("A2", 'BARANGAY DOCUMENTS REPORT');
                $sheet->getDelegate()->getStyle('A2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                        'color' => ['rgb' => '000000'],
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $sheet->mergeCells("A3:{$colEnd}3");
                $sheet->setCellValue("A3", 'Data downloaded as of ' . now()->format('M d, Y h:iA'));
                $sheet->getDelegate()->getStyle('A3')->applyFromArray([
                    'font' => [
                        'italic' => true,
                        'size' => 11,
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                foreach (range(1, $colCount) as $colIndex) {
                    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
                    $sheet->getDelegate()->getColumnDimension($colLetter)->setAutoSize(true);
                }

                $headerRow = 5;
                $headerRange = "A{$headerRow}:{$colEnd}{$headerRow}";
                $sheet->getDelegate()->getStyle($headerRange)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '0070C0'],
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                $sheet->freezePane("A6");
            }
        ];
    }
}
