<?php
function computar_dados_torneio(&$ranking, $nome, $gols_pro, $gols_contra) {
    if (!isset($ranking[$nome])) {
        $ranking[$nome] = [
            'nome' => $nome, 
            'p' => 0, 
            'v' => 0, 
            'gp' => 0, 
            'gc' => 0, 
            'sg' => 0
        ];
    }
    
    $ranking[$nome]['gp'] += $gols_pro;
    $ranking[$nome]['gc'] += $gols_contra;
    $ranking[$nome]['sg'] += ($gols_pro - $gols_contra);
    
    if ($gols_pro > $gols_contra) {
        $ranking[$nome]['p'] += 3;
        $ranking[$nome]['v'] += 1;
    }
}