@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-header d-flex justify-content-between align-item-center ">
                <h5 class="card-title mb-0">Data Instruktur</h5>
                <div>
                    <a href="{{ route('instruktur.create') }}" class="btn btn-primary">Tambah Data</a>
                </div>
            </div>

            <table class="table table-bordered mt-3" id="table">
                <thead>
                    <tr>
                        <th>Instruktur ID</th>
                        <th>Nama</th>
                        <th>Spesialisasi</th>
                        <th>No Telepon</th>
                        <th>Email</th>
                        <th>Pengalaman</th>
                        <th>Sertifikasi</th>
                  
                    </tr>
                </thead>
                <tbody>
                    @foreach ($instruktur as $index => $item )
                        <tr>
                            <td>{{$index + 1}}</td>
                            <td>{{$item->nama}}</td>
                            <td>{{$item->spesialisasi}}</td>
                            <td>{{$item->no_telepon}}</td>
        
                            <td>{{$item->email}}</td>
                            <td>{{$item->pengalaman}}</td>
                            <td>{{$item->sertifikasi}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
