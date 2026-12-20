
@extends('adminlte::page')

@section('title', 'Tambah Buku')

@section('content_header')
    <h1>Tambah Data Buku</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('buku.store') }}" method="POST">

            @csrf

            <div class="form-group mb-3">
                <label>Kode Buku</label>
                <input type="text"
                       name="kd_buku"
                       class="form-control"
                       value="{{ old('kd_buku') }}"
                       required>
                @error('kd_buku')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label>Judul Buku</label>
                <input type="text"
                       name="judul_buku"
                       class="form-control"
                       value="{{ old('judul_buku') }}"
                       required>
                @error('judul_buku')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label>Tahun Terbit</label>
                <input type="number"
                       name="tahun_terbit"
                       class="form-control"
                       value="{{ old('tahun_terbit') }}"
                       required>
                @error('tahun_terbit')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label>Kategori</label>

                <select name="kd_kategori"
                        class="form-control"
                        required>

                    <option value="">-- Pilih Kategori --</option>

                    @foreach($kategori as $item)
                        <option value="{{ $item->kd_kategori }}"
                            {{ old('kd_kategori') == $item->kd_kategori ? 'selected' : '' }}>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach

                </select>

                @error('kd_kategori')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('buku.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop
