<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MasterItemsExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0; // properti untuk increment

    private $filters;
    // Ambil data
    function __construct($filters)
    {
        $this->filters = $filters;

    }

    public function collection()
    {
        $kode = $this->filters['kode'] ?? null;
        $nama = $this->filters['nama'] ?? null;
        $hargamin = $this->filters['hargamin'] ?? null;
        $hargamax = $this->filters['hargamax'] ?? null;
        $kategori_id = $this->filters['kategori_id'] ?? null;
        $kategoriArray = !empty($kategori_id) ? explode(',', $kategori_id) : [];

        $query = MasterItem::query()->with('kategoriItems');

        if (!empty($kode)) {
            $query->where('kode', $kode);
        }

        if (!empty($nama)) {
            $query->where('nama', 'LIKE', '%' . $nama . '%');
        }

        if (!empty($hargamin) && !empty($hargamax)) {
            $query->whereBetween('harga_beli', [$hargamin, $hargamax]);
        } elseif (!empty($hargamin)) {
            $query->where('harga_beli', '>=', $hargamin);
        } elseif (!empty($hargamax)) {
            $query->where('harga_beli', '<=', $hargamax);
        }

        if (!empty($kategoriArray)) {
            $query->whereHas('kategoriItems', function($q) use ($kategoriArray) {
                $q->whereIn('kategori_items.id', $kategoriArray);
            });
        }

        return $query->get();
    }

    // Mapping data tiap baris
    public function map($item): array
    {
        $this->rowNumber++; // increment setiap baris
        $namaKategori = $item->kategoriItems->pluck('nama')->implode(', ');
        $hargaJual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);

        return [
            $this->rowNumber, // No
            $namaKategori,
            $item->nama,
            $item->supplier,
            $item->harga_beli,
            $item->laba,
            $hargaJual,
        ];
    }

    // Heading kolom
    public function headings(): array
    {
        return [
            'No',
            'Nama Kategori',
            'Nama Item',
            'Nama Supplier',
            'Harga',
            'Laba (%)',
            'Harga Jual',
        ];
    }
}
