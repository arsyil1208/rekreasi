@extends('templates.app')

@section('title', 'Home')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=SF+Pro+Display:wght@400;600;700&display=swap');

        body {
            font-family: 'SF Pro Display', sans-serif !important;
        }

        /* BACKGROUND BLUR */
        .bg-blur {
            position: fixed;
            inset: 0;
            background-image: url('https://static.wixstatic.com/media/feddcd_44de6fad18254f26b92593748b61a496~mv2.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(18px) brightness(0.55) saturate(1.2);
            transform: scale(1.08);
            z-index: -1;
        }

        /* CENTER WRAPPER */
        .content-wrapper {
            position: relative;
            z-index: 1;
        }

        .liquid-card {
            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(35px) saturate(180%);
            -webkit-backdrop-filter: blur(35px) saturate(180%);
            border-radius: 24px;
            padding: 22px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow:
                0 0 40px rgba(0, 0, 0, 0.35),
                inset 0 0 25px rgba(255, 255, 255, 0.18);
            animation: floatGlass 6s ease-in-out infinite alternate;
        }

        @keyframes floatGlass {
            0% {
                transform: translateY(0px);
            }

            100% {
                transform: translateY(-6px);
            }
        }

        /* PAGE TITLE */
        .h1 {
            font-size: 56px;
            font-weight: 700;
            text-align: center;
            color: #ffffff;
            text-shadow: 0px 0px 22px rgba(255, 255, 255, 0.5);
            margin-top: 20px;
            margin-bottom: 35px;
            letter-spacing: 1.5px;
        }

        /* WHITE TEXT INSIDE CARD */
        .liquid-card h1,
        .liquid-card h5,
        .liquid-card p,
        .liquid-card label {
            color: #fff;
        }

        /* INPUT */
        .form-control {
            background: rgba(255, 255, 255, 0.15) !important;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 16px;
            color: white !important;
            padding: 12px 18px;
            font-size: 16px;
            backdrop-filter: blur(12px);
            transition: 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.25) !important;
            border-color: #fff !important;
            box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.85);
        }

        .form-control option {
            background: rgba(20, 20, 20, 0.85) !important;
            color: white !important;
            padding: 12px;
            border: none;
        }

        /* BUTTONS */
        .btn-primary {
            background: linear-gradient(135deg, #4F9CFF, #1A6DFF);
            border: none;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 16px;
        }

        .btn-info {
            background: linear-gradient(135deg, #6DD5FF, #2980B9);
            border: none;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 16px;
        }

        /* DIVIDER */
        hr {
            border-color: rgba(255, 255, 255, 0.4);
        }

        iframe,
        img {
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }
    </style>

    <div class="bg-blur"></div>

    <h1 class="h1">Deno's Wonder Wheel Amusement Park</h1>

    <div class="container content-wrapper">
        <div class="liquid-card">

            <img src="https://static.wixstatic.com/media/feddcd_bace38f4a46d4ebd9c71c71cccb42756~mv2.jpg"
                class="img-fluid mb-4" alt="Los Angeles Wonder Wheel" />

            <h1 class="display-9 card-title">Take a spin on the most romantic ride in the world, the Wonder Wheel</h1>
            <hr>

            <p class="card-text">
                Knicknamed the most romantic ride in the world, no trip to Coney Island is complete without a spin on the
                world-famous Wonder Wheel. Built in 1920, Deno’s Wonder Wheel is the iconic centerpiece of the Coney Island
                skyline and the heart and soul of the legendary amusement and entertainment district. Deno’s Wonder Wheel
                Amusement Park has the best selection of rides for kids and over 21 thrilling attractions including the one
                of a kind haunted house dark ride, Spook-A-Rama, and the first and only 7D dark ride in Coney Island, Stop
                the Zombies, a state of the art virtual reality interactive ride, game, and movie all in one air-conditioned
                theater.
            </p>

            <br>
            {{-- ATTRACTIONS TITLE --}}
            <h1 class="display-9 card-title">Prime Attractions and Must-Do Activities with Ratings</h1>
            <hr>

            <iframe class="w-100" height="515" src="https://www.youtube.com/embed/Hc3ifiSupMo?si=TL5resQ6CePSwyE3"
                allowfullscreen>
            </iframe>

            <br><br>

            <p class="card-text">
                The heart of Coney Island beats at Luna Park, where the wooden Cyclone roller coaster—a National Historic
                Landmark since 1927—delivers stomach-dropping drops at 60 feet and speeds up to 30 mph; I once waited 90
                minutes but the screams made it worth every second, earning it 4.5/5 from thousands of reviews for its raw,
                rattling thrill unlike modern steel coasters. Nearby, Deno’s Wonder Wheel sways 150 feet high with ocean
                panoramas—perfect for sunset rides at $10 per person, rated 4.7/5 for family-friendly views that capture the
                boardwalk’s electric buzz. Don’t miss the New York Aquarium right on the boardwalk, home to sea lions,
                sharks, and walruses in massive habitats; my favorite is the 550,000-gallon shark tank where you walk
                through a tunnel—open daily 10am-6pm summer, tickets $30-33 for adults, 4.4/5 rating for educational
                exhibits that kept my kids mesmerized for hours. Stroll the free 2.7-mile boardwalk for people-watching, or
                catch free summer concerts at the Seaside Amphitheater featuring hip-hop and rock—check the Seaside Park
                site for 2025 schedules.
            </p>

            <br>

            {{-- TICKET FORM TITLE --}}
            <h1 class="display-9 card-title">It's exciting, right? Come on, let's go there and buy tickets here.</h1>
            <hr>

            {{-- TICKET FORM --}}
            <div class="container mt-3">
                <h5 class="modal-title">Ticket Purchase Form</h5>

                <div class="modal-body">
                    @auth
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
                                <input type="number" name="jumlah" id="jumlah" min="1" class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label>Total Price</label>
                                <input type="text" id="total_harga" class="form-control" readonly>
                                <input type="hidden" name="total_harga" id="total_harga_raw" value="0">
                            </div>

                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-info" id="btnQR">QR Ticket</button>
                        </form>
                    @else
                        <p>Please <a href="{{ route('login') }}">login</a> to buy ticket.</p>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL QR CODE --}}
    <div class="modal fade" id="modalQR" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content liquid-card p-3">
                <div class="modal-header border-0">
                    <h5 class="modal-title">QR Code Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <p>Please scan this QR at the entrance</p>
                    <div id="qrcode"></div>
                    <p class="mt-3" id="qrInfo"></p>
                    <button type="button" class="btn btn-primary" id="btnDownloadQR">Download QR</button>
                </div>
            </div>
        </div>
    </div>

