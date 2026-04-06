<!DOCTYPE html>
<html>
<head>
    <title>Resultado</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #263650, #637991);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            width: 320px;
            box-shadow: 0px 10px 25px rgba(214,184,150,0.5),
                        0px 0px 15px #79708B;
            border: 2px solid #3D4B68;
            transition: 0.3s;
        }
        .box:hover {
            transform: scale(1.03);
            box-shadow: 0px 15px 35px rgba(214,184,150,0.6),
                        0px 0px 20px #496976;
        }

        h1 {
            color: #263650;
            text-shadow: 0px 0px 10px #C9C7A1;
        }
        
        .btn {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: white;
            background: #642226;
            padding: 10px 20px;
            border-radius: 8px;
            border: 1px solid #272D4D;
            box-shadow: 0px 0px 10px  #9BAEA7;
            transition: 0.3s;
        }

        .btn:hover {
            background: #94AA93;
            box-shadow: 0px 0px 15px #8BAEA8;
        }
    </style>

</head>
<body>

    <div class="box">
        <h1>{{ $mensaje }}</h1>

        <a href="/" class="btn">Volver</a>
    </div>

</body>
</html>