<?php
// ==========================================
// CADASTRAR.PHP - A FORJA DA GUILDA
// ==========================================
// REGRA: Este arquivo só tem HTML e chamadas de funções.
// Toda lógica e SQL vivem no functions.php.

require_once 'config.php';
require_once 'functions.php';
require_once 'conexao.php';

/** @var mysqli $conexao */

// TODO AULA 31.1: Inicie a sessão com session_start() e verifique se
// $_SESSION['usuario_id'] existe. Se NÃO existir, redirecione para
// login.php e use exit() — só quem está logado pode forjar um herói.



session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('location: login.php');
    exit();
}

// ── CONTROLADOR ─────────────────────────────────────────────────
// Verifica se o formulário foi enviado (método POST)
$erro = '';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$nome_digitado = $_POST['nome'] ?? '';

    // 🛡️ DESAFIO 3: O SEGURANÇA DA TAVERNA
    // Antes de cadastrar, pergunta ao functions.php se o nome já existe
    if (heroiJaExiste($conexao, $nome_digitado)) {

        // Se retornar TRUE, barra o cadastro e gera o erro!
        $erro = "Impostor! O herói '$nome_digitado' já está na Guilda. Escolha outro nome.";

    } else {

    // TODO AULA 31.2: cadastrarHeroi() agora exige um novo último parâmetro:
    // o id de quem está logado. Adicione $_SESSION['usuario_id'] na chamada abaixo.
    $resultado = cadastrarHeroi(
        $conexao,
        $_POST['nome']     ?? '',
        $_POST['classe']   ?? '',
        $_POST['raca']     ?? '',
        $_POST['nivel']    ?? 1,
        $_POST['bio']      ?? '',
        $_POST['hp_maximo'] ?? 0,
        $_SESSION['usuario_id']
    );



    if ($resultado) {
        // Herói forjado com sucesso! Manda o jogador pro Saguão.
        // IMPORTANTE: header() deve vir antes de qualquer echo/HTML.
        header('Location: index.php');
        exit(); // Encerra o script. Nada mais executa após o redirect.
    } else {
        $erro = "A forja falhou! Verifique os dados e tente novamente.";
    }
}
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚒️ A Forja — Jumper RPG</title>
    <style>
        body        { font-family: 'Segoe UI', sans-serif; background: #1a1a1a; color: #fff; padding: 30px; }
        .forja      { max-width: 500px; margin: 0 auto; background: #2d2d2d; padding: 30px; border-radius: 10px; border: 2px solid #e0245e; }
        h1          { color: #ffb347; margin-bottom: 4px; }
        p.subtitulo { color: #888; margin-bottom: 24px; font-style: italic; }
        label       { display: block; margin-top: 16px; color: #aaa; font-size: 14px; }
        input, select, textarea {
            width: 100%; padding: 10px; margin-top: 6px;
            background: #1a1a1a; border: 1px solid #444; border-radius: 6px;
            color: #fff; font-size: 15px; box-sizing: border-box;
        }
        input:focus, select:focus, textarea:focus { border-color: #e0245e; outline: none; }
        button      { width: 100%; margin-top: 24px; padding: 12px; border: none; border-radius: 6px; background: #e0245e; color: #fff; font-size: 16px; font-weight: bold; cursor: pointer; }
        button:hover { background: #c0194e; }
        .erro       { background: rgba(224,36,94,0.15); border: 1px solid #e0245e; border-radius: 6px; padding: 12px; margin-bottom: 16px; color: #ff6b8a; }
        .voltar     { display: block; text-align: center; margin-top: 16px; color: #888; text-decoration: none; }
        .voltar:hover { color: #fff; }
    </style>
</head>
<body>

<div class="forja">
    <h1>⚒️ A Forja da Guilda</h1>
    <p class="subtitulo">Molde o próximo lendário herói do reino.</p>

    <?php if (!empty($erro)): ?>
        <div class="erro">⚠️ <?php echo $erro; ?></div>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Nome do Herói *</label>
        <input type="text" name="nome" placeholder="Ex: Kael, o Destruidor" required
               value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>">

        <label>Classe *</label>
        <input type="text" name="classe" placeholder="Ex: Guerreiro, Mago, Arqueiro" required
               value="<?php echo isset($_POST['classe']) ? htmlspecialchars($_POST['classe']) : ''; ?>">

        <label>Raça *</label>
        <select name="raca" required>
            <option value="">-- Escolha a Raça --</option>
            <option value="Humano"  <?php echo (isset($_POST['raca']) && $_POST['raca'] === 'Humano')  ? 'selected' : ''; ?>>Humano</option>
            <option value="Elfo"    <?php echo (isset($_POST['raca']) && $_POST['raca'] === 'Elfo')    ? 'selected' : ''; ?>>Elfo</option>
            <option value="Anão"    <?php echo (isset($_POST['raca']) && $_POST['raca'] === 'Anão')    ? 'selected' : ''; ?>>Anão</option>
            <option value="Orc"     <?php echo (isset($_POST['raca']) && $_POST['raca'] === 'Orc')     ? 'selected' : ''; ?>>Orc</option>
        </select>

        <label>Nível Inicial</label>
        <input type="number" name="nivel" value="<?php echo isset($_POST['nivel']) ? (int)$_POST['nivel'] : 1; ?>" min="1" max="100">

        <label>Biografia</label>
        <textarea name="bio" rows="3" placeholder="Conte a história de origem do herói..."><?php echo isset($_POST['bio']) ? htmlspecialchars($_POST['bio']) : ''; ?></textarea>

        <label>HP Máximo *</label>
        <input type="number" name="hp_maximo" placeholder="Ex: 100" min="1" required
               value="<?php echo isset($_POST['hp_maximo']) ? (int)$_POST['hp_maximo'] : ''; ?>">

        <button type="submit">⚔️ Forjar Herói</button>
    </form>

    <a href="index.php" class="voltar">← Voltar ao Saguão da Guilda</a>
</div>

</body>
</html>
