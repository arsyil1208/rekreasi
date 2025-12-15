@extends('templates.app')

@section('content')
    <style>
        body {
            background: linear-gradient(135deg, #0e0e0e);
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.25);
        }

        #tabelTiket_wrapper {
            padding: 22px;
            background: rgba(255, 255, 255, 0.07);
            border-radius: 22px;
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
        }

        /* TABLE TRANSPARENT & WHITE TEXT */
        table.dataTable,
        table.dataTable th,
        table.dataTable td,
        .table {
            background: rgba(255, 255, 255, 0.05) !important;
            color: #fff !important;
        }

        /* TABLE HEADER */
        table.dataTable thead th {
            background: rgba(255, 255, 255, 0.15) !important;
            color: #fff !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.25);
        }

        /* ROW HOVER */
        table.dataTable tbody tr:hover {
            background: rgba(255, 255, 255, 0.12) !important;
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

        /* PAGINATION */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: rgba(255, 255, 255, 0.12) !important;
            border-radius: 10px !important;
            color: white !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: rgba(255, 255, 255, 0.25) !important;
        }

        .btn-primary {
            background: rgba(255, 255, 255, 0.12) !important;
            border: 1px solid rgba(255, 255, 255, 0.25) !important;
            backdrop-filter: blur(16px);
            border-radius: 14px;
            color: #fff !important;
            font-weight: 500;
            transition: .25s;
        }

        .btn-primary:hover {
            background: rgba(255, 255, 255, 0.22) !important;
            transform: translateY(-2px);
        }

        /* Edit button */
        .btn-edit {
            background: rgba(80, 150, 255, 0.25);
            border: 1px solid rgba(80, 150, 255, 0.4);
            backdrop-filter: blur(12px);
            border-radius: 12px;
            color: #fff;
            padding: 6px 12px;
        }

        .btn-edit:hover {
            background: rgba(80, 150, 255, 0.35);
        }

        /* Delete button */
        .btn-delete {
            background: rgba(255, 90, 90, 0.25);
            border: 1px solid rgba(255, 90, 90, 0.38);
            backdrop-filter: blur(12px);
            border-radius: 12px;
            color: #fff;
            padding: 6px 12px;
        }

        .btn-delete:hover {
            background: rgba(255, 90, 90, 0.35);
        }

        /* Export Excel */
        .dt-buttons .dt-button {
            background: rgba(255, 255, 255, 0.12) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            border-radius: 12px !important;
            color: #fff !important;
            padding: 8px 14px !important;
            transition: .25s;
        }

        .dt-buttons .dt-button:hover {
            background: rgba(255, 255, 255, 0.22) !important;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.15) !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            backdrop-filter: blur(14px);
            color: #fff !important;
            border-radius: 14px !important;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.25) !important;
            border-color: rgba(255, 255, 255, 0.4) !important;
            box-shadow: none !important;
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.09) !important;
            backdrop-filter: blur(20px) !important;
            border-radius: 22px !important;
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
        }

        /* Save */
        .btn-success {
            background: rgba(0, 200, 120, 0.25) !important;
            border: 1px solid rgba(0, 200, 120, 0.38) !important;
            border-radius: 14px;
            color: #fff;
        }

        .btn-success:hover {
            background: rgba(0, 200, 120, 0.35) !important;
        }

        /* QR button */
        .btn-info {
            background: rgba(80, 150, 255, 0.25) !important;
            border: 1px solid rgba(80, 150, 255, 0.38) !important;
            border-radius: 14px;
            color: #fff;
        }

        .btn-info:hover {
            background: rgba(80, 150, 255, 0.35) !important;
        }
    </style>

    <div class="container mt-4 mb-5">

        <h3 class="mb-4 text-white">Ticket Purchase</h3>

        <button id="btnTambah" class="btn btn-primary mb-3">+ Add Purchase</button>
        <a href="{{ route('ticket.trash') }}" class="btn btn-warning mb-3 ms-2">Trash</a>

        <table class="table table-bordered" id="tabelTiket">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name Buyer's</th>
                    <th>Ticket Type</th>
                    <th>Amount</th>
                    <th>Total Price</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>

    {{-- MODAL FORM --}}
    <div class="modal fade" id="modalTiket" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content glass-card">

                <div class="modal-header">
                    <h5 class="modal-title text-white">Ticket Purchase Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="formTiket">
                        @csrf
                        <input type="hidden" id="id_tiket" name="id_tiket">

                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="nama_pembeli" id="nama_pembeli" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Ticket Type</label>
                            <select name="tipe_tiket" id="tipe_tiket" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="Reguler" data-harga="80000">Reguler</option>
                                <option value="VIP" data-harga="320000">VIP</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Amount</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" min="1"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Total Price</label>
                            <input type="text" id="total_harga" class="form-control" readonly>
                            <input type="hidden" name="total_harga" id="total_harga_raw">
                        </div>

                        <button type="submit" class="btn btn-success">Save</button>
                        <button type="button" class="btn btn-info" id="btnQR">QR Ticket</button>

                    </form>
                </div>

            </div>
        </div>
    </div>

    {{--  MODAL QR CODE  --}}
    <div class="modal fade" id="modalQR" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title text-white">QR Code Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <div id="qrcode" style="display:inline-block;"></div>
                    <p class="mt-3" id="qrInfo"></p>
                    <button class="btn btn-primary" id="btnDownloadQR">Download QR</button>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <!-- QR Code Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <!-- DataTables Buttons + JSZip (untuk export Excel) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>

    <script>
        $(function() {
            // set CSRF header untuk semua request AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Inisialisasi DataTable
            let table = $('#tabelTiket').DataTable({
                processing: true,
                serverSide: false,
                ajax: {
                    url: "{{ route('ticket.index') }}",
                    type: 'GET',
                    dataType: 'json',
                    headers: {
                        'Accept': 'application/json'
                    },
                    dataSrc: function(json) {
                        return json.data ?? json;
                    },
                    error: function(xhr, textStatus, errorThrown) {
                        console.error('DataTables AJAX error:', textStatus, errorThrown, xhr);
                        let detail = '';
                        try {
                            detail = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : xhr.responseText;
                        } catch (e) {
                            detail = errorThrown || textStatus;
                        }
                        alert('DataTables Ajax error: ' + (detail || textStatus));
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'nama_pembeli', name: 'nama_pembeli' },
                    { data: 'tipe_tiket', name: 'tipe_tiket' },
                    { data: 'jumlah', name: 'jumlah' },
                    { data: 'total_harga', name: 'total_harga',
                        render: function(data, type, row) {
                            return 'Rp ' + parseInt(data).toLocaleString('id-ID');
                        }
                    },
                    { data: 'id', name: 'id', orderable: false, searchable: false,
                        render: function(data, type, row) {
                            return '<button class="btn btn-sm btn-primary edit" data-id="' + data + '">Edit</button> ' +
                                   '<button class="btn btn-sm btn-danger delete" data-id="' + data + '">Delete</button>';
                        }
                    },
                ],
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: 'Export Excel',
                        filename: 'tickets_export',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4],
                            modifier: { search: 'applied', order: 'applied' }
                        }
                    }
                ]
            });

            let lastTicketId = null;

            // Tambah data
            $('#btnTambah').click(function() {
                $('#formTiket')[0].reset();
                $('#id_tiket').val('');
                $('#modalTiket').modal('show');
            });

            // Data harga
            function hitungTotal() {
                let harga = parseFloat($('#tipe_tiket option:selected').data('harga')) || 0;
                let jumlah = parseInt($('#jumlah').val()) || 0;
                let total = harga * jumlah;
                $('#total_harga').val(total ? 'Rp ' + total.toLocaleString('id-ID') : '');
                $('#total_harga_raw').val(total);
            }

            // Event perubahan tipe tiket
            $('#tipe_tiket').on('change', hitungTotal);

            // Event perubahan jumlah
            $('#jumlah').on('keyup change', hitungTotal);

            // Simpan data (Create/Update)
            $('#formTiket').submit(function(e) {
                e.preventDefault();
                hitungTotal();

                let id = $('#id_tiket').val();
                let url = "{{ url('ticket') }}";
                let method = 'POST';
                let data = $(this).serialize();

                if (id) {
                    url = "{{ url('ticket') }}/" + id;
                    data += "&_method=PUT";
                }

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: data,
                    success: function(res) {
                        $('#modalTiket').modal('hide');
                        lastTicketId = res.ticket.id;
                        table.ajax.reload();
                        alert(res.success || 'Berhasil menyimpan.');
                    },
                    error: function(err) {
                        console.error('AJAX error:', err);
                        if (err.status === 422 && err.responseJSON && err.responseJSON.errors) {
                            let errors = err.responseJSON.errors;
                            let messages = [];
                            for (let k in errors) {
                                if (errors.hasOwnProperty(k)) messages.push(errors[k].join(' '));
                            }
                            alert('Gagal menyimpan data:\n' + messages.join('\n'));
                            return;
                        }
                        let msg = 'Gagal menyimpan data';
                        if (err.responseJSON && err.responseJSON.message) {
                            msg += ': ' + err.responseJSON.message;
                        } else if (err.statusText) {
                            msg += ': ' + err.statusText + ' (' + err.status + ')';
                        }
                        alert(msg);
                    }
                });
            });

            // Tombol QR Ticket
            $('#btnQR').click(function() {
                if (!lastTicketId) {
                    alert('Silakan simpan tiket terlebih dahulu.');
                    return;
                }
                $('#qrcode').html('');
                let qrData = "{{ url('ticket') }}/" + lastTicketId;
                let qr = new QRCode(document.getElementById("qrcode"), {
                    text: qrData,
                    width: 200,
                    height: 200,
                    correctLevel: QRCode.CorrectLevel.H
                });
                $('#qrInfo').text('Ticket ID: ' + lastTicketId);
                $('#modalQR').modal('show');
            });

            // Download QR Code
            $('#btnDownloadQR').click(function() {
                let canvas = document.querySelector('#qrcode canvas');
                if (canvas) {
                    let link = document.createElement('a');
                    link.href = canvas.toDataURL('image/png');
                    link.download = 'ticket_' + lastTicketId + '.png';
                    link.click();
                }
            });

            // Edit data
            $('body').on('click', '.edit', function() {
                let id = $(this).data('id');
                $.get("{{ url('ticket') }}/" + id, function(data) {
                    $('#id_tiket').val(data.id ?? '');
                    $('#nama_pembeli').val(data.nama_pembeli ?? '');
                    $('#tipe_tiket').val(data.tipe_tiket ?? '');
                    $('#jumlah').val(data.jumlah ?? '');
                    let total = Number(data.total_harga ?? 0);
                    $('#total_harga').val(total ? 'Rp ' + total.toLocaleString('id-ID') : '');
                    $('#total_harga_raw').val(total);
                    $('#modalTiket').modal('show');
                }).fail(function(xhr) {
                    console.error('GET ticket error', xhr);
                    alert('Gagal mengambil data untuk edit');
                });
            });

            // Hapus data
            $('body').on('click', '.delete', function() {
                if (confirm('Yakin mau hapus data ini?')) {
                    let id = $(this).data('id');
                    $.ajax({
                        url: "{{ url('ticket') }}/" + id,
                        method: "POST",
                        data: {
                            _method: 'DELETE',
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(res) {
                            table.ajax.reload();
                            alert(res.success || 'Berhasil dihapus');
                        },
                        error: function(err) {
                            console.error('Delete error', err);
                            alert('Gagal menghapus data');
                        }
                    });
                }
            });

        });
    </script>
@endpush
