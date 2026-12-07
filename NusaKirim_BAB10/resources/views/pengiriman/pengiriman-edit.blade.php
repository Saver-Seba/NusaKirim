@extends('layouts.app')

@section('title', 'Ubah Pengiriman')

@section('content')
  <h1>Ubah Pengiriman</h1>
  <p class="subtitle">Ubah data pengiriman</p>

  <div class="form-entry">
    <form action="{{ route('pengiriman.update', $pengiriman->id) }}" method="POST">
      @csrf

      <label>No. Resi (tidak bisa diubah)</label>
      <input class="input" type="text" value="{{ $pengiriman->no_resi }}" disabled />

      <label for="pengirim">Nama Pengirim</label>
      <input class="input" type="text" id="pengirim" name="pengirim"
             value="{{ old('pengirim', $pengiriman->pengirim) }}" />
      @error('pengirim')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="tujuan">Tujuan</label>
      <input class="input" type="text" id="tujuan" name="tujuan"
             value="{{ old('tujuan', $pengiriman->tujuan) }}" />
      @error('tujuan')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <label for="id_jalur">Jalur Pengiriman</label>
      <select class="input" id="id_jalur" name="id_jalur">
        @foreach($jalur as $j)
          <option value="{{ $j->id }}"
            {{ old('id_jalur', $pengiriman->id_jalur) == $j->id ? 'selected' : '' }}>
            {{ $j->nama_jalur }}
          </option>
        @endforeach
      </select>

      <label for="status">Status</label>
      <select class="input" id="status" name="status">
        @foreach(['Diproses','Dikirim','Selesai'] as $s)
          <option value="{{ $s }}"
            {{ old('status', $pengiriman->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
        @endforeach
      </select>

      <label for="tanggal">Tanggal</label>
      <input class="input" type="date" id="tanggal" name="tanggal"
             value="{{ old('tanggal', $pengiriman->tanggal) }}" />
      @error('tanggal')
        <p style="font-size:11px;color:red;margin:0 0 8px">{{ $message }}</p>
      @enderror

      <button type="submit" class="btn btn-simpan">Ubah</button>
    </form>
  </div>
@endsection
