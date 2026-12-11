<?php
// ==========================================
// BATALHA.PHP - O CAMPO DE TREINAMENTO
// ==========================================

// TODO 1: Importe config.php, functions.php e conexao.php

require_once 'config.php';
require_once 'functions.php';
require_once 'conexao.php';
require_once 'classe_heroi.php';

// ── TODO AULA 36.8) Importe a classe:  require_once 'classe_heroi.php';
//    (o arquivo classe_heroi.php que você criou na raiz do projeto)


// TODO 2: Se $_GET['id'] não existir, redirecione para index.php e use exit()
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

// TODO 3: Capture $_GET['id'] forçando para inteiro com (int)

$id = (int) $_GET['id'];
$heroi = buscarHeroi($conexao, $id);

// TODO 4: Chame buscarHeroi() e guarde em $heroi
// Se $heroi for null, redirecione para index.php e use exit()

if ($heroi === null) {
    header('Location: index.php');
    exit();
}

// TODO AULA 31: Inicie a sessão com session_start() (ela ainda não foi
// aberta neste arquivo) e verifique se quem está logado é o dono deste
// herói, usando ehDono($heroi). Se NÃO for dono, redirecione para
// index.php e use exit() — antes de aplicar dano, cura ou XP.

session_start();

if (!ehDono($heroi)) {
    header('Location: index.php');
    exit();
};

// TODO 5: Inicialize $mensagem = ''

$mensagem = '';

// TODO 6: Verifique se o formulário foi enviado (método POST)
// Capture $_POST['acao'] e use switch/case para decidir:
//
// case 'dano':  chame tomarDano()  com $conexao, $id e $_POST['valor']
// case 'cura':  chame curarHeroi() com $conexao, $id e $_POST['valor']
// case 'xp':    chame ganharXP()   com $conexao, $id e $_POST['valor']
//
// Após cada ação bem-sucedida:
//   - Recarregue $heroi com buscarHeroi()
//   - Defina $mensagem com o resultado (ex: 'Dano aplicado!')

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $acao = $_POST['acao'] ?? '';
    $valor = (int) ($_POST['valor'] ?? 0);

    switch ($acao) {

        case 'dano':
            if (tomarDano($conexao, $id, $valor)) {
                $heroi = buscarHeroi($conexao, $id);
                $mensagem = "Dano de {$valor} tomado eu nao deixava";
            } else {
                $mensagem = 'Erro ao aplicar dano.';
            }
            break;

        case 'cura':
            if (curarHeroi($conexao, $id, $valor)) {
                $heroi = buscarHeroi($conexao, $id);
                $mensagem = "vc curou {$valor} tudo isso seloko ta potente ";
            } else {
                $mensagem = 'Erro ao aplicar cura.';
            }
            break;

        // ── TODO AULA 36.10) Novo case 'ataque' (antes do case 'xp'):
        //   case 'ataque':
        //       1) crie o objeto:        $h_atacante = new Heroi($heroi);
        //       2) peça o dano:          $dano_causado = $h_atacante->atacar();
        //       3) monte a mensagem:     "NOME atacou o boneco de treino e causou X de dano!"
        //       4) break;
        //   Conferência: new + Heroi + ( ) com 1 argumento; seta + atacar + ( ); cada linha com ;

        case 'ataque' : 
            $h_atacante = new Heroi($heroi);
            $dano_causado = $h_atacante->atacar();
            $mensagem = htmlspecialchars($heroi['nome'])
                . "atacou o seu personagem de treinamentos duvidosos e tomou {$dano_causado} de dano";
                break;

        case 'xp':
            if (ganharXP($conexao, $id, $valor)) {
                $heroi = buscarHeroi($conexao, $id);
                $mensagem = "+{$valor} XP ganho! vc pode fazer muitas coisas tipo ganhar xp novamente e é isso Nível atual: {$heroi['nivel']}";
            }
            break;

    }

}

// ── TODO AULA 36.9) Troque o bloco abaixo (a conta da porcentagem e o if da cor, até o fim do if/else) por UMA linha:
//        $h = new Heroi($heroi);
//    Depois, no HTML lá embaixo, use  $h->porcentagemHp()  e  $h->corHp()  no lugar de $porcentagem_hp e $cor_hp.
//    (Apague as duas variáveis antigas só depois de trocar TODOS os usos.)

