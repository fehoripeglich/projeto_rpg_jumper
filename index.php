<?php
// ==========================================
// INDEX.PHP - O SAGUÃO DA GUILDA
// Aula 26 — Busca, Filtro, Ordenação e Estatísticas
// Aula 30 — + Login e Autenticação
// ==========================================
// REGRA: Este arquivo só tem HTML e chamadas de funções.
// Toda lógica e SQL vivem no functions.php.

require_once 'config.php';
require_once 'functions.php';
require_once 'conexao.php';

/** @var mysqli $conexao */

// TODO 1: Inicie a sessão com session_start()

session_start();

$busca = $_GET['busca']  ?? '';
$raca_filtro = $_GET['raca']  ?? '';
$ordenar_por = $_GET['ordenar']  ?? 'nome';
$direcao = $_GET['direcao']  ?? 'ASC';

$pagina = max(1, (int) ($_GET['pagina'] ?? 1));

$por_pagina = $_GET['por_pagina']  ?? '6';

$total_herois = contarHeroisFiltrados($conexao, $busca, $raca_filtro);

$total_paginas = ceil($total_herois / $por_pagina);

// (agora cada herói já vem com dono_nick, via LEFT JOIN em functions.php)
$herois = buscarHeroisFiltrados($conexao, $busca, $raca_filtro, $ordenar_por, $direcao, $pagina, $por_pagina);



$stats = estatisticasGuilda ($conexao);

// TODO 2: Verifique se existe uma sessão de login ativa
// $logado = isset($_SESSION['usuario_id'])
// $logado =
$logado = isset($_SESSION['usuario_id']);

// TODO 3: Se estiver logado, recupere o nick salvo na sessão
// $nick_logado = $_SESSION['usuario_nick'] ?? ''
// $nick_logado =

$nick_logado = $_SESSION['usuario_nick'] ?? '';





