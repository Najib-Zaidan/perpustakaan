
@extends('adminlte::page')

@section('title', 'Edit Buku')

@section('content_header')
    <h1>Edit Data Buku</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('buku.update', $buku->kd_buku) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label>Kode Buku</label>
                <input type="text"
                       class="form-control"
                       value="{{ $buku->kd_buku }}"
                       readonly>
            </div>

            <div class="form-group mb-3">
                <label>Judul Buku</label>
                <input type="text"
                       name="judul_buku"
                       class="form-control"
                       value="{{ old('judul_buku', $buku->judul_buku) }}"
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
                       value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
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

                    @foreach($kategori as $item)
                        <option value="{{ $item->kd_kategori }}"
                            {{ old('kd_kategori', $buku->kd_kategori) == $item->kd_kategori ? 'selected' : '' }}>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach

                </select>

                @error('kd_kategori')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('buku.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop
