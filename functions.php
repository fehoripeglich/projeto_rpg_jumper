<?php
// ==========================================
// FUNCTIONS.PHP - O MOTOR LÓGICO DA GUILDA
// ==========================================


/**
 * Recebe o texto digitado e grava no final do arquivo .txt
 */
function registrarMissao($texto_missao) {
    if (!empty(trim($texto_missao))) {
        $texto_limpo = htmlspecialchars($texto_missao);
        $ficheiro = fopen(ARQUIVO_DIARIO, 'a+');
        fwrite($ficheiro, $texto_limpo . PHP_EOL);
        fclose($ficheiro);
        return true;
    }
    return false;
}

/**
 * Lê o arquivo de diário e retorna um Array com as linhas
 */
function lerDiario() {
    if (file_exists(ARQUIVO_DIARIO)) {
        return file(ARQUIVO_DIARIO, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    }
    return [];
}

/**
 * Recebe o número de faces de um dado e retorna um valor aleatório
 */
function rolarDado($faces) {
    return rand(1, $faces);
}

/**
 * Busca todos os heróis cadastrados no banco e devolve como Array
 */
function listarTodosHerois($conexao) {
    $sql = "SELECT id, nome, classe, raca, nivel, bio, hp_maximo, hp_atual, avatar
            FROM herois";

    $resultado = mysqli_query($conexao, $sql);

    $lista_herois = [];
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            $lista_herois[] = $linha;
        }
    }

    return $lista_herois;
}

/**
 * Cadastra um novo herói no banco de dados
 * Retorna true em caso de sucesso, false em caso de falha
 */
function cadastrarHeroi($conexao, $nome, $classe, $raca, $nivel, $bio, $hp_maximo, $usuario_id) {

    // ── ESCUDO ANTI-INJEÇÃO ──────────────────────────────────────
    // mysqli_real_escape_string escapa caracteres perigosos nos campos de texto
    $nome      = mysqli_real_escape_string($conexao, trim($nome));
    $classe    = mysqli_real_escape_string($conexao, trim($classe));
    $raca      = mysqli_real_escape_string($conexao, trim($raca));
    $bio       = mysqli_real_escape_string($conexao, trim($bio));

    // (int) garante que campos numéricos nunca sejam texto malicioso
    $nivel     = (int) $nivel;
    $hp_maximo = (int) $hp_maximo;
    $usuario_id = (int) $usuario_id;

    // Regra de negócio: herói nasce com vida cheia
    $hp_atual  = $hp_maximo;

    // ── VALIDAÇÃO BÁSICA ─────────────────────────────────────────
    // Garante que os campos obrigatórios não estejam vazios após a limpeza
    if (empty($nome) || empty($classe) || empty($raca) || $hp_maximo <= 0 || $usuario_id <= 0) {
        return false;
    }

    // ── O FEITIÇO INSERT ─────────────────────────────────────────
    $sql = "INSERT INTO herois (nome, classe, raca, nivel, bio, hp_maximo, hp_atual, usuario_id)
            VALUES ('$nome', '$classe', '$raca', $nivel, '$bio', $hp_maximo, $hp_atual, $usuario_id)";

    return mysqli_query($conexao, $sql);
}

// ==========================================
// ADICIONAR AO FINAL DO functions.php
// ==========================================

/**
 * Busca um único herói pelo ID
 * Parâmetros: $conexao (conexão com o banco), $id (id do herói)
 * Retorno: Array com os dados do herói ou null se não encontrado
 */
function buscarHeroi($conexao, $id) {

    // Garante que o ID é um número inteiro (proteção extra)
    $id = (int) $id;

    // O feitiço SELECT com WHERE — busca apenas 1 herói
    $sql = "SELECT id, nome, classe, raca, nivel, bio,
                   hp_maximo, hp_atual, avatar, usuario_id, criado_em
            FROM herois
            WHERE id = $id";

    $resultado = mysqli_query($conexao, $sql);

    // Sem while! Pela Chave Primária sempre vem no máximo 1 linha.
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        return mysqli_fetch_assoc($resultado);
    }

    return null; // Herói não encontrado
}

