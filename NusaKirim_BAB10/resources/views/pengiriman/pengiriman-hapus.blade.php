@extends('layouts.app')

@section('title', 'Hapus Pengiriman')

@section('content')
  <h1>Hapus Pengiriman</h1>
  <p class="subtitle">Data berikut akan dihapus secara permanen</p>

  <div class="form-entry">
    <h3>Ingin menghapus pengiriman {{ $pengiriman->no_resi }}?</h3>
    <table class="table-data" style="margin:16px 0">
      <tr><th>No. Resi</th><td>{{ $pengiriman->no_resi }}</td></tr>
      <tr><th>Pengirim</th><td>{{ $pengiriman->pengirim }}</td></tr>
      <tr><th>Tujuan</th><td>{{ $pengiriman->tujuan }}</td></tr>
      <tr><th>Jalur</th><td>{{ $pengiriman->jalur->nama_jalur ?? '-' }}</td></tr>
      <tr><th>Status</th><td>{{ $pengiriman->status }}</td></tr>
      <tr><th>Tanggal</th><td>{{ \Carbon\Carbon::parse($pengiriman->tanggal)->format('d M Y') }}</td></tr>
    </table>
    <form>
      <a href="{{ route('pengiriman.destroy', $pengiriman->id) }}"
         class="btn-delete" style="display:inline-block;text-decoration:none">Ya, Hapus</a>
      <a href="{{ route('pengiriman.index') }}"
         class="btn" style="display:inline-block;text-decoration:none;margin-left:8px">Batal</a>
    </form>
  </div>
@endsection
