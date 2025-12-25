@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-header d-flex justify-content-between align-item-center ">
                <h5 class="card-title mb-0">Data Anggota</h5>
                <div>
                    <a href="{{ route('anggota.create') }}" class="btn btn-primary">Tambah Data</a>
                </div>
            </div>

            <table class="table table-bordered mt-3" id="table">
                <thead>
                    <tr>
                        <th>Member ID</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No Telepon</th>
                        <th>Jenis Anggota</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Kadaluarsa</th>
                        <th>Status Anggota</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($anggota as $index => $item )
                        <tr>
                            <td>{{$item->member_id}}</td>
                            <td>{{$item->nama}}</td>
                            <td>{{$item->alamat}}</td>
                            <td>{{$item->no_telepon}}</td>
                            <td>{{$item->alamat}}</td>
                            <td>{{$item->tanggal_mulai}}</td>
                            <td>{{$item->tanggal_kadaluarsa}}</td>
                            <td>{{$item->status_anggota}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
