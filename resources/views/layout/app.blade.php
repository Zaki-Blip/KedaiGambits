<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#111;
        }

        .container{
            width:100%;
            min-height:100vh;

            background:
            linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
            url('{{ asset('image/background.jpg') }}');

            background-size:cover;
            background-position:center;
            padding:20px;
        }

        .navbar{
            width:100%;
            background:white;
            padding:10px 20px;
            border-radius:15px;

            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            display:flex;
            align-items:center;
            gap:10px;
        }

        .logo img{
            width:40px;
            height:40px;
            border-radius:50%;
        }

        .menu{
            display:flex;
            gap:20px;
            align-items:center;
        }

        .menu a,
        .logout-form button{
            text-decoration:none;
            color:black;
            font-weight:bold;
            background:transparent;
            border:none;
            cursor:pointer;
            padding:8px 14px;
            border-radius:14px;
            transition:background 0.2s ease;
        }

        .menu a:hover,
        .logout-form button:hover{
            background:rgba(89,255,0,0.15);
        }

        .menu a{
            display:inline-block;
        }

        .logout-form{
            display:inline;
        }

        .content{
            margin-top:30px;
        }

        .title{
            text-align:center;
            color:#7CFC00;
            background:white;
            width:200px;
            margin:auto;
            padding:10px;
            border-radius:20px;
            font-weight:bold;
        }

        .btn{
            background:#59ff00;
            color:white;
            border:none;
            padding:10px 20px;
            border-radius:20px;
            font-weight:bold;
            cursor:pointer;
        }

    </style>

    @yield('css')
</head>
<body>

<div class="container">

    <div class="navbar">

        <div class="logo">
            <img src="{{ asset('image/logo.png') }}">
            <b>KEDAI GAMBITS</b>
        </div>

        <div class="menu">
            @auth
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('keranjang') }}">Keranjang</a>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>

    </div>

    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>
