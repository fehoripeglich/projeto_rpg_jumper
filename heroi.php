<?php
// ==========================================
// HEROI.PHP - OS APOSENTOS DA GUILDA
// Aula 28 — Inventário de Itens · Aula 37 — A Linha do Tempo (data de ingresso)
// ==========================================

require_once 'config.php';
require_once 'functions.php';
require_once 'conexao.php';
require_once 'classe_heroi.php';   // AULA 36.11 — a classe Heroi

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
// aberta neste arquivo) e guarde em $eh_dono o resultado de ehDono($heroi).
// $eh_dono vai ser usado mais abaixo, no HTML, para decidir se os links
// de Editar/Batalhar/Excluir aparecem ou não — só o dono deve vê-los.

session_start();

$eh_dono = ehDono($heroi);



// NOVO 1: Verifique se o formulário de item foi enviado (POST) e se
// $_POST['nome_item'] existe. Se sim, chame cadastrarItem() passando
// $conexao, $id e os campos do formulário via $_POST
// (nome_item, tipo_item, bonus_ataque, bonus_defesa, quantidade)

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome_item'])) {
    cadastrarItem(
        $conexao,
        $id,
        $_POST['nome_item'] ?? '',
       $_POST['tipo_item'] ?? '',
       $_POST['bonus_ataque'] ?? '0',
       $_POST['bonus_defesa'] ?? '0',
       $_POST['quantidade'] ?? '1'
    );
}


// NOVO 2: Chame listarItensDoHeroi() passando $conexao e $id
// Guarde o resultado em $itens_heroi
// (fazer isso DEPOIS do NOVO 1, para a lista já vir atualizada
// se um item acabou de ser cadastrado)

$itens_heroi = listarItensDoHeroi($conexao, $id);



