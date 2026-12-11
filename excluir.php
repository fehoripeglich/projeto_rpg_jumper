<?php

require_once 'functions.php';
require_once 'conexao.php';
require_once 'config.php';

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
// index.php e use exit() — ANTES de excluir.

session_start();

if (!ehdono($heroi)) {
    header('location: index.php');
    exit();
};

excluirHeroi($conexao, $id);

header('Location: index.php');
exit();
?>
