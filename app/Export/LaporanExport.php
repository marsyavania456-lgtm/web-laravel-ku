<?php
namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Transaksi::with('user','details.produk')->latest();

        if (!empty($this->filters['tanggal_dari']))
            $query->whereDate('created_at', '>=', $this->filters['tanggal_dari']);
        if (!empty($this->filters['tanggal_sampai']))
            $query->whereDate('created_at', '<=', $this->filters['tanggal_sampai']);
        if (!empty($this->filters['status']))
            $query->where('status', $this->filters['status']);

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Kode', 'Nama Pembeli', 'Email', 'Items',
            'Total', 'Metode Bayar', 'Status', 'Tanggal'
        ];
    }

    public function map($transaksi): array
    {
        static $no = 0;
        $no++;
        $items = $transaksi->details->map(fn($d) => $d->produk->nama . ' x' . $d->qty)->implode(', ');
        return [
            $no,
            $transaksi->kode,
            $transaksi->user->name ?? '-',
            $transaksi->user->email ?? '-',
            $items,
            'Rp ' . number_format($transaksi->total),
            $transaksi->metode_bayar,
            ucfirst($transaksi->status),
            $transaksi->created_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => [
                'fillType' => 'solid',
                'color'    => ['argb' => 'FF0D6EFD'],
            ], 'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']]],
        ];
    }
}