<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    var start_date = '';
    var end_date = '';
    var data_per_fetch = 500;
    var data_fetched = 0;

    $(document).ready(function() {
        $('#table-kt').DataTable({
            searching: false,
            order: [[0, 'desc']],
        });
        getDataKt()
    });

    $('.btn-get-data').click(function() {
        getDataKt()
    })

    function getDataKt(){

        $('#loading-filter-kategori').show();
        var dataTableObjKt = $('#table-kt').DataTable();
        var filter_kode = $('#filter-kode-kt').val()
        var filter_nama = $('#filter-nama-kt').val()
        dataTableObjKt.clear().draw();

        $.ajax({
            url: '{{url("kategori-items/search")}}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: 'kode=' + filter_kode + '&nama=' + filter_nama,
            success: function(results) {
                var data = results.data

                $.each(data, function(index, item) {
                    array_temp = [];

                    var kode = item.kode;

                    var html = `<a href="{{url('kategori-items/view/')}}/` + kode + `" class="btn btn-primary">View</a>`

                    $.each(item, function(obj_name, obj_value) {
                        array_temp.push(obj_value)
                    })
                    array_temp.push(html)

                    console.log('temp: ', array_temp);

                    dataTableObjKt.row.add(array_temp).draw(true);
                });
                $('#loading-filter-kategori').hide();
            },
            error: function(xhr, textStatus, errorThrown) {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                alert('Terjadi kesalahan server, tidak dapat mengambil data')
                $('#loading-filter-kategori').hide();

                return;
            }
        })
    }
</script>