function atualizarHeroi($conexao, $id, $nome, $classe, $raca, $nivel, $bio) {

    $id = (int) $id;
    $nome = mysqli_real_escape_string($conexao, trim($nome));
    $classe = mysqli_real_escape_string($conexao, trim($classe));
    $raca = mysqli_real_escape_string($conexao, trim($raca));
    $bio = mysqli_real_escape_string($conexao, trim($bio));
    $nivel = (int) $nivel;

    if (empty($nome) || empty($classe) || empty($raca) || $nivel <= 0) {
        return false;
    }

    $sql = "UPDATE herois
            SET nome = '$nome',
                classe = '$classe',
                raca = '$raca',
                nivel = $nivel,
                bio = '$bio'
            WHERE id = $id";

            return mysqli_query($conexao, $sql);
}

function atualizarAvatar($conexao, $arquivo_file, $id) {

    if (!isset($arquivo_file) || $arquivo_file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $id = (int) $id;

    $info = getimagesize($arquivo_file['tmp_name']);
    if ($info === false) {
        return false;
    }

    $extensoes = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_GIF => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];

    if (!isset($extensoes[$info[2]])) {
        return false;
    }

    $extensao = $extensoes[$info[2]];



    $nome_arquivo = 'uploads/avatar_' . $id . '.' . $extensao;

    if (!is_dir('uploads')) {
        mkdir('uploads', 0755, true);
    }

    if (!move_uploaded_file($arquivo_file['tmp_name'], $nome_arquivo)) {
        return false;
    }

    if (!redimensionarImagem($nome_arquivo, $nome_arquivo, 400, 400)) {
        unlink($nome_arquivo);
        return false;
    }

    $nome_escapado = mysqli_real_escape_string($conexao, $nome_arquivo);
    $sql = "UPDATE herois SET avatar = '$nome_escapado' WHERE id = $id";

    return mysqli_query($conexao, $sql);
}

function tomarDano($conexao, $id, $dano) {

    $id   = (int) $id;
    $dano = (int) $dano;

    if ($id <= 0 || $dano <= 0) return false;

    // GREATEST garante que hp_atual nunca fique negativo
    $sql = "UPDATE herois
            SET hp_atual = GREATEST(hp_atual - $dano, 0)
            WHERE id = $id";

    return mysqli_query($conexao, $sql);
}

function curarHeroi($conexao, $id, $cura) {

    $id = (int) $id;
    $cura = (int) $cura;

    if ($id <= 0 || $cura <= 0) return false;

    $sql = "UPDATE herois
            SET hp_atual = LEAST(hp_atual + $cura, hp_maximo)
            WHERE id = $id";

    return mysqli_query($conexao, $sql);
}

function ganharXP($conexao, $id, $xp) {

    $id = (int) $id;
    $xp = (int) $xp;

    if ($id <= 0 || $xp <= 0) return false;

    $heroi = buscarHeroi($conexao, $id);
    if ($heroi === null) return false;

    $nivel_atual = (int) $heroi['nivel'];
    $novo_nivel = $nivel_atual + floor($xp / 100);

    $sql = "
    UPDATE herois
    SET nivel = $novo_nivel
    WHERE id = $id";

    return mysqli_query($conexao, $sql);

}

function excluirHeroi($conexao, $id) {

$id = (int) $id;

    if ($id <=0) return false;

    $sql = "DELETE FROM herois WHERE id = $id";

    return mysqli_query($conexao, $sql);
}

function classificarNivel($nivel) {
    // Garante que a variável é tratada como número inteiro
    $nivel = (int)$nivel; 
    
    if ($nivel >= 1 && $nivel <= 10) {
        return "Novato";
    } elseif ($nivel >= 11 && $nivel <= 30) {
        return "Veterano";
    } elseif ($nivel >= 31 && $nivel <= 60) {
        return "Mestre";
    } elseif ($nivel > 60) {
        return "Lendário";
    } else {
        return "Desconhecido"; // Caso base/segurança
    }
}

function heroiJaExiste($conexao, $nome_digitado) {
    // 1. Limpar os dados para evitar SQL Injection na procura
    $nome_limpo = mysqli_real_escape_string($conexao, $nome_digitado);
    
    // 2. Faz um SELECT procurando especificamente aquele nome
    $sql = "SELECT id FROM herois WHERE nome = '$nome_limpo'";
    $resultado = mysqli_query($conexao, $sql);
    
    // 3. Se o número de linhas (rows) for maior que 0, o nome já existe
    if (mysqli_num_rows($resultado) > 0) {
        return true; 
    }
    return false;
}

