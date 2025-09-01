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

class PenerimaMBGExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, WithColumnWidths
{
    protected $penerimaan;
    protected $filters;

    public function __construct($penerimaan, $filters = [])
    {
        $this->penerimaan = $penerimaan;
        $this->filters = $filters;
    }

    public function collection()
    {
        return $this->penerimaan;
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Penerimaan',
            'Kode Distribusi',
            'Nama Penerima',
            'Jabatan Penerima',
            'Petugas Distribusi',
            'Tanggal Penerimaan',
            'Waktu Penerimaan',
            'Lokasi Penerimaan',
            'Status Verifikasi',
            'Keterangan Verifikasi',
            'Diverifikasi Oleh',
            'Tanggal Verifikasi',
            'Catatan Penerima',
            'Ada Foto',
            'Tanggal Dibuat'
        ];
    }

    public function map($penerimaan): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $penerimaan->kode_penerimaan,
            $penerimaan->kode_distribusi,
            $penerimaan->nama_penerima,
            $penerimaan->jabatan_penerima,
            $penerimaan->petugas_distribusi,
            $penerimaan->tanggal_penerimaan ? $penerimaan->tanggal_penerimaan->format('d/m/Y') : '',
            $penerimaan->waktu_penerimaan ? $penerimaan->waktu_penerimaan->format('H:i') : '',
            $penerimaan->lokasi_penerimaan,
            ucfirst($penerimaan->status_verifikasi),
            $penerimaan->keterangan_verifikasi,
            $penerimaan->verifikator ? $penerimaan->verifikator->name : '',
            $penerimaan->verified_at ? $penerimaan->verified_at->format('d/m/Y H:i') : '',
            $penerimaan->catatan_penerima,
            $penerimaan->foto_penerimaan ? 'Ya' : 'Tidak',
            $penerimaan->created_at ? $penerimaan->created_at->format('d/m/Y H:i') : ''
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
                    'color' => ['rgb' => '28a745']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ],
            // Style data rows
            'A:P' => [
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
            // Style number and date columns
            'A:A' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'G:H' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'J:J' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'M:M' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'O:P' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]]
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 18,  // Kode Penerimaan  
            'C' => 18,  // Kode Distribusi
            'D' => 20,  // Nama Penerima
            'E' => 15,  // Jabatan
            'F' => 18,  // Petugas
            'G' => 12,  // Tanggal
            'H' => 10,  // Waktu
            'I' => 25,  // Lokasi
            'J' => 12,  // Status
            'K' => 25,  // Keterangan
            'L' => 15,  // Verifikator
            'M' => 15,  // Tgl Verifikasi
            'N' => 25,  // Catatan
            'O' => 8,   // Ada Foto
            'P' => 15   // Created
        ];
    }

    public function title(): string
    {
        $title = 'Laporan Penerima MBG';
        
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