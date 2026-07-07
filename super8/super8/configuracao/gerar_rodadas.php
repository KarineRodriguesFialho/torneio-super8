<?php
require_once __DIR__ . '/../utils/json_helper.php';

$jogadores = ler_json('participantes.json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['acao']) && $_POST['acao'] === 'zerar') {
        gravar_json('rodadas.json', []);
        gravar_json('participantes.json', []);
        header("Location: ../index.php?msg=" . urlencode("O torneio foi zerado com sucesso. Todos os placares e jogadores foram limpos."));
        exit;
    }

    if (count($jogadores) !== 8) {
        header("Location: configuracao.php?msg=erro_jogadores");
        exit;
    }

    $formato = $_POST['formato'] ?? 'rotativo';
    $rodadas = [];

    if ($formato === 'fixo') {
        $duplas = [
            ['id' => 1, 'j1' => $jogadores[0]['nome'], 'j2' => $jogadores[1]['nome']],
            ['id' => 2, 'j1' => $jogadores[2]['nome'], 'j2' => $jogadores[3]['nome']],
            ['id' => 3, 'j1' => $jogadores[4]['nome'], 'j2' => $jogadores[5]['nome']],
            ['id' => 4, 'j1' => $jogadores[6]['nome'], 'j2' => $jogadores[7]['nome']],
        ];

        $confrontos_base = [
            1 => [[0, 3], [1, 2]],
            2 => [[0, 2], [3, 1]],
            3 => [[0, 1], [2, 3]]
        ];

        for ($r = 1; $r <= 3; $r++) { 
            $jogos_da_rodada = [];
            foreach ($confrontos_base[$r] as $index_jogo => $par) {
                $d_a = $duplas[$par[0]];
                $d_b = $duplas[$par[1]];
                $jogos_da_rodada[] = [
                    'jogo_id' => $index_jogo + 1,
                    'tipo' => 'fixo',
                    'A_j1' => $d_a['j1'], 'A_j2' => $d_a['j2'],
                    'B_j1' => $d_b['j1'], 'B_j2' => $d_b['j2'],
                    'gols_A' => null, 'gols_B' => null
                ];
            }
            $rodadas[$r] = $jogos_da_rodada;
        }
    } else {
        $matriz_rotativa = [
            1 => [[0,1, 2,3], [4,5, 6,7]],
            2 => [[0,2, 4,6], [1,3, 5,7]],
            3 => [[0,3, 5,6], [1,2, 4,7]],
            4 => [[0,4, 3,7], [1,5, 2,6]],
            5 => [[0,5, 1,6], [2,4, 3,7]],
            6 => [[0,6, 2,7], [1,4, 3,5]],
            7 => [[0,7, 1,4], [2,5, 3,6]]
        ];

        foreach ($matriz_rotativa as $r => $jogos) {
            $jogos_da_rodada = [];
            foreach ($jogos as $index_jogo => $combinacao) {
                $jogos_da_rodada[] = [
                    'jogo_id' => $index_jogo + 1,
                    'tipo' => 'rotativo',
                    'A_j1' => $jogadores[$combinacao[0]]['nome'], 'A_j2' => $jogadores[$combinacao[1]]['nome'],
                    'B_j1' => $jogadores[$combinacao[2]]['nome'], 'B_j2' => $jogadores[$combinacao[3]]['nome'],
                    'gols_A' => null, 'gols_B' => null
                ];
            }
            $rodadas[$r] = $jogos_da_rodada;
        }
    }

    gravar_json('rodadas.json', $rodadas);
    
    $sucesso_msg = "As rodadas do torneio (" . ($formato === 'fixo' ? '3 rodadas' : '7 rodadas') . ") foram geradas com sucesso.";
    header("Location: configuracao.php?msg=" . urlencode($sucesso_msg));
    exit;
}

header("Location: configuracao.php");
exit;