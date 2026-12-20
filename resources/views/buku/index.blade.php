
@extends('adminlte::page')

@section('title', 'Data Buku')

@section('content_header')
    <h1>Data Buku Perpustakaan</h1>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <a href="{{ route('buku.create') }}"
               class="btn btn-primary">
                Tambah Buku
            </a>
        </div>

        <div class="card-body">

            <table id="tabelBuku"
                   class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Tahun Terbit</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($buku as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->kd_buku }}</td>
                            <td>{{ $item->judul_buku }}</td>
                            <td>{{ $item->tahun_terbit }}</td>
                            <td>
                                {{ $item->kategori->nama_kategori }}
                            </td>
                            <td>
                                <a href="{{ route('buku.edit', $item->kd_buku) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('buku.destroy', $item->kd_buku) }}"
                                      method="POST"
                                      style="display:inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Hapus data buku ini?')">
                                        Hapus
                                    </button>

                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

@stop

@section('css')
    <link rel="stylesheet"
          href="https://cdn.datatables.net/2.3.5/css/dataTables.bootstrap5.min.css">
@stop

@section('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#tabelBuku').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Selanjutnya"
                    },
                    zeroRecords: "Data tidak ditemukan"
                }
            });
        });
    </script>
@stop
