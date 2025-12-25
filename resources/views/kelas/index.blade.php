@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-header d-flex justify-content-between align-item-center ">
                <h5 class="card-title mb-0">Data Kelas</h5>
                 <div>
                    <a href="{{ route('kelas.create') }}" class="btn btn-primary">Tambah Data</a>
                </div>
            </div>

            <table class="table table-bordered mt-3" id="table">
                <thead>
                    <tr>
                        <th>Class ID</th>
                        <th>Nama Kelas</th>
                        <th>Kapasitas</th>
                        <th>Jadwal</th>
                        <th>Instruktur ID</th>
                        <th>Harga Kelas</th>
                    
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kelas as $index => $item )
                        <tr>
                            <td>{{$item->class_id}}</td>
                            <td>{{$item->nama_kelas}}</td>
                            <td>{{$item->kapasitas}}</td>
                            <td>{{$item->jadwal}}</td>
                            <td>{{$item->instruktur_id}}</td>
                            <td>Rp {{ number_format($item->harga_kelas, 0, ',', '.') }}</td>
                         
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
