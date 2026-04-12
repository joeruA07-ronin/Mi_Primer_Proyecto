<!DOCTYPE html>

<html>
<head>
    <title>Resultado</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #0f172a, #1e293b);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        color: white;
    }

    .box {
        background: rgba(255, 255, 255, 0.08);
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        width: 320px;

        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.2);

        box-shadow: 0px 8px 30px rgba(0,0,0,0.5);

        animation: fadeIn 0.8s ease;
        transition: box-shadow 0.3s;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            filter: blur(10px);
        }
        to {
            opacity: 1;
            filter: blur(0);
        }
    }

    .box:hover {
        box-shadow: 0px 10px 40px rgba(0,0,0,0.7);
    }

    h1 {
        color: #e2e8f0;
    }
    
    .btn {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: white;

        background: rgba(56, 189, 248, 0.2);
        border: 1px solid #38bdf8;

        padding: 10px 20px;
        border-radius: 8px;

        transition: box-shadow 0.3s;
    }

    .btn:hover {
        box-shadow: 0px 0px 12px #38bdf8;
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
