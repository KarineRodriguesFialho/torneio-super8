<?php
function embaralhar_participantes($jogadores) {
    if (count($jogadores) === 8) {
        shuffle($jogadores);
        
        $lista_tratada = [];
        foreach ($jogadores as $index => $jogador) {
            $lista_tratada[] = [
                'id' => $index + 1,
                'nome' => trim($jogador['nome'])
            ];
        }
        return $lista_tratada;
    }
    return $jogadores;
}