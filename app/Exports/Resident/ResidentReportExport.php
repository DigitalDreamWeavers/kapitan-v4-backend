<?php

namespace App\Exports\Resident;

use App\Models\Resident;
use App\Models\ResidentInformation;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class ResidentReportExport implements FromQuery, WithMapping, WithHeadings, WithEvents, WithTitle, Responsable
{
    use Exportable;

    protected $filters;
    protected $selectedColumns;

    public function __construct(array $filters = [], array $selectedColumns = [])
    {
        $this->filters = $filters;
        $this->selectedColumns = $selectedColumns;
    }

    public function query()
    {
        $query = Resident::query()
            ->with(['information', 'purok', 'street'])
            ->where('barangay_id', tenant('barangay_id'));

        if (!blank($this->filters['date_from'] ?? null) && !blank($this->filters['date_to'] ?? null)) {
            $query->whereDate('created_at', '>=', $this->filters['date_from'])
                ->whereDate('created_at', '<=', $this->filters['date_to']);
        }

        if (!blank($this->filters['purok'] ?? null)) {
            $query->where('barangay_purok_id', $this->filters['purok']);
        }

        if (!blank($this->filters['street'] ?? null)) {
            $query->where('barangay_street_id', $this->filters['street']);
        }

        if (!blank($this->filters['gender'] ?? null)) {
            $query->where('gender', $this->filters['gender']);
        }

        if (!blank($this->filters['civil_status'] ?? null)) {
            $query->whereHas('information', function ($q) {
                $q->where('civil_status', $this->filters['civil_status']);
            });
        }

        if (!is_null($this->filters['is_household'] ?? null)) {
            $query->whereHas('information', function ($q) {
                $q->where('is_household', $this->filters['is_household']);
            });
        }

        return $query;
    }


    public function map($resident): array
    {
        $info = $resident->information;
        $columns = [];
        $residentModel = new Resident();
        $residentInformationModel = new ResidentInformation();

        foreach ($this->selectedColumns as $column) {
            switch ($column) {
                case 'Date Registered':
                    $columns[] = optional($resident->created_at)->format('d-M-Y');
                    break;
                case 'Full Name':
                    $columns[] = strtoupper(trim("{$resident->last_name}, {$resident->first_name} {$resident->middle_name} {$resident->suffix}"));
                    break;
                case 'Gender':
                    $columns[] = $resident->gender ? $residentModel->genders[$resident->gender] : '';
                    break;
                case 'Civil Status':
                    $columns[] = $info->civil_status ? $residentInformationModel->civilStatuses[$info->civil_status] : '';
                    break;
                case 'Purok':
                    $columns[] = optional($resident->purok)->name ?? '';
                    break;
                case 'Street':
                    $columns[] = optional($resident->street)->name ?? '';
                    break;
                case 'Head of Household':
                    $columns[] = $info->is_household ? 'Yes' : 'No';
                    break;
                case 'Contact No.':
                    $columns[] = $resident->contact_no ?? '';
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
        return 'RESIDENTS';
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
                $sheet->setCellValue("A2", 'RESIDENTS REPORT');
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
