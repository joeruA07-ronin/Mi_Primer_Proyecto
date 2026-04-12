<!DOCTYPE html>

<html>
<head>
    <title>Registro de Usuario</title>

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

    .container {
        background: #f1f1f1;
        padding: 30px;
        border-radius: 15px;
        width: 320px;
        text-align: center;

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

    /* SIN rebote */
    .container:hover {
        box-shadow: 0px 15px 35px rgba(0,0,0,0.4),
                    0px 0px 20px #8baea8;
    }

    h1 {
        margin-bottom: 20px;
        color: #2f3e46;
        text-shadow: 0px 0px 8px #8baea8;
    }

    input {
        width: 90%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 8px;
        border: 1px solid #4f6d7a;
        outline: none;
    }

    input:focus {
        border-color: #8baea8;
        box-shadow: 0px 0px 8px #8baea8;
    }

    button {
        background: #4f6d7a;
        color: white;
        border: 1px solid #2f3e46;
        padding: 10px;
        width: 100%;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;

        box-shadow: 0px 0px 10px #8baea8;
        transition: box-shadow 0.3s;
    }

    /* SIN cambio de color */
    button:hover {
        box-shadow: 0px 0px 18px #8baea8;
    }
</style>
```

</head>
<body>

```
<div class="container">
    <h1>Formulario</h1>

    <form method="POST" action="/procesar">
        @csrf

        <input type="text" name="nombre" placeholder="Tu nombre" required>

        <input type="number" name="edad" placeholder="Tu edad" required>

        <button type="submit">Enviar</button>
    </form>
</div>
```

</body>
</html>
