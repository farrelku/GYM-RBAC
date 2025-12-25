@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-header d-flex justify-content-between align-item-center ">
                <h5 class="card-title mb-0">Data Promo Dan Diskon</h5>
                
            </div>

            <table class="table table-bordered mt-3" id="table">
                <thead>
                    <tr>
                        <th>Diskon ID</th>
                        <th>Nama Promo</th>
                        <th>Deskripsi</th>
                        <th>Presentase Diskon</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Status Promo</th>
                       
                    </tr>
                </thead>
                <tbody>
                    @foreach ($promodandiskon as $index => $item )
                        <tr>
                            <td>{{$item->diskon_id}}</td>
                            <td>{{$item->nama_promo}}</td>
                            <td>{{$item->deskripsi}}</td>
                            <td>{{$item->persentase_diskon}}</td>
                            
                            <td>{{$item->tanggal_mulai}}</td>
                            <td>{{$item->tanggal_selesai}}</td>
                            <td>{{$item->status_promo}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
