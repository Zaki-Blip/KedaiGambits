@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

<div style="
width:500px;
margin:auto;
background:white;
padding:40px;
border-radius:20px;
text-align:center;
">

    <h2>CONFIRM ORDER</h2>

    <br><br>

    <div style="
    width:150px;
    height:150px;
    border:2px solid black;
    border-radius:50%;
    margin:auto;

    display:flex;
    justify-content:center;
    align-items:center;
    font-size:70px;
    color:green;
    ">
        ✓
    </div>

    <br>

    <h3 style="color:red;">
        Order Successful!!
    </h3>

    <br>

    <a href="{{ route('home') }}">
        <button class="btn">KEMBALI</button>
    </a>

</div>

@endsection