function buscarHeroisFiltrados($conexao, $termo_busca, $raca_filtro, $ordenar_por, $direcao, $pagina = 1, $por_pagina = 6) {

    $termo_busca = mysqli_real_escape_string($conexao, trim($termo_busca));
    $raca_filtro = mysqli_real_escape_string($conexao, trim($raca_filtro));

    $colunas_permitidas = ['nome', 'nivel', 'classe'];
    if (!in_array($ordenar_por, $colunas_permitidas)) {
        $ordenar_por = 'nome';
    }

    $direcao = strtoupper($direcao);
    if ($direcao !== 'ASC' && $direcao !== 'DESC') {
        $direcao = 'ASC';
    }

    $pagina = max(1, (int)$pagina);
    $por_pagina = (int)$por_pagina;
    if ($por_pagina <= 0) {
        $por_pagina = 6;
    }
    $offset = ($pagina - 1) * $por_pagina;

    $sql = "SELECT h.id, h.nome, h.classe, h.raca, h.nivel, h.bio, h.hp_maximo, h.hp_atual, h.avatar, h.usuario_id, h.criado_em, u.nick  AS dono_nick
            FROM herois h
            LEFT JOIN usuarios u ON u.id = h.usuario_id
            WHERE h.nome LIKE '%$termo_busca%'";

    if (!empty($raca_filtro)) {
        $sql .= " AND h.raca = '$raca_filtro'";
    }

    $sql .= " ORDER BY $ordenar_por $direcao";
    $sql .= " LIMIT $por_pagina OFFSET $offset";

    $resultado = mysqli_query($conexao, $sql);

    $lista_herois = [];
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            $lista_herois[] = $linha;
        }
    }

    return $lista_herois;

}

function estatisticasGuilda($conexao) {

    $stats = [];

    $sql = "SELECT COUNT(*) as total,
                    AVG(nivel) as nivel_medio,
                    MAX(hp_maximo) as hp_recorde
            FROM herois";

    $resultado = mysqli_query($conexao, $sql);
    $linha = mysqli_fetch_assoc($resultado);

    $stats['total'] = (int) $linha['total'];
    $stats['nivel_medio'] = $linha['nivel_medio'] !== null ? round($linha['nivel_medio'], 1) : 0;
    $stats['hp_recorde'] = (int) $linha['hp_recorde'];

        $sql2 = "SELECT raca, COUNT(*) as quantidade
                FROM herois
                GROUP BY raca
                ORDER BY quantidade DESC
                limit 1";

        $resultado2 = mysqli_query($conexao, $sql2);
        $linha2 = mysqli_fetch_assoc($resultado2);

        $stats['raca_comum'] = $linha2['raca'] ?? '—';

        return $stats;
}

function contarHeroisFiltrados($conexao, $termo_busca, $raca_filtro){

    $termo_busca = mysqli_real_escape_string($conexao, trim($termo_busca));
    $raca_filtro = mysqli_real_escape_string($conexao, trim($raca_filtro));

    $sql ="SELECT COUNT(*) as total
            FROM herois
            WHERE nome LIKE '%$termo_busca%'";

    if (!empty($raca_filtro)) {
        $sql .= " AND raca = '$raca_filtro'";
    }

    $resultado = mysqli_query($conexao, $sql);
    $linha = mysqli_fetch_assoc($resultado);

    return (int) $linha['total'];

}


function cadastrarItem($conexao, $heroi_id, $nome, $tipo, $bonus_ataque, $bonus_defesa, $quantidade) {

    $nome = mysqli_real_escape_string($conexao, trim($nome));
    $tipo = mysqli_real_escape_string($conexao, trim($tipo));
    $heroi_id = (int) $heroi_id;
    $bonus_ataque = (int) $bonus_ataque;
    $bonus_defesa = (int) $bonus_defesa;
    $quantidade = (int) $quantidade;

    if ($quantidade <=0) {
        $quantidade = 1;
    }

    if (empty($nome) || empty($tipo) || $heroi_id <=0) {
        return false;
    }

    $sql = "INSERT INTO itens(heroi_id, nome, tipo, bonus_ataque, bonus_defesa, quantidade)
            VALUES ($heroi_id, '$nome', '$tipo', $bonus_ataque, $bonus_defesa, $quantidade)";

    return mysqli_query($conexao, $sql);

}


function listarItensDoHeroi ($conexao, $heroi_id) {

    $heroi_id = (int) $heroi_id;

    $sql = "SELECT id, nome, tipo, bonus_ataque, bonus_defesa, quantidade
            FROM itens
            WHERE heroi_id = $heroi_id
            ORDER BY tipo, nome";

    $resultado = mysqli_query($conexao, $sql);

    $lista_itens = [];
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            $lista_itens[] = $linha;
        }
    }
 
    return $lista_itens;
}

