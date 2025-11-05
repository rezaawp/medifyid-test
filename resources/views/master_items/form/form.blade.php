
<form method="POST" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required  value="{{$item->nama ?? ''}}">
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required  value="{{$item->harga_beli ?? ''}}">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required  value="{{$item->laba ?? ''}}">
    </div>

    @php
        $selectedKategori = $item->kode_kategori ?? ''; // sesuaikan dengan nama kolom yang dipakai
    @endphp

    @php
        $selectedKategori = $item->kategoriItems->pluck('id')->toArray() ?? [];
    @endphp

    <div class="form-group">
        <label for="kategori_id">Kategori</label>
        <select class="form-control select2" id="kategori_id" name="kategori_id[]" multiple required>
            @foreach ($kategori as $kat)
                <option value="{{ $kat->id }}"
                    @if(in_array($kat->id, $selectedKategori)) selected @endif>
                    {{ $kat->nama }}
                </option>
            @endforeach
        </select>
        <small class="form-text text-muted">
            Pilih satu atau lebih kategori (gunakan Ctrl / Cmd untuk memilih banyak)
        </small>
    </div>

    @php $selected = $item->supplier ?? ''; @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Tokopaedi') selected @endif>Tokopaedi</option>
            <option @if($selected == 'Bukulapuk') selected @endif>Bukulapuk</option>
            <option @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option @if($selected == 'E Commurz') selected @endif>E Commurz</option>
            <optio @if($selected == 'Blublu') selected @endif>Blublu</option>
        </select>
    </div>

    @php $selected = $item->jenis ?? ''; @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Obat') selected @endif>Obat</option>
            <option @if($selected == 'Alkes') selected @endif>Alkes</option>
            <option @if($selected == 'Matkes') selected @endif>Matkes</option>
            <optio @if($selected == 'Umum') selected @endif>Umum</option>
            <optio @if($selected == 'ATK') selected @endif>ATK</option>
        </select>
    </div>

    {{-- Tambahan: Upload Foto --}}
    <div class="form-group">
        <label>Foto Barang</label>
        <input type="file" class="form-control" name="foto" accept="image/*">
        @if(isset($item->foto))
            <small class="text-muted">Foto saat ini:</small><br>
            <img src="{{ asset('storage/'.$item->foto) }}" alt="Foto Barang" width="120" class="mt-2 rounded">
        @endif
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>

@push('js')
    <script>
    $(document).ready(function() {
        $('#kategori_id').select2({
            placeholder: 'Pilih kategori...',
            allowClear: true,
            width: '100%'
        });
    });
    </script>
@endpush

