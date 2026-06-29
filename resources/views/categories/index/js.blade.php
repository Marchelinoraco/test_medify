<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    // Server-side processing: DB hanya mengirim 1 halaman data,
    // sehingga tetap ringan walau kategori berjumlah jutaan baris.
    $(document).ready(function () {
        var table = $('#table').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            order: [[0, 'asc']],
            ajax: {
                url: '{{ url("categories/search") }}',
                data: function (d) {
                    d.nama = $('#filter-nama').val();
                    d.kode = $('#filter-kode').val();
                }
            },
            columns: [
                { data: 'nama' },
                { data: 'kode' },
                { data: 'items_count' },
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: function (id) {
                        return '<a href="{{ url("categories/view") }}/' + id + '" class="btn btn-primary">View</a>';
                    }
                }
            ]
        });

        $('.btn-get-data').on('click', function () {
            table.ajax.reload();
        });
    });
</script>
