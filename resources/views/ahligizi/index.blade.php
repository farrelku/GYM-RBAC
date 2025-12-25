@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-header d-flex justify-content-between align-item-center ">
                <h5 class="card-title mb-0">Data Ahli Gizi</h5>
                 <div>
                    <a href="{{ route('ahligizi.create') }}" class="btn btn-primary">Tambah Data</a>
                </div>
            </div>

            <table class="table table-bordered mt-3" id="table">
                <thead>
                    <tr>
                        <th>Ahli Gizi ID</th>
                        <th>Nama</th>
                        <th>No Telepon</th>
                        <th>Email</th>
                        <th>Sertifikasi</th>
                        <th>Spesialisasi</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($ahligizi as $index => $item )
                        <tr>
                            <td>{{$item->ahli_gizi_id}}</td>
                            <td>{{$item->nama}}</td>
                            <td>{{$item->no_telepon}}</td>
                            <td>{{$item->email}}</td>
                            <td>{{$item->sertifikasi}}</td>
                            <td>{{$item->spesialisasi}}</td>
                    
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
