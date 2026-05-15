@extends('layout.app')

@section('title', 'Detail')

@section('content')

<div style="
width:400px;
margin:auto;
background:white;
padding:20px;
border-radius:20px;
text-align:center;
">

    <img src="{{ asset('image/miyam.png') }}"
         style="width:100%;border-radius:15px;">

    <br><br>

    <h2>MIE AYAM</h2>

    <br>

    <p>
        Mie ayam dengan topping ayam spesial,
        pangsit, dan kuah gurih.
    </p>

    <br>

    <button class="btn">
        ORDER NOW
    </button>

</div>

@endsection
