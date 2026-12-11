<?php
// ==========================================
// EDITAR.PHP - O ARSENAL DA GUILDA
// ==========================================

// TODO 1: Importe config.php, functions.php e conexao.php
require_once 'config.php';
require_once 'functions.php';
require_once 'conexao.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = (int) $_GET['id'];
$heroi = buscarHeroi($conexao, $id);

if ($heroi === null) {
    header('Location: index.php');
    exit();
}

// TODO AULA 31: Inicie a sessão com session_start() (ela ainda não foi
// aberta neste arquivo) e verifique se quem está logado é o dono deste
// herói, usando ehDono($heroi). Se NÃO for dono, redirecione para
// index.php e use exit() — antes de qualquer alteração no banco.

session_start();

if (!ehdono($heroi)) {
    header('location: index.php');
    exit();
};

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = atualizarHeroi(
        $conexao,
        $id,
        $_POST['nome'] ?? '',
        $_POST['classe'] ?? '',
        $_POST['raca'] ?? '',
        $_POST['nivel'] ?? 1,
        $_POST['bio'] ?? ''
    );

    if ($resultado) {
        $avatar_ok = true;
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $avatar_ok = atualizarAvatar($conexao, $_FILES['avatar'], $id);
        }
        $heroi = buscarHeroi($conexao, $id); // Recarrega os dados do herói

        if ($avatar_ok) {
            $sucesso = 'Herói atualizado com sucesso!';
        } else {
            $erro = 'os dados foram salvos, mas a imagem foi recusada';
        }
    } else {
        $erro = 'Falha ao atualizar. Verifique os dados.';
    }
}

// TODO 2: Se $_GET['id'] não existir, redirecione para index.php e use exit()



// TODO 3: Capture $_GET['id'] forçando para inteiro com (int)
// $id = ...



// TODO 4: Chame buscarHeroi() passando $conexao e $id
// $heroi = ...



// TODO 5: Se $heroi for null, redirecione para index.php e use exit()



// TODO 6: Inicialize $erro = '' e $sucesso = ''



// TODO 7: Verifique se o formulário foi enviado (método POST)
// Se sim, chame atualizarHeroi() passando $conexao e os campos via $_POST
// Guarde o retorno em $resultado

// Se $resultado for true:
//   - Verifique se veio um arquivo de avatar ($_FILES['avatar'])
//   - Se veio, chame atualizarAvatar() passando $_FILES['avatar'] e $id
//   - Recarregue os dados do herói com buscarHeroi() e guarde em $heroi
//   - Defina $sucesso = 'Herói atualizado com sucesso!'
// Se $resultado for false:
//   - Defina $erro = 'Falha ao atualizar. Verifique os dados.'


