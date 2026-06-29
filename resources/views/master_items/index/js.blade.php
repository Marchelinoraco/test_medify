<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    // Server-side processing: server hanya mengirim 1 halaman data sesuai
    // paginasi/filter, sehingga tetap ringan untuk jutaan baris (scalable).
    $(document).ready(function () {
        function currentFilters() {
            return {
                kode: $('#filter-kode').val(),
                nama: $('#filter-nama').val(),
                hargamin: $('#filter-harga-min').val(),
                hargamax: $('#filter-harga-max').val(),
                // multi-select -> array kategori (boleh kosong)
                kategori: $('#filter-kategori').val() || []
            };
        }

        var table = $('#table').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            order: [[0, 'desc']],
            ajax: {
                url: '{{ url("master-items/search") }}',
                data: function (d) {
                    $.extend(d, currentFilters());
                }
            },
            columns: [
                { data: 'kode' },
                { data: 'nama' },
                { data: 'jenis' },
                { data: 'harga_beli' },
                { data: 'harga_jual' },
                { data: 'supplier' },
                { data: 'kategori', orderable: false, defaultContent: '-' },
                {
                    data: 'kode',
                    orderable: false,
                    searchable: false,
                    render: function (kode) {
                        return '<a href="{{ url("master-items/view") }}/' + kode + '" class="btn btn-primary">View</a>';
                    }
                }
            ]
        });

        $('.btn-get-data').on('click', function () {
            table.ajax.reload();
        });

        $('.btn-reset-filter').on('click', function () {
            $('#filter-kode, #filter-nama, #filter-harga-min, #filter-harga-max').val('');
            $('#filter-kategori').val([]);
            table.ajax.reload();
        });

        // Export Excel mengikuti filter yang sedang aktif.
        $('#btn-export-excel').on('click', function (e) {
            e.preventDefault();
            var params = $.param(currentFilters());
            window.location = '{{ url("master-items/export/excel") }}?' + params;
        });
    });
</script>
