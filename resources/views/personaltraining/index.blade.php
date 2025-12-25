@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-header d-flex justify-content-between align-item-center ">
                <h5 class="card-title mb-0">Data Personal Training</h5>
                
            </div>

            <table class="table table-bordered mt-3" id="table">
                <thead>
                    <tr>
                        <th>Training ID</th>
                        <th>Member ID</th>
                        <th>Instruktur ID</th>
                        <th>Tanggal Selesai</th>
                        <th>Waktu Sesi</th>
                        <th>Catatan Pelatih</th>
                        <th>Harga Sesi</th>
                     
                    </tr>
                </thead>
                <tbody>
                    @foreach ($personaltraining as $index => $item )
                        <tr>
                            <td>{{$item->training_id}}</td>
                            <td>{{$item->member_id}}</td>
                            <td>{{$item->instruktur_id}}</td>
                            <td>{{$item->tanggal_sesi}}</td>
                            <td>{{$item->waktu_sesi}}</td>
                            <td>{{$item->catatan_pelatih}}</td>
                            <td>Rp {{ number_format($item->harga_sesi, 0, ',', '.') }}</td>
                            
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
