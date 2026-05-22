<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso Restrito</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        .login-container{
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 18px;
            width: 350px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .login-container h2{
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .input-group{
            margin-bottom: 20px;
        }

        .input-group label{
            display: block;
            color: #e2e8f0;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .input-group input{
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            outline: none;
            background: rgba(255,255,255,0.15);
            color: white;
            font-size: 15px;
            transition: 0.3s;
        }

        .input-group input::placeholder{
            color: #cbd5e1;
        }

        .input-group input:focus{
            background: rgba(255,255,255,0.25);
            border: 1px solid #60a5fa;
        }

        button{
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #4c81f1;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover{
            background: #43b8fc;
            transform: translateY(-2px);
        }

        .footer-text{
            text-align: center;
            color: #cbd5e1;
            margin-top: 20px;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <h2>🔐 Login do Sistema</h2>

        <!-- Envia os dados para validarLogin.php -->
        <form action="validarLogin.php" method="POST">

            <div class="input-group">
                <label>CPF</label>
                <input type="text" name="cpf" placeholder="Digite seu CPF" required>
            </div>

            <div class="input-group">
                <label>Senha</label>
                <input type="password" name="senha" placeholder="Digite sua senha" required>
            </div>

            <button type="submit">Entrar</button>

        </form>

        <div class="footer-text">
            Sistema Seguro © 2026
        </div>
    </div>

</body>
</html>