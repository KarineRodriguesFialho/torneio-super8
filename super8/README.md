# Torneio Super 8

Sistema web para gestão e automatização de campeonatos de futebol virtual ou competições em duplas gerais com até 8 participantes, suportando modalidades de duplas fixas ou rotativas com salvamento dinâmico de estados.

## Estrutura do Projeto
torneio-super8/
├── css/
│   └── style.css
├── participantes/
│   ├── cadastro.php
│   └── salvar_participantes.php
├── configuracao/
│   ├── configuracao.php
│   └── gerar_rodadas.php
├── rodadas/
│   ├── rodadas.php
│   └── salvar_placar.php
├── classificacao/
│   └── classificacao.php
├── utils/
│   ├── json_helper.php
│   ├── pontuacao.php
│   └── sorteio.php
├── data/
│   ├── participantes.json
│   └── rodadas.json
└── index.php


## Descrição dos Módulos

### Raiz
* **index.php**: Centraliza o menu principal de navegação do gestor e possui o controle global de reset do torneio.

### Participantes
* **cadastro.php**: Interface visual contendo os formulários para a entrada de dados dos 8 competidores.
* **salvar_participantes.php**: Controlador isolado responsável por tratar, validar e persistir a lista de jogadores.

### Configuração
* **configuracao.php**: Tela de seleção do formato do torneio (Duplas Fixas ou Duplas Rotativas).
* **gerar_rodadas.php**: Processador matemático que executa o algoritmo de matrizes de confrontos e limpa os estados de gols. Gerencia também a rotina de exclusão total de dados (Zerar Torneio).

### Rodadas
* **rodadas.php**: Visualizador dinâmico focado em isolar os confrontos por rodada específica via paginação parametrizada.
* **salvar_placar.php**: Validador de consistência de placares (bloqueio de empates e limite de teto de pontuação de até 20 gols).

### Classificação
* **classificacao.php**: Dashboard que renderiza a tabela de liderança com base em pontos acumulados, vitórias e saldo.

### Utilitários e Dados
* **json_helper.php**: Encapsula os métodos nativos de manipulação de leitura e escrita do formato JSON.
* **pontuacao.php**: Regras matemáticas isoladas para computar vitória (3 pontos) e critérios de gols.
* **sorteio.php**: Lógica de embaralhamento e sementeira inicial de competidores.
* **data/**: Diretório reservado para armazenamento dos arquivos de persistência estática (`participantes.json` e `rodadas.json`).

## Fluxo de Execução

1. O administrador acessa a plataforma e realiza a inserção obrigatória de 8 jogadores.
2. O formato do torneio é definido, gerando uma tabela de 3 rodadas (fixas) ou 7 rodadas (rotativas).
3. Os placares de cada confronto são inseridos e validados rodada por rodada.
4. A tabela classificatória calcula os resultados em tempo real.
5. O botão de reset limpa integralmente a memória do campeonato para novas execuções.

## Requisitos de Sistema

* Servidor Web (Apache)
* PHP
* Permissão de escrita na pasta do projeto para manipulação dos arquivos JSON



Vídeo disponível no Youtube: https://youtu.be/R_TlK9mCMmU?si=hHvHVVjOqK3-maJI