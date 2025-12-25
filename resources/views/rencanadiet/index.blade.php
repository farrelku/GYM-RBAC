@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-header d-flex justify-content-between align-item-center ">
                <h5 class="card-title mb-0">Data Rencana Diet</h5>
               
            </div>

            <table class="table table-bordered mt-3" id="table">
                <thead>
                    <tr>
                        <th>Diet Plan ID</th>
                        <th>Member ID</th>
                        <th>Ahli Gizi ID</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Rencana Makan</th>
                        <th>Catatan Ahli Gizi</th>
                     
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rencanadiet as $index => $item )
                        <tr>
                            <td>{{$item->dietplan_id}}</td>
                            <td>{{$item->member_id}}</td>
                            <td>{{$item->ahli_gizi_id}}</td>
                            <td>{{$item->tanggal_mulai}}</td>
                            <td>{{$item->tanggal_selesai}}</td>
                            <td>{{$item->rencana_makan}}</td>
                            <td>{{$item->catatan_ahli_gizi}}</td>
                       
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
