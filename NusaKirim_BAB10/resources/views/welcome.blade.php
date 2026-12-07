<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset('assets/icon.png') }}" />
    <title>NusaKirim – Pengiriman & Distribusi Barang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet" />
</head>
<body>
<div class="container">
    <header>
        <nav>
            <div class="logo">
                <img src="{{ asset('assets/logo.png') }}" alt="NusaKirim" />
            </div>
            <ul>
                <li><a href="#">Beranda</a></li>
                <li><a href="#jalur">Jalur</a></li>
                <li><a href="{{ route('pengiriman.index') }}" class="btn_login">Admin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        {{-- Pesan sukses setelah form dikirim --}}
        @if(session('sukses'))
            <div style="background:#d5f5e3;color:#1e8449;padding:12px 20px;border-radius:8px;margin:12px 0;font-weight:600">
                {{ session('sukses') }}
            </div>
        @endif

        <div class="jumbotron">
            <div class="jumbotron-text">
                <h1>Kirim Barang ke Seluruh Nusantara dengan Mudah</h1>
                <p>Pilih jalur pengiriman yang sesuai dan percayakan pengiriman barang Anda kepada NusaKirim.</p>
                <a href="#jalur"><button type="button" class="btn_getStarted">Mulai Kirim</button></a>
            </div>
            <div class="jumbotron-img">
                <img src="{{ asset('assets/jumbotron.png') }}" alt="NusaKirim" />
            </div>
        </div>

        {{-- Daftar Jalur Pengiriman --}}
        <div id="jalur" class="cards-categories">
            <h2>Jalur Pengiriman Tersedia</h2>
            <div class="card-categories">
                @forelse($jalur as $data)
                    <div class="card">
                        <div class="card-image">
                            <img src="{{ asset('img_jalur/' . $data->foto) }}" alt="{{ $data->nama_jalur }}" />
                        </div>
                        <div class="card-content">
                            <h5>{{ $data->nama_jalur }}</h5>
                            <p class="description">{{ $data->deskripsi }}</p>
                            <p class="price">Rp{{ number_format($data->tarif, 0, ',', '.') }}/kg</p>
                            <button class="btn_belanja" type="button"
                                    onclick="bukaModal({{ $data->id }})">Pesan</button>
                        </div>
                    </div>

                    {{-- Modal Form Pengiriman --}}
                    <div id="myModal{{ $data->id }}" class="modal-container"
                         onclick="tutupModal({{ $data->id }})">
                        <div class="modal-dialog" onclick="event.stopPropagation()">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title" style="color:#ffb72b">
                                        Form Pengiriman – {{ $data->nama_jalur }}
                                    </h1>
                                </div>
                                <form action="{{ route('buat.pengiriman') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id_jalur" value="{{ $data->id }}">
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="labelmodal">Nama Pengirim :</label>
                                            <input class="inputdata" type="text" name="pengirim"
                                                   placeholder="Nama lengkap pengirim" required />
                                        </div>
                                        <div class="form-group">
                                            <label class="labelmodal">Tujuan :</label>
                                            <input class="inputdata" type="text" name="tujuan"
                                                   placeholder="Contoh: Surabaya → Medan" required />
                                        </div>
                                        <div class="form-group">
                                            <label class="labelmodal">Tarif :</label>
                                            <input class="inputdata" type="text"
                                                   value="Rp{{ number_format($data->tarif, 0, ',', '.') }}/kg"
                                                   readonly />
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                                onclick="tutupModal({{ $data->id }})">Batal</button>
                                        <button type="submit" class="btn btn-yellow">Daftarkan Pengiriman</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="text-align:center;color:red">Data jalur kosong.</p>
                @endforelse
            </div>
        </div>
    </main>

    <footer>
        <h4>&copy; NusaKirim – Praktikum Pemrograman Web 2026</h4>
    </footer>
</div>

<script>
    function bukaModal(id) {
        document.getElementById('myModal' + id).style.display = 'flex';
    }
    function tutupModal(id) {
        document.getElementById('myModal' + id).style.display = 'none';
    }
</script>
</body>
</html>
