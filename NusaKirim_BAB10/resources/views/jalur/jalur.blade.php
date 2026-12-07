@extends('layouts.app')

@section('title', 'Jalur Pengiriman')

@section('content')
  <h1>Jalur Pengiriman</h1>
  <p class="subtitle">Kelola jalur pengiriman yang tersedia di NusaKirim</p>

  <a href="{{ route('jalur.create') }}" class="btn btn-tambah">+ Tambah Jalur</a>

  <div class="panel">
    <table class="table-data">
      <thead>
        <tr>
          <th>Foto</th>
          <th>Jalur</th>
          <th>Deskripsi</th>
          <th>Tarif</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($jalur as $data)
          <tr>
            <td>
              <img
                src="{{ asset('img_jalur/' . $data->foto) }}"
                alt="{{ $data->nama_jalur }}"
                width="80"
              />
            </td>
            <td class="strong">{{ $data->nama_jalur }}</td>
            <td>{{ $data->deskripsi }}</td>
            <td>Rp{{ number_format($data->tarif, 0, ',', '.') }}/kg</td>
            <td>
              <a class="btn-edit" href="{{ route('jalur.edit', $data->id) }}">Edit</a>
              <a class="btn-delete" href="{{ route('jalur.delete', $data->id) }}">Hapus</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" style="text-align:center">Data Kosong</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
