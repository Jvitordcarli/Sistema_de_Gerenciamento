<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/validators.php';

$records = [];   // array de arrays associativos
$nextId  = 1;    // ID único automático

while (true) {
    clearScreen();

    echo "===============================\n";
    echo "Sistema de Gerenciamento\n";
    echo "===============================\n";
    echo "1- Cadastrar\n";
    echo "2- Listar\n";
    echo "3- Buscar por nome\n";
    echo "4- Editar\n";
    echo "5- Remover\n";
    echo "6- Estatísticas\n";
    echo "0- Sair\n";
    echo "===============================\n";

    $choice = prompt("Escolha uma opção: ");

    switch ($choice) {
        case "1":
            createRecord($records, $nextId);
            pause();
            break;

        case "2":
            listRecords($records);
            pause();
            break;

        case "3":
            searchRecords($records);
            pause();
            break;

        case "4":
            editRecord($records);
            pause();
            break;

        case "5":
            removeRecord($records);
            pause();
            break;

        case "6":
            showStats($records);
            pause();
            break;

        case "0":
            echo "Saindo...\n";
            exit(0);

        default:
            echo "Opção inválida.\n";
            pause();
            break;
    }
}