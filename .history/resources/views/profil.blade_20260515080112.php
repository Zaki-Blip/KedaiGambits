@extends('layout.app')

@section('title', 'Profil')

@section('content')

<div style="
width:400px;
margin:auto;
background:rgba(255,255,255,0.1);
padding:30px;
border-radius:20px;
backdrop-filter:blur(10px);
text-align:center;
color:white;
">

    <img src="{{ asset('image/profil.png') }}"
         style="
         width:120px;
         height:120px;
         border-radius:50%;
         background:white;
         ">

    <br><br>

    <input type="text" value="Jeki"
    style="width:100%;padding:10px;margin-bottom:15px;">

    <input type="email" value="jeki@gmail.com"
    style="width:100%;padding:10px;margin-bottom:15px;">

    <input type="password" value="12345678"
    style="width:100%;padding:10px;margin-bottom:15px;">

    <button class="btn">
        KEMBALI
    </button>

</div>

@endsection
