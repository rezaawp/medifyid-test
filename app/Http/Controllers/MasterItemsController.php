<?php

namespace App\Http\Controllers;

use App\Exports\MasterItemsExport;
use App\Models\KategoriItem;
use App\Models\MasterItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasterItemsController extends Controller
{
    public function index()
    {
        $data['kategoriItems'] = KategoriItem::all();
        return view('master_items.index.index', $data);
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;
        $kategori_id = $request->kategori_id; // contoh: "1,5"
        // Ubah string kategori_id menjadi array
        $kategoriArray = !empty($kategori_id) ? explode(',', $kategori_id) : [];

        $data_search = MasterItem::query()->with('kategoriItems');


        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        if (!empty($hargamin)) $data_search = $data_search->where('harga_beli', '>=', $hargamin);
        if (!empty($hargamax)) $data_search = $data_search->where('harga_beli', '<=', $hargamax);

        if (!empty($kategoriArray)) {
            $data_search->whereHas('kategoriItems', function($q) use ($kategoriArray) {
                $q->whereIn('kategori_items.id', $kategoriArray);
            });
        }

        $data_search = $data_search->select('id', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')->orderBy('id')->get();

        // dd($data_search->toArray());
        $data_search = $data_search->map(function($item){
            $item->kategori_nama = $item->kategoriItems->pluck('nama')->implode(', ');
            return collect($item)->except('id');
        });

        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        $data['kategori'] = [];
        if ($method == 'new') {
            $item = new MasterItem;
            $kategori = KategoriItem::all();
            $data['kategori'] = $kategori;
        } else {
            $kategori = KategoriItem::all();
            $data['kategori'] = $kategori;
            $item = MasterItem::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $data_item = new MasterItem;
            $kode = MasterItem::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);
        } else {
            $data_item = MasterItem::find($id);
            $kode = $data_item->kode;
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;

        if ($request->hasFile('foto')) {
            if ($method == 'edit' && $data_item->foto && Storage::disk('public')->exists($data_item->foto)) {
                Storage::disk('public')->delete($data_item->foto);
            }

            // Simpan foto baru ke folder storage/app/public/foto_barang
            $path = $request->file('foto')->store('foto_barang', 'public');
            $data_item->foto = $path;
        }

        $data_item->save();

        // ======== Tambahan penting di sini ======== //
        if ($request->has('kategori_id')) {
            // Sinkronisasi kategori ke tabel pivot
            $data_item->kategoriItems()->sync($request->kategori_id);
        }

        return redirect('master-items');
    }

    public function delete($id)
    {
        MasterItem::find($id)->delete();
        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }

    public function downloadExcel(Request $request)
    {
        $filters = $request->only(['kode', 'nama', 'hargamin', 'hargamax', 'kategori_id']);

        return \Excel::download(new MasterItemsExport($filters), 'master_items.xlsx');
    }
}
