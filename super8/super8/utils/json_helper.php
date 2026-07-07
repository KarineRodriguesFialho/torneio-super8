<?php
define('DATA_DIR', __DIR__ . '/../data/');

function ler_json($arquivo) {
    $caminho = DATA_DIR . $arquivo;
    if (!file_exists($caminho)) return [];
    return json_decode(file_get_contents($caminho), true) ?? [];
}

function gravar_json($arquivo, $dados) {
    $caminho = DATA_DIR . $arquivo;
    return file_put_contents($caminho, json_encode($dados, JSON_PRETTY_PRINT |
     JSON_UNESCAPED_UNICODE));
}