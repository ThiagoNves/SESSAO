<?php
session_start();
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sistema PHP</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
            👤
            </div>
            <h1>
                Criar conta
            </h1>
            <p class="subtitulo">
                Preencha seus dados para se cadastrar.
            </p>
            <form action="cadastrar.php" method="POST">
                <div class="campo">
                    <label for="nome">
                        Nome completo
                    </label>
                    <input type="text"
                    id="text"
                    name="nome"
                    placeholder="Digite seu nome"
                    required>
                </div>
 
                <div class="campo">
                    <label for="email">
                        E-mail
                    </label>
                    <input type="email"
                    id="email"
                    name="email"
                    placeholder="Digite seu e-mail"
                    required>
                </div>
 
                <div class="campo">
                    <label for="senha">
                        Senha
                    </label>
                    <input type="password"
                    id="senha"
                    name="senha"
                    placeholder="Digite sua senha"
                    required>
                </div>
                <button type="submit" class="btn-login">
                    Criar conta
                </button>
            </form>
            <p class="cadastro-link">
                Já possui uma conta?
                <a href="index.php">
                    Fazer login
                </a>
            </p>
        </div>
    </div>
</body>
</html>