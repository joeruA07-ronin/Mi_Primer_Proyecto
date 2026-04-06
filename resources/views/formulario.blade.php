<!DOCTYPE html>
<html>
<head>
    <title>Registro de Usuario</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #200100, #E5A342);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 320px;
            text-align: center;
            box-shadow: 0px 10px 25px rgba(254,206,121,0.5),
                        0px 0px 10px #D89987;
                        
            transition: 0.3s;
            border: 2px solid #824846;
        }
        .container:hover {
    transform: scale(1.03);
}
        h1 {
            margin-bottom: 20px;
            color: #B14A37;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #8C0901;
            outline: none;
        }

        input:focus {
            border-color: #D38C54;
            box-shadow: 0px 0px 5px #D89987;
        }

        button {
            background: #D9D2C0;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            box-shadow: 0px 0px 10px #D89987;
            background: #570102;
        }
    </style>

</head>
<body>

    <div class="container">
        <h1>Formulario</h1>

        <form method="POST" action="/procesar">
            @csrf

            <input type="text" name="nombre" placeholder="Tu nombre" required>

            <input type="number" name="edad" placeholder="Tu edad" required>

            <button type="submit">Enviar</button>
        </form>
    </div>

</body>
</html>