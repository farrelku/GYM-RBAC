@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">

            <div class="card-header d-flex justify-content-between align-item-center ">
                <h5 class="card-title mb-0">Data Promo Yang Digunakan</h5>
                
            </div>

            <table class="table table-bordered mt-3" id="table">
                <thead>
                    <tr>
                        <th>Applied ID</th>
                        <th>Payment ID</th>
                        <th>Diskon ID</th>
                        
                </thead>
                <tbody>
                    @foreach ($promoyangdigunakan as $index => $item )
                        <tr>
                            <td>{{$item->applied_id}}</td>
                            <td>{{$item->payment_id}}</td>
                            <td>{{$item->diskon_id}}</td>
                          
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
