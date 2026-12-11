<?php
// ==========================================
// LOGIN.PHP - O PORTÃO DA GUILDA
// ==========================================

// TODO 1: Importe config.php, functions.php e conexao.php
require_once 'config.php';
require_once 'functions.php';
require_once 'conexao.php';

// TODO 2: Inicie a sessão com session_start()

session_start();

// TODO 3: Se já existir $_SESSION['usuario_id'], o usuário já está
// logado — redirecione para index.php e use exit()

if (isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
    }

// TODO 4: Inicialize $erro = ''
$erro = '';

// TODO 5: Verifique se o formulário foi enviado (método POST)
// Capture $_POST['email'] e $_POST['senha']
// Chame verificarLogin($conexao, $email, $senha) e guarde em $usuario
//
// Se $usuario for diferente de false:
//   - Grave $_SESSION['usuario_id']   = $usuario['id']
//   - Grave $_SESSION['usuario_nick'] = $usuario['nick']
//   - Redirecione para index.php e use exit()
// Se $usuario for false:
//   - Defina $erro = 'E-mail ou senha inválidos.'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $usuario = verificarLogin($conexao, $email, $senha);

    if ($usuario !== false) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nick'] = $usuario['nick'];
        header('Location: index.php');
        exit();
    } else { 
        $erro = 'E-mail ou senha inválidos.';
    }

    }


?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔐 Entrar — Jumper RPG</title>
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

        .portao {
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

        .btn-entrar {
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

        .btn-entrar:hover {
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

<div class="portao">

    <div class="topo">
        <h1>🔐 Portão da Guilda</h1>
        <p>Identifique-se para acessar suas ações</p>
    </div>

    <div class="card">

        <!-- TODO 6: Exiba $erro se não estiver vazio -->


        <form method="POST" action="">

            <div class="campo">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="seu@email.com" required autofocus>
            </div>

            <div class="campo">
                <label>Senha</label>
                <input type="password" name="senha" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-entrar">Entrar na Guilda</button>

        </form>

        <div class="rodape-card">
            Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a>
        </div>

    </div>

    <a href="index.php" class="voltar">← Voltar ao Saguão</a>

</div>

</body>
</html>
