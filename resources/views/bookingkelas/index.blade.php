@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-header d-flex justify-content-between align-item-center ">
                <h5 class="card-title mb-0">Data Booking Kelas</h5>
                <div>
                    <a href="{{ route('bookingkelas.create') }}" class="btn btn-primary">Tambah Data</a>
                </div>
            </div>

            <table class="table table-bordered mt-3" id="table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Member ID</th>
                        <th>Kelas ID</th>
                        <th>Tanggal Booking</th>
                        <th>Status</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookingkelas as $index => $item )
                        <tr>
                            <td>{{$item->booking_id}}</td>
                            <td>{{$item->member_id}}</td>
                            <td>{{$item->class_id}}</td>
                            <td>{{$item->tanggal_booking}}</td>
                            <td>{{$item->status}}</td>
                         
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