function rankingPoderGuilda($conexao) {

    $sql = "SELECT
                h.id,
                h.nome,
                h.classe,
                h.raca,
                h.avatar,
                h.ataque AS ataque_base,
                h.defesa AS defesa_base,
                COALESCE(SUM(i.bonus_ataque), 0) AS bonus_ataque_total,
                COALESCE(SUM(i.bonus_defesa), 0) AS bonus_defesa_total,
                (h.ataque + COALESCE(SUM(i.bonus_ataque), 0)) AS ataque_total,
                (h.defesa + COALESCE(SUM(i.bonus_defesa), 0)) AS defesa_total,
                (h.ataque + h.defesa + COALESCE(SUM(i.bonus_ataque), 0) + COALESCE(SUM(i.bonus_defesa), 0)) AS poder_total,
                COUNT(i.id) AS total_itens
            FROM herois h
            LEFT JOIN itens i ON i.heroi_id = h.id
            GROUP BY h.id
            ORDER BY poder_total DESC";

    $resultado = mysqli_query($conexao, $sql);

    $ranking = [];
    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            $ranking[] = $linha;
        }
    }

    return $ranking;
}

function buscarUsuarioPorEmail($conexao, $email) {

    $email = mysqli_real_escape_string($conexao, $email);

    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = mysqli_query($conexao, $sql);

    if (!$resultado || mysqli_num_rows($resultado) === 0) {
        return null;
    }

    return mysqli_fetch_assoc($resultado);

}

function verificarLogin($conexao, $email, $senha_digitada) {

    $usuario = buscarUsuarioPorEmail($conexao, $email);

    if ($usuario === null) {
        return false;
    }

    if (password_verify($senha_digitada, $usuario['senha_hash'])) {
        return $usuario;
    }

    return false;
}

function ehDono($heroi) {

    if (!isset($_SESSION['usuario_id'])) {
        return false;
    }

    return (int) $heroi['usuario_id'] === (int) $_SESSION['usuario_id'];
}

function cadastrarUsuario($conexao, $nome, $nick, $email, $senha) {

        $nome = mysqli_real_escape_string($conexao, trim($nome));
        $nick = mysqli_real_escape_string($conexao, trim($nick));
        $email = mysqli_real_escape_string($conexao, trim($email));

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nome, nick, email, senha_hash)
                VALUES ('$nome', '$nick', '$email', '$senha_hash')";

                return mysqli_query($conexao, $sql);

}

function redimensionarImagem($caminho_origem, $caminho_destino, $max_largura, $max_altura) {

    $info = getimagesize($caminho_origem);
    if ($info === false) {
        return false;
    }
    $largura_original = $info[0];
    $altura_original = $info[1];
    $tipo = $info[2];

    switch ($tipo) {
        case IMAGETYPE_JPEG: $image_original = imagecreatefromjpeg($caminho_origem); break;
        case IMAGETYPE_PNG: $image_original = imagecreatefrompng($caminho_origem); break;
        case IMAGETYPE_GIF: $image_original = imagecreatefromgif($caminho_origem); break;
        case IMAGETYPE_WEBP: $image_original = imagecreatefromwebp($caminho_origem); break;
        default: return false;

    }
    if(!$image_original) {
        return false;
    }

    $proporcao = min($max_largura / $largura_original, $max_largura / $altura_original, 1);
    $nova_largura = max(1, (int) round($largura_original * $proporcao));
    $nova_altura = max(1, (int) round($altura_original * $proporcao));

    $image_nova = imagecreatetruecolor($nova_largura, $nova_altura);

    if ($tipo !== IMAGETYPE_JPEG) {
        imagealphablending($image_nova, true);
        imagesavealpha($image_nova, true);
        $transparente = imagecolorallocatealpha($image_nova, 0, 0, 0, 127);
        imagefilledrectangle($image_nova, 0, 0, $nova_largura, $nova_altura, $transparente);
    }

    imagecopyresampled(
        $image_nova, $image_original,
        0, 0, 0, 0,
        $nova_largura, $nova_altura,
        $largura_original, $altura_original
    );

    switch ($tipo) {
        case IMAGETYPE_JPEG: $salvou = imagejpeg($image_nova, $caminho_destino, 85);
        break;
        case IMAGETYPE_PNG: $salvou = imagepng($image_nova, $caminho_destino, 6);
        break;
        case IMAGETYPE_GIF: $salvou = imagegif($image_nova, $caminho_destino);
        break;
        case IMAGETYPE_WEBP: $salvou = imagewebp($image_nova, $caminho_destino, 85);
        break;
    }

    imagedestroy($image_original);
    imagedestroy($image_nova);
    
    return $salvou;



}

