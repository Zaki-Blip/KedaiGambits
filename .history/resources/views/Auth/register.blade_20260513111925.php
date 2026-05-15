<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #111;
        }

        .container{
            width: 100%;
            height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('{{ asset('image/background.jpg') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-box{
            width: 400px;
            text-align: center;
            color: white;
        }

        .logo{
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: white;
            margin: auto;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .logo img{
            width: 80px;
        }

        .title{
            margin-top: 15px;
            font-size: 36px;
            font-weight: bold;
        }

        .subtitle{
            color: #ff3b3b;
            font-style: italic;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .form-title{
            font-size: 28px;
            margin-bottom: 20px;
        }

        .input-group{
            margin-bottom: 18px;
            text-align: left;
        }

        .input-group label{
            display: block;
            margin-bottom: 5px;
            font-size: 18px;
        }

        .input-group input{
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            outline: none;
            font-size: 16px;
        }

        .btn{
            width: 160px;
            padding: 12px;
            border: none;
            border-radius: 30px;
            background: #59ff00;
            color: white;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn:hover{
            background: #46cc00;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="register-box">

        <div class="logo">
            <img src="{{ asset('image/logo.png') }}" alt="logo">
        </div>

        <div class="title">KEDAI GAMBITS</div>
        <div class="subtitle">Sekali Dateng Gabisa Pulang</div>

        <div class="form-title">REGISTER</div>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div class="input-group">
                <label>USERNAME :</label>
                <input type="text" name="name" required>
            </div>

            <div class="input-group">
                <label>EMAIL :</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>PASSWORD :</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn">
                SIGN IN
            </button>
        </form>

    </div>
</div>

</body>
</html>
