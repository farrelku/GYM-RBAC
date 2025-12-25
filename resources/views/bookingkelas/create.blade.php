@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-item-center">
            <div class="h4 card-title">Form Isi Data Anggota</div>
            <div class="div">
                <a href="{{ route('bookingkelas.index') }}">Kembali</a> 
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('bookingkelas.store') }}" method="POST" class="">
                @csrf
                <div class="form-group">
                    <label for="booking_id">Booking ID</label>
                    <input type="number" name="booking_id" id="booking_id" class="form-control" autofocus>
                    @error('nama')
                        <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <br>
                <div class="form-group">
                    <label for="member_id">Member ID</label>
                    <input type="number" name="member_id" id="member_id" class="form-control" autofocus>
                </div>
                <br>
                <div class="form-group">
                    <label for="class_id">Class ID</label>
                    <input type="number" name="class_id" id="class_id" class="form-control" autofocus>
                </div>
                <br>
                <div class="form-group">
                    <label for="tanggal_booking">Tanggal Booking</label>
                    <input type="date" name="tanggal_booking" id="tanggal_booking" class="form-control" autofocus>
                </div>
                <br>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control">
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