@extends('layouts.app')

@section('title', 'Ubah Jalur')

@section('content')
  <h1>Ubah Jalur</h1>
  <p class="subtitle">Ubah data jalur pengiriman</p>

  <div class="form-entry">
    <form action="{{ route('jalur.update', $jalur->id) }}" method="POST"
          enctype="multipart/form-data">
      @csrf

      <label for="nama_jalur">Nama Jalur</label>
      <input class="input" type="text" id="nama_jalur" name="nama_jalur"
             value="{{ old('nama_jalur', $jalur->nama_jalur) }}" />
      @error('nama_jalur')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="tarif">Tarif (per kg)</label>
      <input class="input" type="number" id="tarif" name="tarif"
             value="{{ old('tarif', $jalur->tarif) }}" />
      @error('tarif')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="deskripsi">Deskripsi</label>
      <input class="input" type="text" id="deskripsi" name="deskripsi"
             value="{{ old('deskripsi', $jalur->deskripsi) }}" />
      @error('deskripsi')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="foto">Foto (kosongkan jika tidak ingin diganti)</label>
      <img class="foto-saat-ini"
           src="{{ asset('img_jalur/' . $jalur->foto) }}"
           alt="Foto saat ini" />
      <input class="input" type="file" id="foto" name="foto" />
      @error('foto')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <button type="submit" class="btn btn-simpan">Ubah</button>
    </form>
  </div>
@endsection