// TODO 7: Calcule $porcentagem_hp e $cor_hp (igual ao heroi.php)

$h = new Heroi($heroi);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚔️ Campo de Treinamento — Jumper RPG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #0f0f1a;
            color: #e0e0e0;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .campo {
            max-width: 680px;
            margin: 0 auto;
        }

        /* ── TOPO ── */
        .topo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topo h1 { font-size: 22px; color: #f0c060; }

        .btn-voltar {
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-voltar:hover { color: #7ec8e3; }

        /* ── STATUS DO HERÓI ── */
        .status-card {
            background: #16213e;
            border: 1px solid #1e2a4a;
            border-top: 3px solid #e0245e;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .status-avatar {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #2a3a5a;
            flex-shrink: 0;
        }

        .status-info { flex: 1; }

        .status-nome {
            font-size: 20px;
            font-weight: bold;
            color: #f0c060;
            margin-bottom: 4px;
        }

        .status-badges {
            font-size: 13px;
            color: #6a8aaa;
            margin-bottom: 12px;
        }

        .hp-label {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #555;
            margin-bottom: 5px;
        }

        .hp-barra-fundo {
            background: #0a0a1a;
            border-radius: 10px;
            height: 10px;
            overflow: hidden;
        }

        .hp-barra-vida {
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        .status-morto {
            display: inline-block;
            margin-top: 8px;
            font-size: 12px;
            font-weight: bold;
            color: #e74c3c;
            letter-spacing: 1px;
        }

        /* ── MENSAGEM ── */
        .mensagem {
            background: rgba(39,174,96,0.1);
            border: 1px solid rgba(39,174,96,0.4);
            border-left: 4px solid #27ae60;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 20px;
            color: #2ecc71;
            font-size: 14px;
        }

        /* ── AÇÕES ── */
        .acoes-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .acao-card {
            background: #16213e;
            border: 1px solid #1e2a4a;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
        }

        .acao-card h3 {
            font-size: 15px;
            margin-bottom: 6px;
        }

        .acao-card p {
            font-size: 12px;
            color: #555;
            margin-bottom: 16px;
        }

        .acao-card input[type="number"] {
            width: 100%;
            padding: 8px;
            background: #0f1828;
            border: 1px solid #1e2a4a;
            border-radius: 6px;
            color: #e0e0e0;
            font-size: 16px;
            text-align: center;
            margin-bottom: 12px;
        }

        .acao-card input[type="number"]:focus {
            outline: none;
            border-color: currentColor;
        }

        .btn-acao {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-acao:hover { transform: translateY(-1px); }

        /* Cores por ação */
        .acao-dano  { border-color: rgba(231,76,60,0.4); }
        .acao-dano  h3 { color: #e74c3c; }
        .acao-dano  input { border-color: rgba(231,76,60,0.3); }
        .btn-dano   { background: linear-gradient(135deg, #922b21, #e74c3c); color: #fff; }

        .acao-cura  { border-color: rgba(39,174,96,0.4); }
        .acao-cura  h3 { color: #2ecc71; }
        .acao-cura  input { border-color: rgba(39,174,96,0.3); }
        .btn-cura   { background: linear-gradient(135deg, #1e6e3a, #27ae60); color: #fff; }

        .acao-xp    { border-color: rgba(240,192,96,0.4); }
        .acao-xp    h3 { color: #f0c060; }
        .acao-xp    input { border-color: rgba(240,192,96,0.3); }
        .btn-xp     { background: linear-gradient(135deg, #9a7d0a, #f0c060); color: #1a1a2e; }

        .acao-ataque { border-color: rgba(155,89,182,0.4); }
        .acao-ataque h3 { color: #b07cd8; }
        .acao-ataque input { border-color: rgba(155,89,182,0.3); }
        .btn-ataque { background: linear-gradient(135deg, #d8d2dc, #ec0d7c); color: #03021a; }
    </style>
</head>
<body>

<div class="campo">

    <div class="topo">
        <h1>⚔️ Campo de Treinamento</h1>
        <!-- O link de voltar deve ir para heroi.php?id= + o id do herói -->
        <a href="heroi.php?id=<?php echo $heroi['id']; ?>" class="btn-voltar">← Voltar ao Perfil</a>
    </div>

    <!-- STATUS DO HERÓI -->
    <div class="status-card">
        <!-- TODO 8: src recebe $heroi['avatar'] -->
        <img src="<?php echo htmlspecialchars($heroi['avatar']); ?>" alt="Avatar" class="status-avatar"
            onerror="this.src='https://via.placeholder.com/80x80/0a0a1a/e0245e?text=?'">

        <div class="status-info">
            <!-- TODO 9: Exiba $heroi['nome'] -->
            <div class="status-nome"><?php echo htmlspecialchars($heroi['nome']); ?></div>
            <!-- TODO 10: Exiba classe, raça e nível -->
            <div class="status-badges">
                ⚔️ Classe: <?php echo htmlspecialchars($heroi['classe']); ?><br>
                🧙‍♂️ Raça: <?php echo htmlspecialchars($heroi['raca']); ?><br>
                💪 Nível: <?php echo htmlspecialchars($heroi['nivel']); ?>
            </div>

            <div class="hp-label">
                <span>HP</span>
                <!-- TODO 11: Exiba hp_atual / hp_maximo com a $cor_hp -->
                <span style="color: <?php echo $h->corHp();  ?>;">
                    <?php echo $heroi['hp_atual']; ?> / <?php echo $heroi['hp_maximo']; ?>
                </span>
            </div>
            <div class="hp-barra-fundo">
                <!-- TODO 12: width recebe $porcentagem_hp e background recebe $cor_hp -->
                <div class="hp-barra-vida" style="
                width: <?php echo $h->porcentagemHp(); ?>%;
                background: <?php echo $h->corHp(); ?>;"></div>
            </div>

            <!-- TODO 13: Se hp_atual for 0, exiba a span abaixo -->
            <!-- TODO AULA 36.9b: troque a condição por  !$h->estaVivo()  (lê-se: se NÃO está vivo) -->
            <?php if (!$h->estaVivo()): ?>
            <span class="status-morto">💀 HERÓI CAÍDO / foi de base</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- MENSAGEM DE FEEDBACK -->
    <!-- TODO 14: Se $mensagem não estiver vazia, exiba a div abaixo -->
    <?php if (!empty($mensagem)): ?>
    <div class="mensagem"> <?php echo $mensagem; ?> </div>
        <?php endif; ?>

    <!-- AÇÕES DE BATALHA -->
    <div class="acoes-grid">

        <!-- TOMAR DANO -->
        <div class="acao-card acao-dano">
            <h3>💀 Tomar Dano</h3>
            <p>Reduz o HP do herói</p>
            <form method="POST" action="">
                <!-- Campo oculto que identifica a ação -->
                <input type="hidden" name="acao" value="dano">
                <input type="number" name="valor" value="10" min="1">
                <button type="submit" class="btn-acao btn-dano">Aplicar Dano</button>
            </form>
        </div>

        <!-- CURAR -->
        <div class="acao-card acao-cura">
            <h3>💚 Curar</h3>
            <p>Restaura o HP do herói</p>
            <form method="POST" action="">
                <input type="hidden" name="acao" value="cura">
                <input type="number" name="valor" value="10" min="1">
                <button type="submit" class="btn-acao btn-cura">Curar</button>
            </form>
        </div>

        <!-- GANHAR XP -->
        <div class="acao-card acao-xp">
            <h3>⭐ Ganhar XP</h3>
            <p>+1 nível a cada 100 XP</p>
            <form method="POST" action="">
                <input type="hidden" name="acao" value="xp">
                <input type="number" name="valor" value="100" min="1">
                <button type="submit" class="btn-acao btn-xp">Ganhar XP</button>
            </form>
        </div>

        <!-- TODO AULA 36.10b) Crie um 4º card, igual aos outros, com
             class="acao-card acao-ataque", título 🗡️ Atacar, um form POST com
             <input type="hidden" name="acao" value="ataque"> e um botão class="btn-acao btn-ataque".
             (O CSS desse card já está pronto no topo.) -->

             <div class="acao-card acao-ataque">
                <h3> ataca </h3>
                <p> o heroi foi mais forte e atacou o bonequinho de treino</p>
                <form method='POST' action="">
                    <input type="hidden" name="acao" value="ataque">
                    <button type="submit" class="btn-acao btn-ataque">porretee ou mortee escrito: por pedro alvares cabral</button>
                </form>
             </div>

    </div>

</div>

</body>
</html>
