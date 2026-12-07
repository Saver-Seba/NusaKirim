@extends('layouts.app')

@section('title', 'Hapus Jalur')

@section('content')
  <h1>Hapus Jalur</h1>
  <p class="subtitle">Data berikut akan dihapus secara permanen</p>

  <div class="form-entry">
    <h3>Ingin menghapus jalur {{ $jalur->nama_jalur }}?</h3>
    <img class="foto-saat-ini"
         src="{{ asset('img_jalur/' . $jalur->foto) }}"
         alt="{{ $jalur->nama_jalur }}" />

    <a href="{{ route('jalur.destroy', $jalur->id) }}"
       class="btn-delete"
       style="display:inline-block;text-decoration:none">Ya, Hapus</a>
    <a href="{{ route('jalur.index') }}"
       class="btn"
       style="display:inline-block;text-decoration:none;margin-left:8px">Batal</a>
  </div>
@endsection