// AULA 36.11 — o objeto faz a conta da porcentagem e escolhe a cor
$h = new Heroi($heroi);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herói — Jumper RPG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #0f0f1a;
            color: #e0e0e0;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .aposento {
            max-width: 820px;
            margin: 0 auto;
        }

        .btn-voltar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 24px;
            transition: color 0.2s;
        }

        .btn-voltar:hover { color: #7ec8e3; }

        .perfil-card {
            background: #16213e;
            border: 1px solid #1e2a4a;
            border-top: 3px solid #3498db;
            border-radius: 12px;
            overflow: hidden;
        }

        .perfil-header {
            display: flex;
            gap: 28px;
            padding: 28px;
            align-items: flex-start;
            border-bottom: 1px solid #1e2a4a;
        }

        .perfil-avatar {
            width: 140px;
            height: 140px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid #2a3a5a;
            flex-shrink: 0;
        }

        .perfil-info { flex: 1; }

        .perfil-nome {
            font-size: 28px;
            font-weight: bold;
            color: #f0c060;
            margin-bottom: 6px;
            line-height: 1.2;
        }

        .perfil-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }

        .badge {
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            border: 1px solid;
            font-weight: 600;
        }

        .badge-classe { color: #3498db; border-color: rgba(52,152,219,0.4); background: rgba(52,152,219,0.1); }
        .badge-raca   { color: #9b59b6; border-color: rgba(155,89,182,0.4); background: rgba(155,89,182,0.1); }
        .badge-nivel  { color: #f0c060; border-color: rgba(240,192,96,0.4); background: rgba(240,192,96,0.1); }

        .hp-section { margin-top: 8px; }

        .hp-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }

        .hp-titulo {
            font-size: 12px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .hp-valores { font-size: 13px; font-weight: bold; }

        .hp-barra-fundo {
            background: #0a0a1a;
            border-radius: 10px;
            height: 10px;
            overflow: hidden;
        }

        .hp-barra-vida {
            height: 100%;
            border-radius: 10px;
            transition: width 0.6s cubic-bezier(.4,0,.2,1);
        }

        .perfil-secoes {
            padding: 24px 28px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .secao {
            background: #0f1828;
            border: 1px solid #1e2a4a;
            border-radius: 8px;
            padding: 18px;
        }

        .secao.full { grid-column: 1 / -1; }

        .secao-titulo {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #3498db;
            font-weight: 700;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #1e2a4a;
        }

        .secao-valor {
            font-size: 15px;
            color: #ccc;
            line-height: 1.6;
        }

        .secao-valor.destaque {
            font-size: 26px;
            font-weight: bold;
            color: #f0c060;
        }

        /* AULA 37 — linha pequena embaixo do valor (data por extenso, tempo de guilda) */
        .secao-sub {
            font-size: 14px;
            color: #8a8fa8;
            margin-top: 4px;
        }

        .bio-vazia {
            color: #333;
            font-style: italic;
            font-size: 14px;
        }

        /* ── INVENTÁRIO ── */
        .item-lista {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 16px;
        }

        .item-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #16213e;
            border: 1px solid #2a2040;
            border-left: 3px solid #f0c060;
            border-radius: 6px;
            padding: 10px 14px;
        }

        .item-nome {
            font-size: 14px;
            font-weight: bold;
            color: #f0c060;
        }

        .item-tipo {
            font-size: 11px;
            color: #6a8aaa;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-left: 8px;
        }

        .item-bonus {
            font-size: 12px;
            color: #8aaecc;
            display: flex;
            gap: 12px;
        }

        .item-vazio {
            color: #444;
            font-style: italic;
            font-size: 13px;
            margin-bottom: 16px;
        }

        .form-item {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
            padding-top: 16px;
            border-top: 1px solid #1e2a4a;
        }

        .form-item input,
        .form-item select {
            padding: 8px 10px;
            background: #0f1828;
            border: 1px solid #1e2a4a;
            border-radius: 6px;
            color: #e0e0e0;
            font-size: 13px;
        }

        .form-item input[type="text"] { flex: 1; min-width: 140px; }
        .form-item input[type="number"] { width: 90px; }

        .form-item button {
            padding: 8px 18px;
            background: linear-gradient(135deg, #9a7d0a, #f0c060);
            color: #1a1a2e;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        /* ── DONO ── */
        .badge-dono {
            color: #6a8aaa;
            border-color: rgba(106,138,170,0.4);
            background: rgba(106,138,170,0.1);
        }
    </style>
</head>
<body>

<div class="aposento">

    <a href="index.php" class="btn-voltar">← Voltar ao Saguão</a>
    <?php if ($eh_dono): ?>
    <a href="editar.php?id=<?php echo $heroi['id']; ?>" class="btn-voltar">✏️ Editar Herói</a>
    <a href="batalha.php?id=<?php echo $heroi['id']; ?>" class="btn-voltar">✏️ Batalhar</a>
    <a href="excluir.php?id=<?php echo $heroi['id']; ?>" class="btn-voltar" onclick="return confirm('Tem certeza? Essa é uma ação permanente.')">✏️ Excluir Herói</a>
    <?php endif; ?>

    <div class="perfil-card">

        <div class="perfil-header">

            <img src="<?php echo htmlspecialchars($heroi['avatar']); ?>" alt="Avatar" class="perfil-avatar"
                onerror="this.src='https://via.placeholder.com/140x140/0a0a1a/3498db?text=Sem+Avatar'">

            <div class="perfil-info">

                <div class="perfil-nome"><?php echo htmlspecialchars($heroi['nome']); ?></div>

                <div class="perfil-badges">
                    <span class="badge badge-classe">⚔️ <?php echo htmlspecialchars($heroi['classe']); ?></span>
                    <span class="badge badge-raca">🌍 <?php echo htmlspecialchars($heroi['raca']); ?></span>
                    <span class="badge badge-nivel">⭐ Nível <?php echo htmlspecialchars($heroi['nivel']); ?></span>
                </div>

                <div class="hp-section">
                    <div class="hp-header">
                        <span class="hp-titulo">Pontos de Vida</span>
                        <span class="hp-valores" style="color: <?php echo $h->corHp(); ?>">
                            <?php echo htmlspecialchars($heroi['hp_atual']); ?> / <?php echo htmlspecialchars($heroi['hp_maximo']); ?>
                        </span>
                    </div>
                    <div class="hp-barra-fundo">
                        <div class="hp-barra-vida" style="width: <?php echo $h->porcentagemHp(); ?>%; background: <?php echo $h->corHp(); ?>;"></div>
                    </div>
                </div>

            </div>
        </div>

        <div class="perfil-secoes">

            <div class="secao">
                <div class="secao-titulo">⚔️ Classe</div>
                <div class="secao-valor">
                    <?php echo htmlspecialchars($heroi['classe']); ?>
                </div>
            </div>

            <div class="secao">
                <div class="secao-titulo">🌍 Raça</div>
                <div class="secao-valor">
                    <?php echo htmlspecialchars($heroi['raca']); ?>
                </div>
            </div>

            <div class="secao">
                <div class="secao-titulo">⭐ Nível</div>
                <div class="secao-valor destaque">
                    <?php echo htmlspecialchars($heroi['nivel']); ?>
                </div>
            </div>

            <div class="secao">
                <div class="secao-titulo">❤️ HP Máximo</div>
                <div class="secao-valor destaque">
                    <?php echo htmlspecialchars($heroi['hp_maximo']); ?>
                </div>
            </div>

            <!-- TODO AULA 37.8) A data de ingresso do herói.
                 Esta seção está igual às outras (secao > secao-titulo > secao-valor), só falta o conteúdo.
                 Dentro do <div class="secao-valor destaque">, escreva um echo que mostre a data
                 em formato brasileiro:   formatarData($heroi['criado_em'])
                 (lembre: o echo vai dentro das tags de abertura e fechamento do PHP e termina com ;)

                

                 TODO AULA 37.9) Dentro do <div class="secao-sub">, mostre a data por extenso
                 e, depois do "·", o tempo de guilda:
                     dataPorExtenso($heroi['criado_em'])   e   tempoDeGuilda($heroi['criado_em'])

                 TODO AULA 37.10) Teste: abra o perfil de 3 heróis diferentes (datas diferentes!),
                 depois cadastre um herói novo e abra o perfil dele: tem que aparecer "entrou hoje". -->
            <div class="secao full">
                <div class="secao-titulo">🗿 Na Guilda desde</div>
                <div class="secao-valor destaque">
                    <?php echo formatarData($heroi['criado_em']); ?>
                </div>
                <div class="secao-sub">
                    <?php echo dataPorExtenso($heroi['criado_em']); ?>. <?php echo tempoDeGuilda($heroi['criado_em']); ?>
                </div>
            </div>

            <div class="secao full">
                <div class="secao-titulo">📖 Biografia</div>
                <div class="secao-valor">
                    <?php if (!empty($heroi['bio'])): ?>
                        <p><?php echo nl2br(htmlspecialchars($heroi['bio'])); ?></p>
                    <?php else: ?>
                        <p class="bio-vazia">Este herói ainda não escreveu sua história...</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- NOVO — SEÇÃO DE INVENTÁRIO -->
            <div class="secao full">
                <div class="secao-titulo">🎒 Inventário</div>
                <div class="secao-valor">

                    <!-- NOVO 3: Percorra $itens_heroi com foreach e monte um .item-card para cada um.
                         Se $itens_heroi estiver vazio, exiba uma mensagem tipo:
                         <p class="item-vazio">Nenhum item no inventário ainda...</p> -->

                    <div class="item-lista">

                        <?php if (!empty($itens_heroi)): ?>
                            <?php foreach ($itens_heroi as $item): ?>
                                <div class="item-card">
                                    <div>
                                        <span class="item-nome"><?php echo htmlspecialchars($item['nome']);?></span>
                                        <span class="item-tipo"><?php echo htmlspecialchars($item['tipo']);?></span>
                                    </div>
                                    <div class="item-bonus">
                                        <?php if ($item['bonus_ataque'] > 0):  ?>
                                            <span> +Ataque: <?php echo $item['bonus_ataque']; ?></span>
                                        <?php endif; ?>
                                        <?php if ($item['bonus_defesa'] > 0):  ?>
                                            <span> +Defesa <?php echo $item['bonus_defesa']; ?></span>
                                        <?php endif; ?>
                                        <span> Quantidade: <?php echo $item['quantidade']; ?></span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                        <?php else: ?>
                            <p class="item-vazio">Nenhum item no inventário ainda...</p>
                        <?php endif; ?>

                    </div>

                    <!-- Formulário para adicionar um novo item -->
                    <form method="POST" action="" class="form-item">
                        <input type="text" name="nome_item" placeholder="Nome do item" required>
                        <select name="tipo_item" required>
                            <option value="">Tipo...</option>
                            <option value="Arma">Arma</option>
                            <option value="Armadura">Armadura</option>
                            <option value="Acessório">Acessório</option>
                            <option value="Poção">Poção</option>
                        </select>
                        <input type="number" name="bonus_ataque" placeholder="Bônus Atq" value="0">
                        <input type="number" name="bonus_defesa" placeholder="Bônus Def" value="0">
                        <input type="number" name="quantidade" placeholder="Qtd" value="1" min="1">
                        <button type="submit">➕ Adicionar</button>
                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

</body>
</html>
