@extends('templates.app')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #0e0e0e);
            min-height: 100vh;
        }

        /* Bungkus tabel */
        .table {
            background: rgba(255, 255, 255, 0.05) !important;
            color: #ffffff !important;
            border-radius: 10px;
            overflow: hidden;
        }

        /* Header tabel */
        table.dataTable thead th {
            background: rgba(255, 255, 255, 0.12) !important;
            color: #ffffff !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
        }

        /* Isi tabel */
        table.dataTable tbody td {
            background: rgba(255, 255, 255, 0.06) !important;
            color: #eaeaea !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
        }

        /* Border row */
        table.dataTable tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;
        }

        /* Hover row */
        table.dataTable tbody tr:hover {
            background: rgba(255, 255, 255, 0.12) !important;
            transition: 0.25s;
        }

        /* Tombol aktif (halaman yang sedang dibuka) */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: rgba(255, 255, 255, 0.28) !important;
            color: #000 !important;
            border: 1px solid rgba(255, 255, 255, 0.6) !important;
            font-weight: bold;
        }

         /* SEARCH INPUT */
        .dataTables_wrapper .dataTables_filter input {
            background: rgba(255, 255, 255, 0.12) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            color: white !important;
            border-radius: 12px;
            padding: 7px 12px;
        }

        /* SEARCH LABEL */
        .dataTables_wrapper .dataTables_filter label {
            color: white !important;
        }

        /* SHOWING INFO */
        .dataTables_wrapper .dataTables_info {
            color: white !important;    
        }

        .card-glass {
            padding: 22px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
        }

        /* Header tabel */
        table.dataTable thead th {
            background: rgba(255, 255, 255, 0.12) !important;
            color: #ffffff !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Isi tabel */
        table.dataTable tbody td {
            color: #e6e6e6 !important;
        }

        /* Hover baris */
        table.dataTable tbody tr:hover {
            background: rgba(255, 255, 255, 0.10) !important;
            transition: 0.2s;
        }

        /* Tombol Restore */
        .btn-restore {
            background: rgba(0, 255, 120, 0.2);
            border: 1px solid rgba(0, 255, 120, 0.5);
            color: #00ff7b;
            padding: 6px 12px;
            border-radius: 10px;
            transition: 0.25s;
        }

        .btn-restore:hover {
            background: rgba(0, 255, 120, 0.35);
            transform: scale(1.05);
        }

        /* Tombol Delete Permanently */
        .btn-permanent {
            background: rgba(255, 0, 80, 0.2);
            border: 1px solid rgba(255, 0, 80, 0.5);
            color: #ff3b6b;
            padding: 6px 12px;
            border-radius: 10px;
            transition: 0.25s;
        }

        .btn-permanent:hover {
            background: rgba(255, 0, 80, 0.35);
            transform: scale(1.05);
        }

        /* Ke rapihan action column */
        .action-buttons {
            display: flex;
            gap: 8px;
        }
    </style>


    <div class="container mt-4 mb-5">

        <h3 class="text-white mb-4">Trash Ticket Data</h3>

        <div class="card-glass">
            <table class="table table-bordered" id="tabelTrash">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Ticket</th>
                        <th>Amount</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            let tabelTrash = $('#tabelTrash').DataTable({
                processing: true,
                serverSide: false,
                lengthChange: false,
                ajax: "{{ route('ticket.trash.data') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama_pembeli'
                    },
                    {
                        data: 'tipe_tiket'
                    },
                    {
                        data: 'jumlah'
                    },
                    {
                        data: 'total_harga',
                        render: d => 'Rp ' + parseInt(d).toLocaleString('id-ID')
                    },
                    {
                        data: 'id',
                        render: function(id) {
                            return `
                                <div class="action-buttons">
                                    <button class="btn-restore restore" data-id="${id}">Restore</button>
                                    <button class="btn-permanent permanent" data-id="${id}">Delete</button>
                                </div>
                            `;
                        }

                    }
                ]
            });

            $('body').on('click', '.restore', function() {
                let id = $(this).data('id');

                $.post("{{ url('ticket/restore') }}/" + id, {
                    _token: "{{ csrf_token() }}"
                }, function(res) {
                    tabelTrash.ajax.reload();
                    alert(res.success);
                });

            });

            $('body').on('click', '.permanent', function() {
                if (!confirm("Hapus permanen? Data tidak dapat dikembalikan!")) return;

                let id = $(this).data('id');

                $.ajax({
                    url: "{{ url('ticket/delete-permanent') }}/" + id,
                    method: "DELETE",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        tabelTrash.ajax.reload();
                        alert(res.success);
                    }
                });
            });
        });
    </script>
@endpush
