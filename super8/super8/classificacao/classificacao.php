<?php
require_once __DIR__ . '/../utils/json_helper.php';

$rodadas = ler_json('rodadas.json');
$ranking = [];
$formato_torneio = 'rotativo'; 
$jogos_totais = 0;
$jogos_realizados = 0;

function computar_dados(&$ranking, $nome, $gols_pro, $gols_contra) {
    if (!isset($ranking[$nome])) {
        $ranking[$nome] = ['nome' => $nome, 'p' => 0, 'v' => 0, 'gp' => 0, 'gc' => 0, 'sg' => 0];
    }
    $ranking[$nome]['gp'] += $gols_pro;
    $ranking[$nome]['gc'] += $gols_contra;
    $ranking[$nome]['sg'] += ($gols_pro - $gols_contra);
    
    if ($gols_pro > $gols_contra) {
        $ranking[$nome]['p'] += 3;
        $ranking[$nome]['v'] += 1;
    }
}

foreach ($rodadas as $num_rodada => $jogos) {
    foreach ($jogos as $jogo) {
        $jogos_totais++;
        if ($jogo['tipo'] === 'fixo') {
            $formato_torneio = 'fixo';
        }

        if ($jogo['gols_A'] !== null && $jogo['gols_B'] !== null) {
            $jogos_realizados++;
            $gA = (int)$jogo['gols_A'];
            $gB = (int)$jogo['gols_B'];

            if ($jogo['tipo'] === 'rotativo') {
                computar_dados($ranking, $jogo['A_j1'], $gA, $gB);
                computar_dados($ranking, $jogo['A_j2'], $gA, $gB);
                computar_dados($ranking, $jogo['B_j1'], $gB, $gA);
                computar_dados($ranking, $jogo['B_j2'], $gB, $gA);
            } else {
                $duplaA = $jogo['A_j1'] . " / " . $jogo['A_j2'];
                $duplaB = $jogo['B_j1'] . " / " . $jogo['B_j2'];
                computar_dados($ranking, $duplaA, $gA, $gB);
                computar_dados($ranking, $duplaB, $gB, $gA);
            }
        }
    }
}


uasort($ranking, function($a, $b) {
    if ($b['p'] !== $a['p']) return $b['p'] <=> $a['p'];
    if ($b['v'] !== $a['v']) return $b['v'] <=> $a['v'];
    return $b['sg'] <=> $a['sg'];
});


$torneio_finalizado = ($jogos_totais > 0 && $jogos_realizados === $jogos_totais);
$vencedor = '';

if ($torneio_finalizado && !empty($ranking)) {
    $primeiro = reset($ranking); 
    $vencedor = $primeiro['nome'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação Geral - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>Torneio Super 8</h1>
    </header>

    <div class="container">
        <h2>Tabela de Classificação</h2>

        <?php if ($torneio_finalizado && $vencedor): ?>
            <div class="alerta" style="background-color: #d4edda; border-left: 5px solid #28a745; color: #155724; text-align: center; margin-bottom: 25px; padding: 20px;">
                <h3 style="margin: 0; font-size: 1.6em; color: #155724;">
                    <?= $formato_torneio === 'fixo' ? 'Campeões' : 'Campeão' ?>
                </h3>
                <p style="margin: 10px 0 0 0; font-size: 1.3em; font-weight: bold;">
                    <?= htmlspecialchars($vencedor) ?>
                </p>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Pos</th>
                    <th>Nome / Dupla</th>
                    <th>Pts</th>
                    <th>V</th>
                    <th>G. Pró</th>
                    <th>G. Contra</th>
                    <th>Saldo</th>
                </tr>
            </thead>
            <tbody>
                <?php $pos = 1; foreach ($ranking as $item): ?>
                    <tr <?= ($pos === 1 && $torneio_finalizado) ? 'style="background-color: #f8f9fa; font-weight: bold;"' : '' ?>>
                        <td><strong><?= $pos++ ?>º</strong></td>
                        <td>
                            <?= htmlspecialchars($item['nome']) ?>
                        </td>
                        <td><strong><?= $item['p'] ?></strong></td>
                        <td><?= $item['v'] ?></td>
                        <td><?= $item['gp'] ?></td>
                        <td><?= $item['gc'] ?></td>
                        <td><?= ($item['sg'] > 0 ? '+'.$item['sg'] : $item['sg']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($ranking)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Nenhum placar foi lançado até o momento.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="botoes-container">
            <a href="../index.php" class="btn-link btn-secondary">Voltar ao Menu</a>
        </div>
    </div>

    <footer>
        <p>Programação para Internet</p>
    </footer>

</body>
</html>