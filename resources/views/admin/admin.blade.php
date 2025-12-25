@extends('layouts.app')
@section('content')

<div class="container"> 
<div class="card"> 
<div class="card-body"> 
<h2 class="mb-4">Ini Dashboard Admin</h2>

<div class="d-flex flex-wrap gap-2">
    <a href="/admin/anggota" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Daftar Anggota</a>
    <a href="/admin/pembayaranonpag" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Pembayaran Non Pagination</a>
    <a href="/admin/pembayaran" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Pembayaran Pagination</a>
    <a href="/admin/ahligizi" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Ahli Gizi</a>
    <a href="/admin/bookingkelas" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Booking Kelas</a>
    <a href="/admin/instruktur" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Instruktur</a>
    <a href="/admin/kelas" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Kelas</a>
    <a href="/admin/personaltraining" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Personal Training</a>
    <a href="/admin/promodandiskon" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Promo Dan Diskon</a>
     <a href="/admin/promoyangdigunakan" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Promo yang Digunakan</a>
     <a href="/admin/rencanadiet" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Rencana Diet</a>
</div>

</div>

</div>

</div>

@endsection