<!DOCTYPE html>

<html>
<head>
    <title>Registro de Usuario</title>

```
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

    .container {
        background: rgba(255, 255, 255, 0.08);
        padding: 30px;
        border-radius: 15px;
        width: 320px;
        text-align: center;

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

    .container:hover {
        box-shadow: 0px 10px 40px rgba(0,0,0,0.7);
    }

    h1 {
        margin-bottom: 20px;
        color: #e2e8f0;
    }

    input {
        width: 90%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 8px;
        border: none;
        outline: none;

        background: rgba(255,255,255,0.1);
        color: white;
    }

    input::placeholder {
        color: #cbd5f5;
    }

    input:focus {
        box-shadow: 0px 0px 8px #38bdf8;
    }

    button {
        background: rgba(56, 189, 248, 0.2);
        color: white;
        border: 1px solid #38bdf8;
        padding: 10px;
        width: 100%;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;

        transition: box-shadow 0.3s;
    }

    button:hover {
        box-shadow: 0px 0px 12px #38bdf8;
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
