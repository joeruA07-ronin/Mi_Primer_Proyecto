<!DOCTYPE html>

<html>
<head>
    <title>Resultado</title>

```
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #1e2a38, #3e5c76);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .box {
        background: #f1f1f1;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        width: 320px;

        box-shadow: 0px 10px 25px rgba(0,0,0,0.3),
                    0px 0px 15px #8baea8;

        border: 2px solid #4f6d7a;

        animation: aparecer 0.8s ease;
        transition: box-shadow 0.3s;
    }

    @keyframes aparecer {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* SIN rebote: solo cambia sombra */
    .box:hover {
        box-shadow: 0px 15px 35px rgba(0,0,0,0.4),
                    0px 0px 20px #8baea8;
    }

    h1 {
        color: #2f3e46;
        text-shadow: 0px 0px 8px #8baea8;
    }
    
    .btn {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: white;
        background: #4f6d7a;
        padding: 10px 20px;
        border-radius: 8px;
        border: 1px solid #2f3e46;
        box-shadow: 0px 0px 10px #8baea8;

        transition: box-shadow 0.3s;
    }

    /* SIN cambio de color, solo brillo */
    .btn:hover {
        box-shadow: 0px 0px 18px #8baea8;
    }
</style>
```

</head>
<body>

```
<div class="box">
    <h1>{{ $mensaje }}</h1>

    <a href="/" class="btn">Volver</a>
</div>
```

</body>
</html>
