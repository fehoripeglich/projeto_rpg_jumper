<?php
// ==========================================
// RANKING.PHP - O RANKING DE PODER DA GUILDA
// ==========================================
// REGRA: Este arquivo só tem HTML e chamadas de funções.
// Toda lógica e SQL vivem no functions.php.

// TODO 1: Importe config.php, functions.php e conexao.php
require_once 'config.php';
require_once 'functions.php';
require_once 'conexao.php';


// TODO 2: Chame rankingPoderGuilda() passando $conexao
// Guarde o resultado em $ranking

$ranking = rankingPoderGuilda($conexao);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏆 Ranking de Poder — Jumper RPG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #0f0f1a;
            color: #e0e0e0;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .topo {
            max-width: 900px;
            margin: 0 auto 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topo-titulo h1 {
            font-size: 26px;
            color: #f0c060;
        }

        .topo-titulo p {
            font-size: 14px;
            color: #666;
            margin-top: 4px;
        }

        .btn-voltar {
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-voltar:hover { color: #7ec8e3; }

        .lista-ranking {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .ranking-card {
            display: flex;
            align-items: center;
            gap: 18px;
            background: #16213e;
            border: 1px solid #1e2a4a;
            border-radius: 10px;
            padding: 16px 20px;
            transition: transform 0.15s;
        }

        .ranking-card:hover { transform: translateX(4px); }

        /* Destaques do pódio */
        .ranking-card.pos-1 { border-color: #f0c060; border-width: 2px; box-shadow: 0 0 20px rgba(240,192,96,0.15); }
        .ranking-card.pos-2 { border-color: #c0c0c0; border-width: 2px; }
        .ranking-card.pos-3 { border-color: #cd7f32; border-width: 2px; }

        .ranking-posicao {
            font-family: 'Cinzel', serif;
            font-size: 22px;
            font-weight: 900;
            color: #555;
            width: 44px;
            text-align: center;
            flex-shrink: 0;
        }

        .pos-1 .ranking-posicao { color: #f0c060; }
        .pos-2 .ranking-posicao { color: #c0c0c0; }
        .pos-3 .ranking-posicao { color: #cd7f32; }

        .ranking-avatar {
            width: 56px;
            height: 56px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid #2a3a5a;
            flex-shrink: 0;
        }

        .ranking-info { flex: 1; min-width: 0; }

        .ranking-nome {
            font-size: 16px;
            font-weight: bold;
            color: #f0c060;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ranking-sub {
            font-size: 12px;
            color: #6a8aaa;
            margin-top: 2px;
        }

        .ranking-atributos {
            display: flex;
            gap: 16px;
            flex-shrink: 0;
        }

        .atributo {
            text-align: center;
            min-width: 54px;
        }

        .atributo-valor {
            font-size: 15px;
            font-weight: bold;
        }

        .atributo-valor.ataque { color: #e74c3c; }
        .atributo-valor.defesa { color: #3498db; }
        .atributo-valor.poder  { color: #f0c060; font-size: 18px; }

        .atributo-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #555;
            margin-top: 2px;
        }

        .ranking-itens-count {
            font-size: 11px;
            color: #6a8aaa;
            background: #0f1828;
            border-radius: 12px;
            padding: 3px 10px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .vazio {
            max-width: 900px;
            margin: 60px auto;
            text-align: center;
            color: #444;
        }

        @media (max-width: 700px) {
            .ranking-atributos { display: none; }
        }
    </style>
</head>
<body>

    <div class="topo">
        <div class="topo-titulo">
            <h1>🏆 Ranking de Poder da Guilda</h1>
            <p>Atributos base + bônus de todos os itens equipados</p>
        </div>
        <a href="index.php" class="btn-voltar">← Voltar ao Saguão</a>
    </div>

    <?php if (!empty($ranking)): ?>

        <div class="lista-ranking">

        <?php
        $posicao = 0;
        foreach ($ranking as $heroi):
            $posicao++;
            $classe_pos = $posicao <= 3 ? 'pos-' . $posicao : '';
            $medalha = ['🥇', '🥈', '🥉'];
        ?>

            <div class="ranking-card <?php echo $classe_pos; ?>">

                <div class="ranking-posicao">
                    <?php echo $posicao <= 3 ? $medalha[$posicao - 1] : '#' . $posicao; ?>
                </div>

                <img
                    src="<?php echo htmlspecialchars($heroi['avatar']); ?>"
                    alt="Avatar de <?php echo htmlspecialchars($heroi['nome']); ?>"
                    class="ranking-avatar"
                    onerror="this.src='https://via.placeholder.com/56x56/0a0a1a/3498db?text=?'">

                <div class="ranking-info">
                    <div class="ranking-nome"><?php echo htmlspecialchars($heroi['nome']); ?></div>
                    <div class="ranking-sub">
                        ⚔️ <?php echo htmlspecialchars($heroi['classe']); ?> &nbsp;·&nbsp;
                        🌍 <?php echo htmlspecialchars($heroi['raca']); ?>
                    </div>
                </div>

                <div class="ranking-atributos">
                    <div class="atributo">
                        <div class="atributo-valor ataque">⚔️ <?php echo $heroi['ataque_total']; ?></div>
                        <div class="atributo-label">Ataque</div>
                    </div>
                    <div class="atributo">
                        <div class="atributo-valor defesa">🛡️ <?php echo $heroi['defesa_total']; ?></div>
                        <div class="atributo-label">Defesa</div>
                    </div>
                    <div class="atributo">
                        <div class="atributo-valor poder"><?php echo $heroi['poder_total']; ?></div>
                        <div class="atributo-label">Poder Total</div>
                    </div>
                </div>

                <div class="ranking-itens-count">
                    🎒 <?php echo $heroi['total_itens']; ?> <?php echo $heroi['total_itens'] == 1 ? 'item' : 'itens'; ?>
                </div>

            </div>

        <?php endforeach; ?>

        </div><!-- /lista-ranking -->

    <?php else: ?>

        <div class="vazio">
            <h2>⚔️ Nenhum herói na Guilda ainda...</h2>
            <p>Cadastre o primeiro herói para começar o ranking.</p>
        </div>

    <?php endif; ?>

</body>
</html>
