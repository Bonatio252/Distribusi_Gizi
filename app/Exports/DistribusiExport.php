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

class DistribusiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, WithColumnWidths
{
    protected $distribusi;
    protected $filters;

    public function __construct($distribusi, $filters = [])
    {
        $this->distribusi = $distribusi;
        $this->filters = $filters;
    }

    public function collection()
    {
        return $this->distribusi;
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Distribusi',
            'Tanggal Distribusi', 
            'Jenis Sasaran',
            'Nama Sekolah/Lembaga',
            'Alamat Tujuan',
            'Jenis Menu',
            'Jumlah Porsi Rencana',
            'Jumlah Porsi Aktual',
            'Petugas Distribusi',
            'Status',
            'Catatan',
            'Tanggal Dibuat',
            'Tanggal Diupdate'
        ];
    }

    public function map($distribusi): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $distribusi->kode_distribusi,
            $distribusi->tanggal_distribusi ? $distribusi->tanggal_distribusi->format('d/m/Y') : '',
            ucfirst(str_replace('_', ' ', $distribusi->jenis_sasaran)),
            $distribusi->nama_sekolah_lembaga,
            $distribusi->alamat_tujuan,
            $distribusi->jenis_menu,
            $distribusi->jumlah_porsi_rencana,
            $distribusi->jumlah_porsi_aktual ?: 0,
            $distribusi->petugas_distribusi,
            ucfirst(str_replace('_', ' ', $distribusi->status)),
            $distribusi->catatan,
            $distribusi->created_at ? $distribusi->created_at->format('d/m/Y H:i') : '',
            $distribusi->updated_at ? $distribusi->updated_at->format('d/m/Y H:i') : ''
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
                    'color' => ['rgb' => '4472C4']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ],
            // Style data rows
            'A:N' => [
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
            // Style number columns
            'A:A' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'H:I' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'K:K' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]]
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 20,  // Kode Distribusi  
            'C' => 12,  // Tanggal
            'D' => 15,  // Jenis Sasaran
            'E' => 25,  // Nama Sekolah
            'F' => 30,  // Alamat
            'G' => 20,  // Jenis Menu
            'H' => 12,  // Porsi Rencana
            'I' => 12,  // Porsi Aktual
            'J' => 20,  // Petugas
            'K' => 12,  // Status
            'L' => 25,  // Catatan
            'M' => 15,  // Created
            'N' => 15   // Updated
        ];
    }

    public function title(): string
    {
        $title = 'Laporan Distribusi';
        
        if (!empty($this->filters['tanggal_mulai']) || !empty($this->filters['tanggal_akhir'])) {
            $title .= ' - ';
            if (!empty($this->filters['tanggal_mulai']) && !empty($this->filters['tanggal_akhir'])) {
                $title .= date('d-m-Y', strtotime($this->filters['tanggal_mulai'])) . ' s/d ' . date('d-m-Y', strtotime($this->filters['tanggal_akhir']));
            } elseif (!empty($this->filters['tanggal_mulai'])) {
                $title .= 'Mulai ' . date('d-m-Y', strtotime($this->filters['tanggal_mulai']));
            } else {
                $title .= 'Sampai ' . date('d-m-Y', strtotime($this->filters['tanggal_akhir']));
            }
        }
        
        return $title;
    }
}