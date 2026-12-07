@extends('layouts.app')

@section('title', 'Tambah Pengiriman')

@section('content')
  <h1>Tambah Pengiriman</h1>
  <p class="subtitle">Isi data pengiriman baru</p>

  <div class="form-entry">
    <form action="{{ route('pengiriman.store') }}" method="POST">
      @csrf

      <label for="no_resi">No. Resi</label>
      <input class="input" type="text" id="no_resi" name="no_resi"
             placeholder="Contoh: NK-2026-010" value="{{ old('no_resi') }}" />
      @error('no_resi')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="pengirim">Nama Pengirim</label>
      <input class="input" type="text" id="pengirim" name="pengirim"
             placeholder="Nama lengkap pengirim" value="{{ old('pengirim') }}" />
      @error('pengirim')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="tujuan">Tujuan</label>
      <input class="input" type="text" id="tujuan" name="tujuan"
             placeholder="Contoh: Surabaya → Medan" value="{{ old('tujuan') }}" />
      @error('tujuan')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="id_jalur">Jalur Pengiriman</label>
      <select class="input" id="id_jalur" name="id_jalur">
        <option value="">-- Pilih Jalur --</option>
        @foreach($jalur as $j)
          <option value="{{ $j->id }}"
            {{ old('id_jalur') == $j->id ? 'selected' : '' }}>
            {{ $j->nama_jalur }}
          </option>
        @endforeach
      </select>
      @error('id_jalur')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="status">Status</label>
      <select class="input" id="status" name="status">
        @foreach(['Diproses','Dikirim','Selesai'] as $s)
          <option value="{{ $s }}"
            {{ old('status', 'Diproses') == $s ? 'selected' : '' }}>{{ $s }}</option>
        @endforeach
      </select>

      <label for="tanggal">Tanggal</label>
      <input class="input" type="date" id="tanggal" name="tanggal"
             value="{{ old('tanggal') }}" />
      @error('tanggal')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <button type="submit" class="btn btn-simpan">Simpan</button>
    </form>
  </div>
@endsection