?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✏️ Editar Herói — Jumper RPG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #0f0f1a;
            color: #e0e0e0;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .arsenal {
            max-width: 580px;
            margin: 0 auto;
        }

        /* ── TOPO ── */
        .topo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topo h1 {
            font-size: 22px;
            color: #f0c060;
        }

        .btn-voltar {
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .btn-voltar:hover { color: #7ec8e3; }

        /* ── CARD ── */
        .card {
            background: #16213e;
            border: 1px solid #1e2a4a;
            border-top: 3px solid #3498db;
            border-radius: 12px;
            padding: 32px;
        }

        /* ── AVATAR ── */
        .avatar-section {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
            padding-bottom: 24px;
            border-bottom: 1px solid #1e2a4a;
        }

        .avatar-preview {
            width: 90px;
            height: 90px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid #2a3a5a;
            flex-shrink: 0;
        }

        .avatar-info label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #3498db;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .avatar-info input[type="file"] {
            font-size: 13px;
            color: #888;
            cursor: pointer;
        }

        .avatar-info small {
            display: block;
            margin-top: 6px;
            font-size: 11px;
            color: #444;
        }

        /* ── CAMPOS ── */
        .campo {
            margin-bottom: 18px;
        }

        .campo label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #3498db;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .campo input,
        .campo select,
        .campo textarea {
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

        .campo input:focus,
        .campo select:focus,
        .campo textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52,152,219,0.1);
        }

        .campo select option { background: #0f1828; }
        .campo textarea { resize: vertical; min-height: 100px; }

        .campos-linha {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* ── MENSAGENS ── */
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

        .msg-sucesso {
            background: rgba(39,174,96,0.1);
            border: 1px solid rgba(39,174,96,0.4);
            border-left: 4px solid #27ae60;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 20px;
            color: #2ecc71;
            font-size: 14px;
        }

        /* ── BOTÕES ── */
        .acoes {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid #1e2a4a;
        }

        .btn-salvar {
            flex: 1;
            padding: 12px;
            background: linear-gradient(135deg, #1a6eb5, #3498db);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-salvar:hover {
            box-shadow: 0 4px 20px rgba(52,152,219,0.4);
            transform: translateY(-1px);
        }

        .btn-cancelar {
            padding: 12px 24px;
            background: transparent;
            color: #666;
            border: 1px solid #2a2a4a;
            border-radius: 6px;
            font-size: 15px;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }

        .btn-cancelar:hover { color: #e0e0e0; border-color: #444; }
    </style>
</head>
<body>

<div class="arsenal">

    <div class="topo">
        <!-- O link de voltar deve ir para heroi.php?id= + o id do herói -->
        <h1>✏️ Editar Herói</h1>
        <a href="heroi.php?id=<?php echo $heroi['id']; ?>" class="btn-voltar">← Voltar ao Perfil</a>
    </div>

    <div class="card">

        <!-- TODO 8: Exiba $erro se não estiver vazio -->
<?php if (!empty($erro)): ?>
    <div class="msg-erro"><?php echo $erro; ?></div>
<?php endif; ?>
        <!-- TODO 9: Exiba $sucesso se não estiver vazio -->
<?php if (!empty($sucesso)): ?>
    <div class="msg-sucesso"><?php echo $sucesso; ?></div>
<?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">

            <!-- AVATAR -->
            <div class="avatar-section">
                <!-- TODO 10: src recebe $heroi['avatar'] -->
                <img src="<?php echo htmlspecialchars($heroi['avatar']) ?>" alt="Avatar" class="avatar-preview"
                    onerror="this.src='https://via.placeholder.com/90x90/0a0a1a/3498db?text=?'">
                <div class="avatar-info">
                    <label>Foto do Herói</label>
                    <input type="file" name="avatar" accept="image/*">
                    <small>Deixe em branco para manter a foto atual</small>
                </div>
            </div>

            <!-- NOME -->
            <div class="campo">
                <label>Nome do Herói *</label>
                <!-- TODO 11: value recebe $heroi['nome'] -->
                <input type="text" name="nome" value="<?php echo htmlspecialchars($heroi['nome']); ?>" required>
            </div>

            <div class="campos-linha">

                <!-- CLASSE -->
                <div class="campo">
                    <label>Classe *</label>
                    <!-- TODO 12: value recebe $heroi['classe'] -->
                    <input type="text" name="classe" value="<?php echo htmlspecialchars($heroi['classe']); ?>" required>
                </div>

                <!-- RAÇA -->
                <div class="campo">
                    <label>Raça *</label>
                    <!-- TODO 13: cada option deve ter selected quando $heroi['raca'] === o valor da option -->
                    <select name="raca" required>
                        <option value="Humano" <?php echo $heroi['raca'] === 'Humano' ? 'selected' : ''; ?>>Humano</option>
                        <option value="Elfo" <?php echo $heroi['raca'] === 'Elfo' ? 'selected' : ''; ?>>Elfo</option>
                        <option value="Anão" <?php echo $heroi['raca'] === 'Anão' ? 'selected' : ''; ?>>Anão</option>
                        <option value="Orc" <?php echo $heroi['raca'] === 'Orc' ? 'selected' : ''; ?>>Orc</option>
                    </select>
                </div>

            </div>

            <!-- NÍVEL -->
            <div class="campo">
                <label>Nível</label>
                <!-- TODO 14: value recebe $heroi['nivel'] -->
                <input type="number" name="nivel" value="<?php echo htmlspecialchars($heroi['nivel']); ?>" min="1" max="100">
            </div>

            <!-- BIO -->
            <div class="campo">
                <label>Biografia</label>
                <!-- TODO 15: O conteúdo do textarea recebe $heroi['bio'] -->
                <textarea name="bio"><?php echo htmlspecialchars($heroi['bio']); ?></textarea>
            </div>

            <div class="acoes">
                <button type="submit" class="btn-salvar">💾 Salvar Alterações</button>
                <!-- TODO 16: O href do cancelar deve ir para heroi.php?id= + o id do herói -->
                <a href="heroi.php?id=" class="btn-cancelar">Cancelar</a>
            </div>

        </form>

    </div>

</div>

</body>
</html>
