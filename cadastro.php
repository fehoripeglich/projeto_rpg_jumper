<?php
// ==========================================
// CADASTRO.PHP - O JURAMENTO DA GUILDA
// Cadastro de novo usuário (bônus da Aula 30)
// ==========================================

// TODO 1: Importe config.php, functions.php e conexao.php

require_once 'config.php';
require_once 'functions.php';
require_once 'conexao.php';



// TODO 2: Inicie a sessão com session_start(). Se já existir
// $_SESSION['usuario_id'], redirecione para index.php e use exit()
// (quem já está logado não precisa se cadastrar de novo)

session_start();

if(isset($_SESSION['usuario_id'])) {
    header('location: index.php');
    exit();
}



// TODO 3: Inicialize $erro = ''

$erro = '';


// TODO 4: Verifique se o formulário foi enviado (método POST).
// Capture nome, nick, email e senha via $_POST e chame
// cadastrarUsuario($conexao, $nome, $nick, $email, $senha)
//
// Se retornar true:
//   - Redirecione para login.php e use exit()
// Se retornar false:
//   - Defina $erro = 'Não foi possível cadastrar. Esse e-mail já pode estar em uso.'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'] ?? '';
    $nick = $_POST['nick'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $resultado = cadastrarUsuario($conexao, $nome, $nick, $email, $senha);

    if ($resultado) {
        header('location: login.php');
        exit();
    } else {
        $erro = 'Não foi possível cadastrar. Verifique seu e-mail.';
    }

}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📜 Cadastro — Jumper RPG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #0f0f1a;
            color: #e0e0e0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .juramento {
            width: 100%;
            max-width: 420px;
        }

        .topo {
            text-align: center;
            margin-bottom: 24px;
        }

        .topo h1 {
            font-size: 24px;
            color: #f0c060;
            margin-bottom: 6px;
        }

        .topo p {
            font-size: 13px;
            color: #666;
        }

        .card {
            background: #16213e;
            border: 1px solid #1e2a4a;
            border-top: 3px solid #8e44ad;
            border-radius: 12px;
            padding: 32px;
        }

        .campo {
            margin-bottom: 18px;
        }

        .campo label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #8e44ad;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .campo input {
            width: 100%;
            padding: 11px 14px;
            background: #0f1828;
            border: 1px solid #1e2a4a;
            border-radius: 6px;
            color: #e0e0e0;
            font-size: 15px;
            font-family: 'Segoe UI', sans-serif;
            transition: border-color 0.2s;
        }

        .campo input:focus {
            outline: none;
            border-color: #8e44ad;
            box-shadow: 0 0 0 3px rgba(142,68,173,0.15);
        }

        .msg-erro {
            background: rgba(224,36,94,0.1);
            border: 1px solid rgba(224,36,94,0.4);
            border-left: 4px solid #e0245e;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 20px;
            color: #ff6b8a;
            font-size: 14px;
        }

        .btn-cadastrar {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #6c3483, #8e44ad);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 6px;
        }

        .btn-cadastrar:hover {
            box-shadow: 0 4px 20px rgba(142,68,173,0.4);
            transform: translateY(-1px);
        }

        .rodape-card {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }

        .rodape-card a {
            color: #3498db;
            text-decoration: none;
        }

        .rodape-card a:hover {
            color: #7ec8e3;
        }

        .voltar {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #555;
            text-decoration: none;
        }

        .voltar:hover { color: #888; }
    </style>
</head>
<body>

<div class="juramento">

    <div class="topo">
        <h1>📜 Juramento da Guilda</h1>
        <p>Crie sua conta para forjar e comandar seus próprios heróis</p>
    </div>

    <div class="card">

        <?php if (!empty($erro)): ?>
        <div class="msg-erro"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="campo">
                <label>Nome</label>
                <input type="text" name="nome" placeholder="Seu nome completo" required autofocus
                       value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>">
            </div>

            <div class="campo">
                <label>Nick</label>
                <input type="text" name="nick" placeholder="Como quer ser chamado na Guilda" required
                       value="<?php echo isset($_POST['nick']) ? htmlspecialchars($_POST['nick']) : ''; ?>">
            </div>

            <div class="campo">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="seu@email.com" required
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="campo">
                <label>Senha</label>
                <input type="password" name="senha" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-cadastrar">Fazer Juramento</button>

        </form>

        <div class="rodape-card">
            Já tem conta? <a href="login.php">Entre na Guilda</a>
        </div>

    </div>

    <a href="index.php" class="voltar">← Voltar ao Saguão</a>

</div>

</body>
</html>
