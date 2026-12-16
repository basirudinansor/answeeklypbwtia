@extends('layouts.backend')

@section('content')
    <div class="container mt-4">
        <h3>Data Mahasiswa</h3>
        <a href="/tambahmahasiswa" type="button" class="btn btn-success mt-4">Tambah +</a>
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Nim</th>
                    <th scope="col">Prodi</th>
                    <th scope="col">Email</th>
                    <th scope="col">No. HP</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1 ?>
                @foreach ($datas as $data)               
                <tr>
                    <th scope="row">{{ $no }}</th>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->nim }}</td>
                    <td>{{ $data->prodi }}</td>
                    <td>{{ $data->email }}</td>
                    <td>{{ $data->nohp }}</td>
                    <td>{{ $data->foto }}</td>
                    <td>
                        <a href="/tampildata/{{ $data->id }}" type="button" class="btn btn-primary">Edit</a>                         
                        <a href="/deletedata/{{ $data->id }}" type="button" class="btn btn-danger" onclick="return confirm('Data {{$data->nama}} akan hilang permanen, apakah anda yakin ingin menghapus?')" >Hapus</a>
                    </td>
                </tr>  
                <?php $no++ ?>                  
                @endforeach
            </tbody>
            </table>
    </div>
@endsection