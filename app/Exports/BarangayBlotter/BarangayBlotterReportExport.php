<?php

namespace App\Exports\BarangayBlotter;

use App\Models\BarangayBlotter;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;

class BarangayBlotterReportExport implements FromQuery, WithMapping, WithHeadings, WithEvents, WithTitle, Responsable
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
        $this->selectedColumns = $selectedColumns;
    }

    public function query()
    {
        $query = BarangayBlotter::query()
            ->where('barangay_profile_id', tenant('id'));

        if (!blank($this->filters['date_from'] ?? null) && !blank($this->filters['date_to'] ?? null)) {
            $query->whereBetween('case_filed_date', [
                $this->filters['date_from'],
                $this->filters['date_to']
            ]);
        }

        return $query;
    }

    public function map($blotter): array
    {
        $columns = [];

        foreach ($this->selectedColumns as $column) {
            switch ($column) {
                case 'Filed Date':
                    $columns[] = $blotter->blotter_date;
                    break;
                case 'Complainant':
                    $columns[] = $blotter->complainant_type == 1 ? $blotter->complainantFullName('LN, F. M') : $blotter->complainant_group_name;
                    break;
                case 'Respondent':
                    $columns[] = $blotter->respondent_type == 1 ? $blotter->respondentFullName('LN, F. M') : $blotter->respondent_group_name;
                    break;
                case 'Incident Type':
                    $columns[] = $blotter->incident_type ?? '';
                    break;
                case 'Incident Place':
                    $columns[] = $blotter->incident_place ?? '';
                    break;
                case 'Incident Date':
                    $columns[] = $blotter->incident_date ?? '';
                    break;
                case 'Incident Time':
                    $columns[] = $blotter->incident_time ?? '';
                    break;
                default:
                    $columns[] = '';
            }
        }

        return $columns;
    }
    
    public function headings(): array
    {
        return $this->selectedColumns;
    }

    public function title(): string
    {
        return 'BARANGAY BLOTTERS';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;
                $colCount = count($this->selectedColumns);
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
                $sheet->setCellValue("A2", 'BARANGAY BLOTTERS REPORT');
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