function aplicarMarcaDagua($caminho_imagem, $caminho_marca, $margem = 10){

    $info = getimagesize($caminho_imagem);
    if ($info === false) {
        return false;
    }
    $largura = $info[0];
    $altura = $info[1];
    $tipo = $info[2];

    switch ($tipo) {
        case IMAGETYPE_JPEG:
            $avatar = imagecreatefromjpeg($caminho_imagem);
            break;
        case IMAGETYPE_PNG:
            $avatar = imagecreatefrompng($caminho_imagem);
            break;
        case IMAGETYPE_GIF:
            $avatar = imagecreatefromgif($caminho_imagem);
            break;
        case IMAGETYPE_WEBP:
            $avatar = imagecreatefromwebp($caminho_imagem);
            break;        
            default: return false;
    }

    if (!$avatar) {
        return false;
    }

    imagepalettetotruecolor($avatar);

    if (!file_exists($caminho_marca)) {
        return false;
    }

    $marca = imagecreatefrompng($caminho_marca);
    if (!$marca) {
        return false;
    }

    $largura_marca = imagesx($marca);
    $altura_marca = imagesy($marca);

    $lado_menor = min($largura, $altura);
    $nova_largura_marca = max(1, (int) round($lado_menor * 0.25));
    $escala = $nova_largura_marca / $largura_marca;
    $nova_altura_marca = max(1, (int) round($altura_marca * $escala));

    $marca_pequena = imagecreatetruecolor($nova_altura_marca, $nova_altura_marca);
    imagealphablending($marca_pequena, false);
    imagesavealpha($marca_pequena, true);
    $transparente = imagecolorallocatealpha($marca_pequena, 0,0,0,127);
    imagefilledrectangle($marca_pequena, 0,0, $nova_largura_marca, $nova_altura_marca, $transparente);
    imagecopyresampled(
        $marca_pequena, $marca,
        0, 0, 0, 0,
        $largura_marca, $nova_altura_marca,
        $largura_marca, $altura_marca
    );

    $x = max(0, $largura - $nova_largura_marca - $margem);
    $y = max(0, $altura - $nova_altura_marca - $margem);

    imagealphablending($avatar, true);
    imagecopy(
        $avatar, $marca_pequena,
        $x, $y,
        0, 0,
        $nova_largura_marca, $nova_altura_marca
    );

    switch ($tipo) {
        case IMAGETYPE_JPEG:    
            $salvou = imagejpeg($avatar, $caminho_imagem, 85);
            break;
        case IMAGETYPE_PNG:    
            $salvou = imagepng($avatar, $caminho_imagem, 85);
            break;
        case IMAGETYPE_GIF:    
            $salvou = imagegif($avatar, $caminho_imagem, 85);
            break;
        case IMAGETYPE_WEBP:    
            $salvou = imagewebp($avatar, $caminho_imagem, 85);
            break;    
            default: $salvou = false;
    }

    imagedestroy($avatar);
    imagedestroy($marca);
    imagedestroy($marca_pequena);

    return $salvou;

}

function formatarData($data_mysqli, $com_hora = false) {
    $timestamp = strtotime($data_mysqli);

    if ($com_hora) {
        return date('d/m/Y H:i', $timestamp);
    }
    return date('d/m/Y', $timestamp);
}

function dataPorExtenso($data_mysqli) {
    $dias_semana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sabado'];
    $meses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];

    $timestamp = strtotime($data_mysqli);
            
    $dia_da_semana = $dias_semana[date('w', $timestamp)];
    $mes = $meses[date('n', $timestamp)];

    return $dia_da_semana . ',' . date('j', $timestamp) . ' de '  .  $mes . ' de ' . date('Y', $timestamp);

}

function tempoDeGuilda($data_msql)
{
    $segundos = time () - strtotime($data_msql);
    $dias = (int) floor($segundos / 86400);

    if ($dias <= 0 ) {
        return 'entrou hoje';
    } elseif ($dias == 1) {
        return 'entrou ontem';
    } elseif ($dias < 30) {
        return 'há ' . $dias . 'dias';
    }

    $meses = (int) floor($dias / 30);
    if ($meses == 1) {
        return 'há 1 mes';
    }
    return 'há ' . $meses . ' meses';
}
?>