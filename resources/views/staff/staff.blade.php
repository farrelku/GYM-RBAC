@extends('layouts.app')
@section('content')

<div class="container"> 
<div class="card"> 
<div class="card-body"> 
<h2 class="mb-4">Ini Dashboard Staff</h2>

<div class="d-flex flex-wrap gap-2">
    <a href="/staff/anggota" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Daftar Anggota</a>
    <a href="/staff/bookingkelas" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Booking Kelas</a>
    <a href="/staff/pembayaran" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Pembayaran Pagination</a>
    <a href="/staff/promodandiskon" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Promo Dan Diskon</a>
 

</div>

</div>

</div>

@endsection