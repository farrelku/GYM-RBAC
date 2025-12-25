@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-item-center">
            <div class="h4 card-title">Form Isi Data Anggota</div>
            <div class="div">
                <a href="{{ route('kelas.index') }}">Kembali</a> 
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('anggota.store') }}" method="POST" class="">
                @csrf
                <div class="form-group">
                    <label for="class_id">Kelas ID</label>
                    <input type="number" name="class_id" id="class_id" class="form-control" autofocus>
                    @error('nama_anggota')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <br>
                <div class="form-group">
                    <label for="nama_kelas">Nama Kelas</label>
                    <input type="text" name="nama_kelas" id="nama_kelas" class="form-control" autofocus>
                </div>
                <br>
                <div class="form-group">
                    <label for="kapasitas">Kapasitas</label>
                    <input type="text" name="kapasitas" id="kapasitas" class="form-control" autofocus>
                </div>
                <br>
                <div class="form-group">
                    <label for="jadwal">Jadwal</label>
                    <input type="date" name="jadwal" id="jadwal" class="form-control" autofocus>
                    
                </div>
                <br>
                <div class="form-group">
                    <label for="instruktur_id">Instruktur ID</label>
                    <input type="number" name="instruktur_id" id="instruktur" class="form-control" autofocus>
                </div>
                 <br>
                <div class="form-group">
                    <label for="harga_kelas">Harga Kelas</label>
                    <input type="number" name="harga_kelas" id="harga_kelas" class="form-control" autofocus>
                </div>
                <br>
                <div>
                    <button class="btn btn-primary">Tambah Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection