@extends('layouts.app')
@section('content')

<div class="container"> 
<div class="card"> 
<div class="card-body"> 
<h2 class="mb-4">Ini Dashboard Admin</h2>

<div class="d-flex flex-wrap gap-2">
    <a href="/member/bookingkelas" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Booking Kelas</a>

    <a href="/member/kelas" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Kelas</a>
   
     <a href="/member/rencanadiet" class="btn mb-2" style="background-color: white; border: 1px solid black; color: black">Rencana Diet</a>
</div>

</div>

</div>

</div>

@endsection