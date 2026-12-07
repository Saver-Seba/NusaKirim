@extends('layouts.app')

@section('title', 'Pengiriman')

@section('content')
  <h1>Pengiriman</h1>
  <p class="subtitle">Riwayat seluruh pengiriman yang tercatat di NusaKirim</p>

  <a href="{{ route('pengiriman.create') }}" class="btn btn-tambah">+ Tambah Pengiriman</a>
  <a href="{{ route('pengiriman.cetak') }}"
     class="btn" style="background:#27ae60;margin-left:8px;display:inline-block;text-decoration:none">
     &#128438; Cetak PDF
  </a>

  <div class="panel">
    <table class="table-data">
      <thead>
        <tr>
          <th>No. Resi</th><th>Pengirim</th><th>Tujuan</th>
          <th>Jalur</th><th>Status</th><th>Tanggal</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pengiriman as $data)
          <tr>
            <td class="strong">{{ $data->no_resi }}</td>
            <td>{{ $data->pengirim }}</td>
            <td>{{ $data->tujuan }}</td>
            <td>{{ $data->jalur->nama_jalur ?? '-' }}</td>
            <td>
              <span class="pill {{ strtolower($data->status) }}">{{ $data->status }}</span>
            </td>
            <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d M Y') }}</td>
            <td>
              <button class="btn_detail"
                      data-resi="{{ $data->no_resi }}"
                      onclick='showDetails(
                        "{{ $data->tanggal }}",
                        "{{ $data->pengirim }}",
                        "{{ $data->tujuan }}",
                        "{{ $data->jalur->nama_jalur ?? '-' }}",
                        "{{ $data->status }}"
                      )'>Detail</button>
              <a class="btn-edit" href="{{ route('pengiriman.edit', $data->id) }}">Edit</a>
              <a class="btn-delete" href="{{ route('pengiriman.delete', $data->id) }}">Hapus</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" style="text-align:center">Data Kosong</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
