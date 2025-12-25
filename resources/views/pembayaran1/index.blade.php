@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-header">
                <h5 class="card-title mb-0">Data Pembayaran Pagination</h5>
            </div>

            <table class="table table-bordered mt-3" id="table">
                <thead>
                    <tr>
                        <th>Payment ID</th>
                        <th>Member ID</th>
                        <th>Tanggal Pembayaran</th>
                        <th>Nominal</th>
                        <th>Status Pembayaran</th>
                        <th>Jenis Transaksi</th>
                        
                    </tr>
                </thead>
                <tbody>
@php
    $limit = 50000;   // jumlah data yang ditampilkan
    $count = 0;
@endphp

@foreach ($pembayaran as $item)
    @if ($count >= $limit)
        @break
    @endif

    <tr>
        <td>{{ $item->payment_id }}</td>
        <td>{{ $item->member_id }}</td>
        <td>{{ $item->tanggal_pembayaran }}</td>
        <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
        <td>{{ $item->status_pembayaran }}</td>
        <td>{{ $item->jenis_transaksi }}</td>
    </tr>

    @php $count++; @endphp
@endforeach
</tbody>

            </table>

        </div>
    </div>
</div>
@endsection
