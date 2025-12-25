@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-item-center">
            <div class="h4 card-title">Form Isi Data Anggota</div>
            <div class="div">
                <a href="{{ route('anggota.index') }}">Kembali</a> 
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('anggota.store') }}" method="POST" class="">
                @csrf
                <div class="form-group">
                    <label for="nama_anggota">Nama Anggota</label>
                    <input type="text" name="nama_anggota" id="nama_anggota" class="form-control" autofocus>
                    @error('nama_anggota')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <br>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" id="alamat" class="form-control" autofocus>
                </div>
                <br>
                <div class="form-group">
                    <label for="no_telepon">No Telepon</label>
                    <input type="text" name="no_telepon" id="no_telepon" class="form-control" autofocus>
                </div>
                <br>
                <div class="form-group">
                    <label for="jenis_anggota">Jenis Anggota</label>
                    <select name="jenis_anggota" id="jenis_anggota" class="form-control">
                        <option value="Reguler">Reguler</option>
                        <option value="Member">Member</option>
                        <option value="Premium">Premium</option>
                    </select>
                </div>
                <br>
                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" autofocus>
                </div>
                 <br>
                <div class="form-group">
                    <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
                    <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa" class="form-control" autofocus>
                </div>
                 <br>
                <div class="form-group">
                    <label for="status_anggota">Status Anggota</label>
                    
                    
                    <select name="status_anggota" id="status_anggota" class="form-control">
                        <option value="Aktif">Aktif</option>
                        <option value="Tidak Aktif">Tidak Akitf</option>
                       
                    </select>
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