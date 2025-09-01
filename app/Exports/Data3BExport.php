<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Data3BExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, WithColumnWidths
{
    protected $data3b;

    public function __construct($data3b)
    {
        $this->data3b = $data3b;
    }

    public function collection()
    {
        return $this->data3b;
    }

    public function headings(): array
    {
        return [
            'No',
            'Sasaran',
            'Kabupaten/Kota',
            'Alamat 3B',
            'Jumlah Distribusi',
            'Tanggal Dibuat',
            'Tanggal Diupdate'
        ];
    }

    public function map($data3b): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $data3b->sasaran,
            $data3b->kabupaten_kota,
            $data3b->alamat_3b,
            $data3b->jumlah_distribusi,
            $data3b->created_at ? $data3b->created_at->format('d/m/Y H:i') : '',
            $data3b->updated_at ? $data3b->updated_at->format('d/m/Y H:i') : ''
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style header row
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'color' => ['rgb' => 'fd7e14']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ],
            // Style data rows
            'A:G' => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true
                ]
            ],
            // Style specific columns
            'A:A' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'E:E' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'F:G' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]]
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 20,  // Sasaran
            'C' => 20,  // Kabupaten
            'D' => 40,  // Alamat
            'E' => 15,  // Jumlah Distribusi
            'F' => 18,  // Created
            'G' => 18   // Updated
        ];
    }

    public function title(): string
    {
        return 'Data 3B';
    }
}