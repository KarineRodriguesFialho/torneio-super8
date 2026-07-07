<?php
require_once __DIR__ . '/../utils/json_helper.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jogadores = $_POST['jogadores'] ?? [];
    $jogadores = array_filter(array_map('trim', $jogadores));

    if (count($jogadores) === 8) {
        $lista = [];
        foreach (array_values($jogadores) as $index => $nome) {
            $lista[] = ['id' => $index + 1, 'nome' => $nome];
        }
        gravar_json('participantes.json', $lista);
        
        $msg = "Os 8 participantes foram cadastrados com sucesso.";
        header("Location: cadastro.php?msg=" . urlencode($msg) . "&tipo=sucesso");
        exit;
    } else {
        $msg = "Erro: É necessário preencher todos os 8 nomes de jogadores.";
        header("Location: cadastro.php?msg=" . urlencode($msg) . "&tipo=erro");
        exit;
    }
}

header("Location: cadastro.php");
exit;