<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;
        }

        .container{
            width:100%;
            height:100vh;

            background:
            linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
            url('{{ asset('image/background.jpg') }}');

            background-size:cover;
            background-position:center;

            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-box{
            width:400px;
            color:white;
            text-align:center;

            background:rgba(255,255,255,0.08);
            padding:30px;
            border-radius:20px;
            backdrop-filter:blur(10px);
        }

        .logo{
            width:130px;
            height:130px;
            border-radius:50%;
            background:white;
            margin:auto;

            display:flex;
            justify-content:center;
            align-items:center;
        }

        .logo img{
            width:80px;
        }

        .title{
            margin-top:15px;
            font-size:36px;
            font-weight:bold;
        }

        .subtitle{
            color:#ff3b3b;
            font-style:italic;
            font-weight:bold;
            margin-bottom:25px;
        }

        .form-title{
            font-size:30px;
            font-weight:bold;
            margin-bottom:20px;
        }

        .input-group{
            margin-bottom:18px;
            text-align:left;
        }

        .input-group label{
            display:block;
            margin-bottom:5px;
            font-size:18px;
        }

        .input-group input{
            width:100%;
            padding:12px;
            border:none;
            border-radius:10px;
            outline:none;
            font-size:16px;
            transition:0.3s;
        }

        .input-group input:focus{
            box-shadow:0 0 10px #59ff00;
        }

        .btn{
            width:180px;
            padding:12px;
            border:none;
            border-radius:30px;
            background:#59ff00;
            color:white;
            font-size:24px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
            margin-top:10px;
        }

        .btn:hover{
            background:#3fd400;
        }

        .error{
            background:red;
            padding:10px;
            border-radius:8px;
            margin-bottom:15px;
        }

        .register-link{
            margin-top:15px;
        }

        .register-link a{
            color:#59ff00;
            text-decoration:none;
            font-weight:bold;
        }

        .register-link a:hover{
            text-decoration:underline;
        }

        @media(max-width:500px){

            .login-box{
                width:90%;
            }

            .title{
                font-size:28px;
            }

            .form-title{
                font-size:24px;
            }
        }

    </style>
</head>
<body>

<div class="container">

    <div class="login-box">

        <div class="logo">
            <img src="{{ asset('image/logo.png') }}" alt="logo">
        </div>

        <div class="title">KEDAI GAMBITS</div>
        <div class="subtitle">Sekali Dateng Gabisa Pulang</div>

        <div class="form-title">LOGIN</div>

        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="input-group">
                <label>EMAIL</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>PASSWORD</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn">
                LOGIN
            </button>

            <div class="register-link">
                <a href="{{ route('register') }}">
                    BELUM PUNYA AKUN?
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>
