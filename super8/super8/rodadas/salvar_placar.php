<?php
require_once __DIR__ . '/../utils/json_helper.php';

$rodadas = ler_json('rodadas.json');

if (empty($rodadas)) {
    header("Location: rodadas.php");
    exit;
}

$total_rodadas = count($rodadas);
$rodada_atual = isset($_GET['r']) ? (int)$_GET['r'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $total_rodadas > 0) {
    $gols_A_array = $_POST['gols_A'] ?? [];
    $gols_B_array = $_POST['gols_B'] ?? [];
    $validacao_ok = true;

    foreach ($rodadas[$rodada_atual] as $jogo) {
        $id = $jogo['jogo_id'];
        $valA = $gols_A_array[$id] ?? '';
        $valB = $gols_B_array[$id] ?? '';

        if ($valA === '' || $valB === '') {
            $msg = "Erro: Todos os placares da rodada devem ser preenchidos.";
            header("Location: rodadas.php?r=" . $rodada_atual . "&msg=" . urlencode($msg) . "&tipo=erro");
            exit;
        }

        $gA = (int)$valA;
        $gB = (int)$valB;

        if ($gA < 0 || $gA > 20 || $gB < 0 || $gB > 20) {
            $msg = "Erro: A pontuação máxima permitida por jogo é 20.";
            header("Location: rodadas.php?r=" . $rodada_atual . "&msg=" . urlencode($msg) . "&tipo=erro");
            exit;
        }

        if ($gA === $gB) {
            $msg = "Erro: O regulamento não permite empates.";
            header("Location: rodadas.php?r=" . $rodada_atual . "&msg=" . urlencode($msg) . "&tipo=erro");
            exit;
        }
    }

    if ($validacao_ok) {
        foreach ($rodadas[$rodada_atual] as &$jogo) {
            $id = $jogo['jogo_id'];
            $jogo['gols_A'] = (int)$gols_A_array[$id];
            $jogo['gols_B'] = (int)$gols_B_array[$id];
        }
        gravar_json('rodadas.json', $rodadas);

        if ($rodada_atual < $total_rodadas) {
            $proxima = $rodada_atual + 1;
            header("Location: rodadas.php?r=" . $proxima);
            exit;
        } else {
            $msg = "Todos os placares da rodada final foram salvos com sucesso!";
            header("Location: rodadas.php?r=" . $rodada_atual . "&msg=" . urlencode($msg) . "&tipo=sucesso");
            exit;
        }
    }
}

header("Location: rodadas.php?r=" . $rodada_atual);
exit;