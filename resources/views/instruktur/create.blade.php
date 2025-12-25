@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-item-center">
            <div class="h4 card-title">Form Isi Data Instruktur</div>
            <div class="div">
                <a href="{{ route('instruktur.index') }}">Kembali</a> 
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('instruktur.store') }}" method="POST" class="">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" name="nama" id="nama" class="form-control" autofocus>
                    @error('nama')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <br>
                <div class="form-group">
                    <label for="spesialisasi">Spesialisasi</label>
                    <input type="text" name="spesialisasi" id="spesialisasi" class="form-control" autofocus>
                </div>
                <br>
                <div class="form-group">
                    <label for="no_telepon">No Telepon</label>
                    <input type="text" name="no_telepon" id="no_telepon" class="form-control" autofocus>
                </div>
                <br>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" class="form-control" autofocus>
                </div>
                <br>
                <div class="form-group">
                    <label for="pengalaman">Pengalaman</label>
                    <input type="text" name="pengalaman" id="pengalaman" class="form-control" autofocus>
                </div>
               
                 <br>
                <div class="form-group">
                    <label for="sertifikasi">Sertifikasi</label>
                       <input type="text" name="sertifikasi" id="sertifikasi" class="form-control" autofocus>
                    
                    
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