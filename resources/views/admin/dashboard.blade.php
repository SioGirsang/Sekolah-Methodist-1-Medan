@extends('layout.admin.app')

@section('title', 'Dashboard Admin')

@section('content')

<h2 style="margin-bottom: 25px; color:#0D3B66;">Dashboard</h2>

<div class="card-container">

    <div class="card">
        <h3>Total User</h3>
        {{-- <p>10</p> <!-- nanti diganti {{ $totalUser }} --> --}}
    </div>

    <div class="card">
        <h3>Total Aduan</h3>
        {{-- <p>35</p> <!-- nanti {{ $totalAduan }} --> --}}
    </div>

    <div class="card">
        <h3>Pending</h3>
        {{-- <p>7</p> <!-- nanti {{ $pending }} --> --}}
    </div>

</div>

@endsection
