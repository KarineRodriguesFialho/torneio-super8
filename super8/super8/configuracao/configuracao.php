<?php
require_once __DIR__ . '/../utils/json_helper.php';

$jogadores = ler_json('participantes.json');
$mensagem = $_GET['msg'] ?? '';
$tipo_mensagem = 'sucesso';

if ($mensagem === 'erro_jogadores') {
    $mensagem = "Atenção: Cadastre os 8 jogadores antes de gerar a tabela de rodadas.";
    $tipo_mensagem = 'erro';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuração do Torneio - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>Torneio Super 8</h1>
    </header>

    <div class="container">
        <h2>Gerar Tabela do Torneio</h2>

        <?php if (count($jogadores) < 8): ?>
            <div class="alerta alerta-erro">
                Atenção: Cadastre os 8 jogadores antes de gerar a tabela de rodadas.
            </div>
            <div class="botoes-container">
                <a href="../index.php" class="btn-link btn-secondary">Voltar ao Menu</a>
            </div>
        <?php else: ?>
            <?php if ($mensagem): ?>
                <div class="alerta <?= $tipo_mensagem === 'erro' ? 'alerta-erro' : '' ?>">
                    <?= htmlspecialchars($mensagem) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="gerar_rodadas.php">
                <p>Selecione o formato desejado para a geração dos confrontos:</p>
                
                <div class="radio-container">
                    <label class="radio-option">
                        <input type="radio" name="formato" value="rotativo" checked>
                        <span>Duplas Rotativas (Sorteio individual completo - 7 Rodadas)</span>
                    </label>
                    <label class="radio-option" style="margin-top: 10px;">
                        <input type="radio" name="formato" value="fixo">
                        <span>Duplas Fixas (4 Duplas predefinidas in sequência - 3 Rodadas)</span>
                    </label>
                </div>

                <div class="botoes-container">
                    <a href="../index.php" class="btn-link btn-secondary">Voltar ao Menu</a>
                    <button type="submit" class="btn-primary">Gerar Tabela de Rodadas</button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <footer>
        <p>Programação para Internet</p>
    </footer>

</body>
</html>