?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏛️ Saguão da Guilda — Jumper RPG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #0f0f1a;
            color: #e0e0e0;
            min-height: 100vh;
            padding: 30px 20px;
        }

        /* ── TOPO ── */
        .topo {
            max-width: 1100px;
            margin: 0 auto 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topo-titulo h1 {
            font-size: 26px;
            color: #FF69B4;
        }

        .topo-titulo p {
            font-size: 14px;
            color: #FF69B4;
            margin-top: 4px;
        }

        .btn-forjar {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(135deg, #c0192e, #e0245e);
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 15px;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-forjar:hover {
            box-shadow: 0 4px 20px rgba(224,36,94,0.4);
            transform: translateY(-1px);
        }

        /* ── NOVO — AULA 30: ações do topo ── */
        .topo-acoes {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .usuario-logado {
            font-size: 14px;
            color: #9b6dbb;
            margin-right: 4px;
        }

        .usuario-logado strong { color: #d1a8e8; }

        .btn-sair {
            padding: 10px 18px;
            background: transparent;
            color: #888;
            border: 1px solid #2a2a4a;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .btn-sair:hover { color: #e0e0e0; border-color: #444; }

        .btn-entrar-topo {
            padding: 12px 24px;
            background: linear-gradient(135deg, #6c3483, #8e44ad);
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 15px;
            transition: all 0.2s;
        }

        .btn-entrar-topo:hover {
            box-shadow: 0 4px 20px rgba(142,68,173,0.4);
            transform: translateY(-1px);
        }

        .btn-cadastrar-topo {
            padding: 12px 24px;
            background: transparent;
            color: #a55fc4;
            border: 1px solid #4a3468;
            text-decoration: none;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.2s;
        }

        .btn-cadastrar-topo:hover { color: #d1a8e8; border-color: #8e44ad; }

        /* ── PAINEL DE ESTATÍSTICAS ── */
        .painel {
            max-width: 1100px;
            margin: 0 auto 24px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }

        .stat-card {
            background: #16213e;
            border: 1px solid #2a2040;
            border-top: 3px solid #8e44ad;
            border-radius: 10px;
            padding: 16px;
            text-align: center;
        }

        .stat-valor {
            font-size: 26px;
            font-weight: bold;
            color: #c39bd3;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6a8aaa;
        }

        /* ── BARRA DE BUSCA E FILTROS ── */
        .busca-form {
            max-width: 1100px;
            margin: 0 auto 32px;
            background: #FF1493;
            border: 1px solid #1e2a4a;
            border-radius: 10px;
            padding: 18px 20px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .campo-busca {
            flex: 1;
            min-width: 180px;
        }

        .campo-busca label,
        .campo-select label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #FF1493;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .busca-form input,
        .busca-form select {
            width: 100%;
            padding: 10px 12px;
            background: #FF1493;
            border: 1px solid #1e2a4a;
            border-radius: 6px;
            color: #e0e0e0;
            font-size: 14px;
        }

        .busca-form input:focus,
        .busca-form select:focus {
            outline: none;
            border-color: #8e44ad;
        }

        .campo-select {
            min-width: 140px;
        }

        .btn-buscar {
            padding: 10px 24px;
            background: linear-gradient(135deg, #5b2c6f, #8e44ad);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
        }

        .btn-buscar:hover {
            box-shadow: 0 4px 20px rgba(142,68,173,0.4);
        }

        .btn-limpar {
            padding: 10px 18px;
            background: transparent;
            color: #888;
            border: 1px solid #2a2a4a;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            white-space: nowrap;
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }

        .btn-limpar:hover { color: #e0e0e0; border-color: #444; }

        /* ── GRID DE CARDS ── */
        .grid {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }

        /* ── CARD DO HERÓI ── */
        .card {
            background: #16213e;
            border: 1px solid #FF1493;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(52,152,219,0.2);
            border-color: #FF1493;
        }

        .card-avatar {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #0a0a1a;
            display: block;
        }

        .card-corpo {
            padding: 16px;
        }

        .card-nome {
            font-size: 17px;
            font-weight: bold;
            color: #FF1493;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-info {
            font-size: 13px;
            color:#FF1493;
            margin-bottom: 8px;
        }

        .card-info span {
            margin-right: 8px;

        }

        .ifo {
            color:#FF1493;
        }



        /* ── NOVO — AULA 30: dono do herói ── */
        .card-dono {
            font-size: 12px;
            color: #FF1493;
            margin-bottom: 12px;
        }

        /* ── BARRA DE HP ── */
        .hp-label {
            font-size: 11px;
            color: #FF69B4;
            margin-bottom: 4px;
            display: flex;
            justify-content: space-between;
        }

        .hp-barra-fundo {
            background: #FF1493;
            border-radius: 10px;
            height: 8px;
            overflow: hidden;
        }

        .hp-barra-vida {
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s;
        }

        .card-rodape {
            padding: 10px 16px;
            border-top: 1px solid #1e2a4a;
            font-size: 12px;
            color: #3498db;
            text-align: right;
        }

        /* ── ESTADO VAZIO ── */
        .vazio {
            max-width: 1100px;
            margin: 60px auto;
            text-align: center;
            color: #444;
        }

        .vazio h2 { font-size: 22px; margin-bottom: 10px; color: #555; }
        .vazio p  { font-size: 15px; margin-bottom: 24px; }

        @media (max-width: 700px) {
            .painel { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <div class="topo">
        <div class="topo-titulo">
            <h1>🏛️ Saguão da Guilda</h1>
            <p>Todos os heróis registrados nos pergaminhos da Guilda</p>
        </div>

        <!-- NOVO — AULA 30: "Ver ranking" continua público (é só visualização).
             "Forjar Novo Herói" é uma AÇÃO, então só aparece pra quem tá logado. -->
        <div class="topo-acoes">

            <a href="ranking.php" class="btn-forjar">Ver ranking</a>

            <?php if ($logado): ?>

                <span class="usuario-logado">Olá, <strong><?php echo htmlspecialchars($nick_logado); ?></strong></span>
                <a href="cadastrar.php" class="btn-forjar">⚒️ Forjar Novo Herói</a>
                <a href="logout.php" class="btn-sair" onclick="return confirm('Tem certeza que deseja sair?NÃO TEM VOLTA ')">Sair</a>

            <?php else: ?>

                <a href="login.php" class="btn-entrar-topo">Entrar</a>
                <a href="cadastro.php" class="btn-cadastrar-topo">Cadastrar</a>

            <?php endif; ?>

        </div>
    </div>



    <!-- PAINEL DE ESTATÍSTICAS -->
    <div class="painel">
        <div class="stat-card">
            <div class="stat-valor"><?php echo $stats['total']; ?></div>
            <div class="stat-label">Heróis na Guilda</div>
        </div>
        <div class="stat-card">
            <div class="stat-valor"><?php echo $stats['nivel_medio']; ?></div>
            <div class="stat-label">Nível Médio</div>
        </div>
        <div class="stat-card">
            <div class="stat-valor"><?php echo $stats['hp_recorde']; ?></div>
            <div class="stat-label">Recorde de HP</div>
        </div>
        <div class="stat-card">
            <div class="stat-valor"><?php echo $stats['raca_comum']; ?></div>
            <div class="stat-label">Raça Mais Comum</div>
        </div>
    </div>

    <!-- BARRA DE BUSCA E FILTROS -->
    <form method="GET" action="" class="busca-form">

        <div class="campo-busca">
            <label>Buscar por Nome</label>
            <input type="text" name="busca" placeholder="Ex: Kael..." value="<?php echo htmlspecialchars($busca); ?>">
        </div>

        <div class="campo-select">
            <label>Raça</label>
            <select name="raca">
                <option value="">Todas</option>
                <option value="Humano" <?php echo ($raca_filtro === 'Humano') ? 'selected' : '' ?> >Humano</option>
                <option value="Elfo" <?php echo ($raca_filtro === 'Elfo') ? 'selected' : '' ?> >Elfo</option>
                <option value="Anão" <?php echo ($raca_filtro === 'Anão') ? 'selected' : '' ?> >Anão</option>
                <option value="Orc" <?php echo ($raca_filtro === 'Orc') ? 'selected' : '' ?> >Orc</option>
            </select>
        </div>

        <div class="campo-select">
            <label>Ordenar por</label>
            <select name="ordenar">
                <option value="nome" <?php echo ($ordenar_por === 'nome') ? 'selected' : '' ?> >Nome</option>
                <option value="nivel" <?php echo ($ordenar_por === 'nivel') ? 'selected' : '' ?> >Nível</option>
                <option value="classe" <?php echo ($ordenar_por === 'classe') ? 'selected' : '' ?> >Classe</option>
            </select>
        </div>

        <div class="campo-select">
            <label>Direção</label>
            <select name="direcao">
                <option value="ASC" <?php echo ($direcao === 'ASC') ? 'selected' : '' ?> >Crescente</option>
                <option value="DESC" <?php echo ($direcao === 'DESC') ? 'selected' : '' ?> >Decrescente</option>
            </select>
        </div>

        <button type="submit" class="btn-buscar">🔍 Buscar</button>
        <a href="index.php" class="btn-limpar">Limpar</a>

    </form>

    <?php if (!empty($herois)): ?>

        <div class="grid">

        <?php foreach ($herois as $heroi): ?>

            <?php
            // Calcula a porcentagem de HP para a barrinha
            $porcentagem_hp = (int)(($heroi['hp_atual'] / $heroi['hp_maximo']) * 100);

            // Define a cor da barra conforme a porcentagem
            if ($porcentagem_hp >= 60) {
                $cor_hp = '#2ecc71'; // Verde — saudável
            } elseif ($porcentagem_hp >= 30) {
                $cor_hp = '#f39c12'; // Amarelo — atenção
            } else {
                $cor_hp = '#e74c3c'; // Vermelho — crítico
            }
            ?>

            <a href="heroi.php?id=<?php echo $heroi['id']; ?>" class="card">

                <img
                    src="<?php echo htmlspecialchars($heroi['avatar']); ?>"
                    alt="Avatar de <?php echo htmlspecialchars($heroi['nome']); ?>"
                    class="card-avatar"
                    onerror="this.src='https://via.placeholder.com/240x180/0a0a1a/3498db?text=Sem+Avatar'">

                <div class="card-corpo">

                    <div class="card-nome">
                        <?php echo htmlspecialchars($heroi['nome']); ?>
                    </div>

                    <div class="card-info">
                        <span>⚔️ <?php echo htmlspecialchars($heroi['classe']); ?></span>
                        <span>🌍 <?php echo htmlspecialchars($heroi['raca']); ?></span>
                        <span>⭐ <p>Nv. <?php echo $heroi['nivel']; ?>(<strong><?php echo classificarNivel($heroi['nivel']); ?></strong>) </p></span>
                            <p class="ifo"><?php echo formatarData($heroi['criado_em']); ?></p>
                            <p class="ifo"><?php echo dataPorExtenso($heroi['criado_em']); ?>. <?php echo tempoDeGuilda($heroi['criado_em']); ?> </p></span>
                    </div>
                   
                        <!-- NOVO — AULA 30: nick do dono (vem do LEFT JOIN em buscarHeroisFiltrados) -->
                    <div class="card-dono">
                        👤 Dono: <?php echo htmlspecialchars($heroi['dono_nick'] ?? 'Ninguém'); ?>
                    </div>

                    <div class="hp-label">
                        <span>HP</span>
                        <span><?php echo $heroi['hp_atual'] . ' / ' . $heroi['hp_maximo']; ?></span>
                    </div>
                    <div class="hp-barra-fundo">
                        <div class="hp-barra-vida" style="
                            width: <?php echo $porcentagem_hp; ?>%;
                            background: <?php echo $cor_hp; ?>;"
                        ></div>
                    </div>

                </div>

                <div class="card-rodape">
                    Ver Perfil →
                </div>

            </a>

        <?php endforeach; ?>

        </div><!-- /grid -->

        <div class="paginacao">

            <?php if ($pagina > 1): ?>
                <a href="?busca=<?php echo urlencode($busca); ?>&raca=<?php echo urlencode($raca_filtro); ?>&ordenar=<?php echo urlencode($ordenar_por); ?>&direcao=<?php echo urlencode($direcao); ?>&pagina=<?php echo $pagina - 1; ?>">Voltar</a>
            <?php endif; ?>

        <span>Página <?php echo $pagina; ?> de <?php echo $total_paginas; ?> </span>

        <?php if ($pagina < $total_paginas): ?>
                <a href="?busca=<?php echo urlencode($busca); ?>&raca=<?php echo urlencode($raca_filtro); ?>&ordenar=<?php echo urlencode($ordenar_por); ?>&direcao=<?php echo urlencode($direcao); ?>&pagina=<?php echo $pagina + 1; ?>">Avançar</a>
            <?php endif; ?>

        </div>

    <?php else: ?>

        <div class="vazio">
            <h2>⚔️ Nenhum herói encontrado...</h2>
            <p>Tente ajustar a busca ou os filtros.</p>
            <a href="index.php" class="btn-forjar">Ver Todos os Heróis</a>
        </div>

    <?php endif; ?>

</body>
</html>
