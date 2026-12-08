<?php

namespace App\Exports;

use App\Models\Calculation;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CalculationsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private Builder $query)
    {
    }

    public function query(): Builder
    {
        return $this->query;
    }

    public function title(): string
    {
        return 'Riwayat';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            "A1:J{$sheet->getHighestRow()}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'Tanggal', 'Pemilik', 'Produk', 'Kategori', 'Biaya total batch',
            'HPP / unit', 'Harga jual', 'BEP (unit)', 'Omzet', 'Laba bersih',
        ];
    }

    public function map($c): array
    {
        $r = $c->results;

        return [
            $c->created_at->format('d/m/Y H:i'),
            $c->user?->name,
            $c->product_name,
            $c->category?->name ?? '-',
            round($r['total']),
            round($r['hpp']),
            round($r['price']),
            $r['cm'] > 0 ? (int) ceil($r['bep']) : 0,
            round($r['omzet']),
            round($r['laba']),
        ];
    }
}
