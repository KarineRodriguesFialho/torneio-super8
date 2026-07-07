<?php
$mensagem = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal - Super 8</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>Torneio Super 8</h1>
    </header>

    <div class="container" style="max-width: 500px; text-align: center;">
        <h2>Gestor de Torneios</h2>
        <p style="color: #666; margin-bottom: 25px;">Selecione uma das etapas abaixo para gerenciar o campeonato:</p>
        
        <?php if ($mensagem): ?>
            <div class="alerta" style="background-color: #d4edda; border-left: 5px solid #28a745; color: #155724; margin-bottom: 20px; padding: 15px; text-align: center; border-radius: 4px;">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <div style="display: flex; flex-direction: column; gap: 15px;">
            <a href="participantes/cadastro.php" class="btn-link btn-primary" style="display: block;">1. Cadastrar Jogadores</a>
            <a href="configuracao/configuracao.php" class="btn-link btn-primary" style="display: block;">2. Configurar e Gerar Rodadas</a>
            <a href="rodadas/rodadas.php" class="btn-link btn-primary" style="display: block;">3. Lançar Placares</a>
            <a href="classificacao/classificacao.php" class="btn-link btn-primary" style="display: block;">4. Ver Classificação Geral</a>
            
            <form method="POST" action="configuracao/gerar_rodadas.php" onsubmit="return confirm('Tem certeza que deseja zerar o torneio atual? Todos os placares serão apagados.');" style="margin-top: 10px;">
                <input type="hidden" name="acao" value="zerar">
                <button type="submit" class="btn-primary" style="display: block; width: 100%; background-color: #e74c3c; border: none; color: white; padding: 12px; font-size: 16px; border-radius: 4px; cursor: pointer; font-weight: bold;">Zerar Torneio</button>
            </form>
        </div>
    </div>

    <footer>
        <p>Programação para Internet I</p>
        <br> 
        <p>Desenvolvido por Karine Rodrigues Fialho</p>
    </footer>

</body>
</html>