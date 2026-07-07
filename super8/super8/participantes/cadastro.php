<?php
require_once __DIR__ . '/../utils/json_helper.php';

$mensagem = $_GET['msg'] ?? '';
$tipo_mensagem = $_GET['tipo'] ?? 'sucesso';

$participantes = ler_json('participantes.json');

if (!is_array($participantes) || empty($participantes)) {
    $participantes = [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Participantes - Super 8</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>Torneio Super 8</h1>
    </header>

    <div class="container">
        <h2>Cadastro de Participantes</h2>
        
        <?php if ($mensagem): ?>
            <div class="alerta <?= $tipo_mensagem === 'erro' ? 'alerta-erro' : '' ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="salvar_participantes.php">
            <?php for ($i = 1; $i <= 8; $i++): ?>
                <?php 
                $nome_atual = '';
                if (isset($participantes[$i-1]) && is_array($participantes[$i-1])) {
                    $nome_atual = $participantes[$i-1]['nome'] ?? '';
                }
                ?>
                <div class="campo">
                    <label for="jogador_<?= $i ?>">Jogador <?= $i ?>:</label>
                    <input type="text" id="jogador_<?= $i ?>" name="jogadores[]" value="<?= htmlspecialchars($nome_atual) ?>" required>
                </div>
            <?php endfor; ?>

            <div class="botoes-container">
                <a href="../index.php" class="btn-link btn-secondary">Voltar ao Menu</a>
                <button type="submit" class="btn-primary">Salvar Jogadores</button>
            </div>
        </form>
    </div>

    <footer>
        <p>Programação para Internet</p>
    </footer>

</body>
</html>