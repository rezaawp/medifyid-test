
<div id="filter-container">
    <h4>Filter</h4>
    <div class="row">
        <div class="col-4">
            <div class="form-group">
                <label>Kategori</label>
                <select class="form-control" id="filter-kategori" multiple>
                    @foreach($kategoriItems as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-4">
            <div class="form-group" id="filter-container">
                <label>Kode</label>
                <input type="text" class="form-control" id="filter-kode">
            </div>
        </div>
        <div class="col-4">
            <div class="form-group" id="filter-container">
                <label>Nama</label>
                <input type="text" class="form-control" id="filter-nama">
            </div>
        </div>
        <div class="col-6">
            <div class="form-group" id="filter-container">
                <label>Harga Min</label>
                <input type="number" class="form-control" id="filter-harga-min">
            </div>
        </div>
        <div class="col-6">
            <div class="form-group" id="filter-container">
                <label>Harga Max</label>
                <input type="number" class="form-control" id="filter-harga-max">
            </div>
        </div>
    </div>
    <button class="btn btn-primary mt-1 btn-get-data">Filter</button>
    <button class="btn btn-success mt-1 btn-export-excel">Export to Excel</button>
    <span id="loading-filter" style="display: none;">Loading...</span>
</div>

@push('js')
   <script>
        $('#filter-kategori').select2({
            placeholder: "Pilih kategori",
            allowClear: true,
            width: '100%'
        });
    </script>
@endpush

