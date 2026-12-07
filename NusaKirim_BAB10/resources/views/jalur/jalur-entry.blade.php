@extends('layouts.app')

@section('title', 'Tambah Jalur')

@section('content')
  <h1>Tambah Jalur</h1>
  <p class="subtitle">Isi data jalur pengiriman baru</p>

  <div class="form-entry">
    <form action="{{ route('jalur.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <label for="nama_jalur">Nama Jalur</label>
      <input class="input" type="text" id="nama_jalur" name="nama_jalur"
             placeholder="Contoh: Darat" value="{{ old('nama_jalur') }}" />
      @error('nama_jalur')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="tarif">Tarif (per kg)</label>
      <input class="input" type="number" id="tarif" name="tarif"
             placeholder="Contoh: 15000" value="{{ old('tarif') }}" />
      @error('tarif')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="deskripsi">Deskripsi</label>
      <input class="input" type="text" id="deskripsi" name="deskripsi"
             placeholder="Deskripsi singkat jalur pengiriman"
             value="{{ old('deskripsi') }}" />
      @error('deskripsi')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="foto">Foto</label>
      <input class="input" type="file" id="foto" name="foto" />
      @error('foto')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <button type="submit" class="btn btn-simpan">Simpan</button>
    </form>
  </div>
@endsection
