<?php
// ==========================================
// AULA 37 — LABORATÓRIO DE DATAS (BASE DO ALUNO)
// Salve na raiz do projeto como datas_lab.php e abra em
// http://localhost/guild/datas_lab.php (ajuste o nome da pasta)
// ==========================================
// O fuso horário só é definido no TODO 37.4. Antes disso, o PHP usa o fuso do servidor.

function linha($titulo, $valor) {
    echo '<p><strong>' . $titulo . '</strong> → ' . $valor . '</p>';
}

function simOuNao($valor) {
    if ($valor) {
        return 'sim';
    }
    return 'não';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Laboratório de Datas</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #0f0f1a; color: #e0e0e0; padding: 30px; max-width: 760px; margin: 0 auto; }
        h2 { color: #f0c060; margin-top: 28px; border-bottom: 1px solid #2a2a45; padding-bottom: 6px; }
        p { margin: 6px 0; }
        .dica { color: #9aa0b4; font-size: 14px; }
    </style>
</head>
<body>
<h1>📅 Laboratório de Datas</h1>

<?php
// Cada TODO abaixo pede para você escrever linhas como esta:
//     linha('Hoje', date('d/m/Y'));
// A função linha($titulo, $valor) já está pronta: ela mostra o título e o valor na tela.
// Digite você mesmo e atualize a página (F5) a cada TODO.

// ── TODO 37.1 — O relógio do PHP: date() ──
echo '<h2>37.1 — date()</h2>';
// Mostre 4 linhas, cada uma com um formato diferente de date():
//   'd/m/Y'      → a data de hoje, como 27/11/2026
//   'H:i:s'      → a hora, como 09:24:45
//   'd/m/Y H:i'  → data e hora juntas
//   'Y'          → só o ano

linha('hoje (d,m,Y)', date('d/m/Y'));
linha('agora, (H:i:s)', date('H:i:s'));
linha('completo', date('d/m/Y H:i:s'));
linha('somente o ano', date('Y'));




// ── TODO 37.2 — A Era Unix: o timestamp ──
echo '<h2>37.2 — Timestamp (a Era Unix)</h2>';
// 1) linha('time() agora', time());                       → um número enorme: os segundos desde 01/01/1970
// 2) a data do timestamp 0:  date('d/m/Y H:i:s', 0)       → surpresa: não é 01/01/1970 00:00:00. Por quê? (vamos ver no 37.4)
// 3) daqui a 1 dia:          date('d/m/Y', time() + 86400)   (86400 = segundos de 1 dia: 60 x 60 x 24)

linha('time() agora', time());
linha('date() do timestamp 0', date('d/m/Y H:i:s', 0));
linha('daqui a 1 dia(time() + 86400)', date('d/m/Y', time() + 86400));


// ── TODO 37.3 — De texto para timestamp: strtotime() ──
echo '<h2>37.3 — strtotime()</h2>';
$data_mysqli = '2026-11-18 09:30:00';      // exatamente como o MySQL devolve um TIMESTAMP
// 1) guarde strtotime($data_mysql) em $timestamp e mostre o número;
// 2) mostre $timestamp formatado como  18/11/2026 às 09:30
//    (dica: para escrever a palavra "às" dentro do formato, use \à\s com barras invertidas)
// 3) strtotime também entende textos em inglês:  date('d/m/Y', strtotime('+7 days'))

$timestamp = strtotime($data_mysqli);
linha('strtotime($data_msql)', $timestamp);
linha('formatada', date('d/m/Y \à\s H:i', $timestamp));
linha('strtotime("+7 days")', date('d/m/Y', strtotime('+7 days')));



// ── TODO 37.4 — Fuso horário ──
echo '<h2>37.4 — Fuso horário</h2>';
// 1) date_default_timezone_get() mostra o fuso que o PHP está usando agora;
// 2) date_default_timezone_set('UTC');   → mostre date('H:i')   (hora de Greenwich)
// 3) date_default_timezone_set('America/Sao_Paulo');   → mostre date('H:i') de novo
// 4) volte ao TODO 37.2 e atualize a página: o timestamp 0 agora mostra a hora de São Paulo.
//    Repare: a diferença entre UTC e São Paulo é de 3 horas.

linha('fuso em uso', date_default_timezone_get());
date_default_timezone_set('UTC');
linha('agora em UTC', date('H:i'));
date_default_timezone_set('America/Sao_Paulo');
linha('agora em sp', date('H:i'));


// ── TODO 37.5 — Nomes em português ──
echo '<h2>37.5 — Dia da semana e mês em português</h2>';
// date('l') devolve o dia da semana em INGLÊS. Para português usamos arrays:
//   $dias_semana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
//   $meses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
// date('w') devolve o dia da semana como número: 0 (domingo) até 6 (sábado)
// date('n') devolve o mês como número: 1 até 12 (o array começa na posição 0 — por isso o - 1)
// Mostre:  linha('Hoje é', ...)  e  linha('Mês atual', ...)

$dias_semana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sabado'];
$meses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
linha('hoje é', $dias_semana[date('w')]);
linha('mes atual', $meses[date('n') - 1]);


// ── TODO 37.6 — Diferença entre duas datas ──
echo '<h2>37.6 — Diferença entre duas datas</h2>';
// 1) $entrada = strtotime('2026-11-01 00:00:00');
// 2) $dias = floor((time() - $entrada) / 86400);      (floor arredonda para baixo)
// 3) mostre linha('Dias desde 01/11/2026', $dias);

$entrada = strtotime('2026-11-01 00:00:00');
$dias = floor((time() - $entrada) / 86400);
linha('dias desde 01/11/2026', $dias );


// ── TODO 37.7 — checkdate(mês, dia, ano): essa data existe? ──
echo '<h2>37.7 — checkdate(mês, dia, ano)</h2>';
// ATENÇÃO À ORDEM: mês, dia, ano. Devolve true (existe) ou false (não existe).
// A função simOuNao($valor) já está pronta (devolve 'sim' ou 'não'). Mostre, com linha(), para cada data:
//   linha('31/04/2027 existe?', simOuNao(checkdate(4, 31, 2027)));
// Faça o mesmo para estas datas:
//   29/02/2027   29/02/2028   18/11/2026
// Pergunta: por que 29/02/2027 não existe e 29/02/2028 existe?

linha('31/04/2027 existe?', simOuNao(checkdate(4, 31, 2027)));
linha('29/2/2027 existe?', simOuNao(checkdate(2, 29, 2027)));
linha('29/2/2028 existe?', simOuNao(checkdate(2, 29, 2028)));
linha('18/11/2026 existe?', simOuNao(checkdate(11, 18, 2026)));
?>
</body>
</html>


