@endsection




@push('scripts')
    <!-- QR Code Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        $(function() {
            // set CSRF header untuk semua request AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            let lastTicketId = null;
            let table = null; // inisialisasi table variable

            // Hanya inisialisasi admin DataTable bila user adalah admin/staff
            @if (auth()->check() && in_array(auth()->user()->role, ['admin', 'staff']))
                table = $('#tabelTiket').DataTable({
                    processing: true,
                    serverSide: false,
                    ajax: {
                        url: "{{ route('ticket.index') }}",
                        type: 'GET',
                        dataType: 'json',
                        headers: { 'Accept': 'application/json' },
                        dataSrc: function(json) { return json.data ?? json; },
                        error: function(xhr, textStatus, errorThrown) {
                            console.error('DataTables AJAX error:', textStatus, errorThrown, xhr);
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
                        { data: 'aksi', name: 'aksi', orderable: false, searchable: false },
                    ]
                });
            @endif

            // Data harga
            function hitungTotal() {
                let harga = parseFloat($('#tipe_tiket option:selected').data('harga')) || 0;
                let jumlah = parseInt($('#jumlah').val()) || 0;
                let total = harga * jumlah;
                $('#total_harga').val(total ? 'Rp ' + total.toLocaleString('id-ID') : '');
                $('#total_harga_raw').val(total);
            }

            $('#tipe_tiket').on('change', hitungTotal);
            $('#jumlah').on('keyup change', hitungTotal);

            // Simpan data (Create)
            $('#formTiket').submit(function(e) {
                e.preventDefault();
                hitungTotal();

                let url = "{{ route('ticket.store') }}";
                let data = $(this).serialize();

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: data,
                    success: function(res) {
                        lastTicketId = res.ticket.id;
                        if (table) table.ajax.reload();
                        alert(res.success || 'Berhasil menyimpan.');
                        $('#formTiket')[0].reset();
                        $('#total_harga').val('');
                        $('#total_harga_raw').val(0);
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
                new QRCode(document.getElementById("qrcode"), {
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
                        data: { _method: 'DELETE', _token: $('meta[name="csrf-token"]').attr('content') },
                        success: function(res) {
                            if (table) table.ajax.reload();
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
