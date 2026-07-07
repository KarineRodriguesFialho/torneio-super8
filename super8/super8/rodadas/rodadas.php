<?php
require_once __DIR__ . '/../utils/json_helper.php';

$rodadas = ler_json('rodadas.json');
$mensagem = $_GET['msg'] ?? '';
$tipo_mensagem = $_GET['tipo'] ?? 'sucesso';

if (empty($rodadas)) {
    $rodada_atual = 1;
    $total_rodadas = 0;
    $tipo_torneio = 'Não configurado';
} else {
    $total_rodadas = count($rodadas);
    $tipo_torneio = $rodadas[1][0]['tipo'] ?? 'rotativo';

    $rodada_atual = isset($_GET['r']) ? (int)$_GET['r'] : 1;
    if ($rodada_atual < 1) $rodada_atual = 1;
    if ($rodada_atual > $total_rodadas) $rodada_atual = $total_rodadas;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Rodadas - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>Torneio Super 8</h1>
    </header>

    <div class="container">
        <h2>Gerenciamento de Rodadas</h2>

        <?php if ($total_rodadas == 0): ?>
            <div class="alerta alerta-erro">
                Nenhuma rodada configurada. Acesse o menu de configurações primeiro.
            </div>
            <div class="botoes-container" style="justify-content: center;">
                <a href="../index.php" class="btn-link btn-secondary">Voltar ao Menu</a>
            </div>
        <?php else: ?>
            
            <h3 style="text-align: center; margin-bottom: 25px; color: #2c3e50;">
                Rodada <?= $rodada_atual ?> de <?= $total_rodadas ?> 
                <span style="font-size: 0.75em; color: #7f8c8d; display: block; margin-top: 5px;">
                    (Modalidade: <?= $tipo_torneio === 'fixo' ? 'Duplas Fixas' : 'Duplas Rotativas' ?>)
                </span>
            </h3>

            <?php if ($mensagem): ?>
                <div class="alerta <?= $tipo_mensagem === 'erro' ? 'alerta-erro' : '' ?>">
                    <?= htmlspecialchars($mensagem) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="salvar_placar.php?r=<?= $rodada_atual ?>">
                <?php foreach ($rodadas[$rodada_atual] as $jogo): ?>
                    <div class="card-jogo">
                        <div class="linha-jogo">
                            <div class="time-container esquerda" style="flex: 1; justify-content: flex-end; text-align: right;">
                                <span style="margin-right: 10px; font-weight: 500;"><?= htmlspecialchars($jogo['A_j1']) ?> + <?= htmlspecialchars($jogo['A_j2']) ?></span>
                                <input type="number" name="gols_A[<?= $jogo['jogo_id'] ?>]" value="<?= $jogo['gols_A'] !== null ? $jogo['gols_A'] : '' ?>" min="0" max="20" required style="width: 60px; padding: 8px; text-align: center; border: 1px solid #ccc; border-radius: 4px;">
                            </div>
                            
                            <div class="divisor-vs" style="font-weight: bold; color: #94a3b8; padding: 0 15px;">VS</div>
                            
                            <div class="time-container direita" style="flex: 1; justify-content: flex-start; text-align: left;">
                                <input type="number" name="gols_B[<?= $jogo['jogo_id'] ?>]" value="<?= $jogo['gols_B'] !== null ? $jogo['gols_B'] : '' ?>" min="0" max="20" required style="width: 60px; padding: 8px; text-align: center; border: 1px solid #ccc; border-radius: 4px;">
                                <span style="margin-left: 10px; font-weight: 500;"><?= htmlspecialchars($jogo['B_j1']) ?> + <?= htmlspecialchars($jogo['B_j2']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="botoes-container">
                    <div>
                        <?php if ($rodada_atual > 1): ?>
                            <a href="?r=<?= $rodada_atual - 1 ?>" class="btn-link btn-secondary">Anterior</a>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php if ($rodada_atual === $total_rodadas): ?>
                            <a href="../index.php" class="btn-link btn-secondary" style="margin-right: 10px; background-color: #27ae60;">Voltar ao Menu Inicial</a>
                        <?php endif; ?>
                        <button type="submit" class="btn-primary">Salvar Rodada</button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <footer>
        <p>Programação para Internet</p>
    </footer>

</body>
</html>