<?php
declare(strict_types=1);

require_once __DIR__ . '/validators.php';

function clearScreen(): void {
    if (PHP_OS_FAMILY === 'Windows') {
        system('cls');
    } else {
        system('clear');
    }
}

function prompt(string $message): string {
    echo $message;
    $line = fgets(STDIN);
    if ($line === false) return '';
    return trim($line);
}

function pause(): void {
    echo "\nPressione Enter para continuar...";
    fgets(STDIN);
}

function formatRecord(array $r): string {
    $disp = $r['disponivel'] ? 'SIM' : 'NÃO';
    $preco = number_format((float)$r['preco'], 2, '.', '');
    return "[ID {$r['id']}] {$r['nome']} | qtd: {$r['quantidade']} | preco: {$preco} | disponivel: {$disp}";
}

function findIndexById(array $records, int $id): int {
    foreach ($records as $i => $r) {
        if ((int)$r['id'] === $id) return (int)$i;
    }
    return -1;
}

/**
 * TEMA: Produtos
 * Campos:
 * - nome (string)
 * - quantidade (int)
 * - disponivel (bool)
 * - preco (float)
 */

function createRecord(array &$records, int &$nextId): void {
    echo "\n=== CADASTRAR PRODUTO ===\n";

    while (true) {
        $nome = prompt("Nome: ");
        $err = validateString($nome, 2, 60);
        if ($err === null) break;
        echo "Erro: $err\n";
    }

    while (true) {
        $qtdStr = prompt("Quantidade (int): ");
        [$ok, $qtd, $err] = validateInt($qtdStr, 0, 1000000);
        if ($ok) break;
        echo "Erro: $err\n";
    }

    while (true) {
        $precoStr = prompt("Preço (ex 19.90): ");
        [$ok, $preco, $err] = validateFloat($precoStr, 0.0, 100000000.0);
        if ($ok) break;
        echo "Erro: $err\n";
    }

    while (true) {
        $dispStr = prompt("Disponível? (s/n): ");
        [$ok, $disp, $err] = validateBool($dispStr);
        if ($ok) break;
        echo "Erro: $err\n";
    }

    $records[] = [
        'id'         => $nextId++,
        'nome'       => $nome,
        'quantidade' => $qtd,
        'preco'      => $preco,
        'disponivel' => $disp,
    ];

    echo "Produto cadastrado com sucesso!\n";
}

function listRecords(array $records): void {
    echo "\n=== LISTA DE PRODUTOS (A-Z) ===\n";

    if (count($records) === 0) {
        echo "Nenhum registro cadastrado.\n";
        return;
    }

    usort($records, fn($a, $b) => strcasecmp($a['nome'], $b['nome']));

    foreach ($records as $r) {
        echo formatRecord($r) . "\n";
    }
}

function searchRecords(array $records): void {
    echo "\n=== BUSCAR POR NOME ===\n";

    if (count($records) === 0) {
        echo "Nenhum registro cadastrado.\n";
        return;
    }

    $term = prompt("Digite parte do nome: ");
    if ($term === '') {
        echo "Busca vazia.\n";
        return;
    }

    $found = [];
    foreach ($records as $r) {
        if (stripos($r['nome'], $term) !== false) {
            $found[] = $r;
        }
    }

    if (count($found) === 0) {
        echo "Nenhum resultado para \"$term\".\n";
        return;
    }

    usort($found, fn($a, $b) => strcasecmp($a['nome'], $b['nome']));

    foreach ($found as $r) {
        echo formatRecord($r) . "\n";
    }
}

function editRecord(array &$records): void {
    echo "\n=== EDITAR PRODUTO ===\n";

    if (count($records) === 0) {
        echo "Nenhum registro cadastrado.\n";
        return;
    }

    $idStr = prompt("Digite o ID: ");
    [$ok, $id, $err] = validateInt($idStr, 1, 1000000000);
    if (!$ok) {
        echo "Erro: $err\n";
        return;
    }

    $idx = findIndexById($records, $id);
    if ($idx === -1) {
        echo "ID $id não encontrado.\n";
        return;
    }

    $cur = $records[$idx];
    echo "Atual: " . formatRecord($cur) . "\n";
    echo "(Aperte Enter para manter o valor atual)\n\n";

    while (true) {
        $nome = prompt("Nome [{$cur['nome']}]: ");
        if ($nome === '') { $nome = $cur['nome']; break; }
        $err = validateString($nome, 2, 60);
        if ($err === null) break;
        echo "Erro: $err\n";
    }

    while (true) {
        $qtdStr = prompt("Quantidade [{$cur['quantidade']}]: ");
        if ($qtdStr === '') { $qtd = (int)$cur['quantidade']; break; }
        [$ok, $qtd, $err] = validateInt($qtdStr, 0, 1000000);
        if ($ok) break;
        echo "Erro: $err\n";
    }

    while (true) {
        $precoStr = prompt("Preço [{$cur['preco']}]: ");
        if ($precoStr === '') { $preco = (float)$cur['preco']; break; }
        [$ok, $preco, $err] = validateFloat($precoStr, 0.0, 100000000.0);
        if ($ok) break;
        echo "Erro: $err\n";
    }

    while (true) {
        $dispAtual = $cur['disponivel'] ? 'sim' : 'nao';
        $dispStr = prompt("Disponível (s/n) [$dispAtual]: ");
        if ($dispStr === '') { $disp = (bool)$cur['disponivel']; break; }
        [$ok, $disp, $err] = validateBool($dispStr);
        if ($ok) break;
        echo "Erro: $err\n";
    }

    $records[$idx]['nome']       = $nome;
    $records[$idx]['quantidade'] = $qtd;
    $records[$idx]['preco']      = $preco;
    $records[$idx]['disponivel'] = $disp;

    echo "Registro atualizado!\n";
}

function removeRecord(array &$records): void {
    echo "\n=== REMOVER PRODUTO ===\n";

    if (count($records) === 0) {
        echo "Nenhum registro cadastrado.\n";
        return;
    }

    $idStr = prompt("Digite o ID: ");
    [$ok, $id, $err] = validateInt($idStr, 1, 1000000000);
    if (!$ok) {
        echo "Erro: $err\n";
        return;
    }

    $idx = findIndexById($records, $id);
    if ($idx === -1) {
        echo "ID $id não encontrado.\n";
        return;
    }

    echo "Você vai remover: " . formatRecord($records[$idx]) . "\n";

    while (true) {
        $conf = prompt("Confirma? (s/n): ");
        [$okB, $yes, $errB] = validateBool($conf);
        if ($okB) {
            if ($yes === true) {
                array_splice($records, $idx, 1);
                echo "Removido com sucesso.\n";
            } else {
                echo "Remoção cancelada.\n";
            }
            break;
        }
        echo "Erro: $errB\n";
    }
}

function showStats(array $records): void {
    echo "\n=== ESTATÍSTICAS ===\n";

    $total = count($records);
    echo "Total de produtos: $total\n";

    if ($total === 0) {
        echo "Sem dados para calcular outras estatísticas.\n";
        return;
    }

    $somaQtd = 0;
    $somaPreco = 0.0;
    $disp = 0;

    foreach ($records as $r) {
        $somaQtd += (int)$r['quantidade'];
        $somaPreco += (float)$r['preco'];
        if ($r['disponivel']) $disp++;
    }

    $mediaQtd = $somaQtd / $total;
    $mediaPreco = $somaPreco / $total;

    echo "Quantidade total em estoque: $somaQtd\n";
    echo "Média de quantidade por produto: " . number_format($mediaQtd, 2, '.', '') . "\n";
    echo "Preço médio: " . number_format($mediaPreco, 2, '.', '') . "\n";
    echo "Disponíveis: $disp | Indisponíveis: " . ($total - $disp) . "\n";
}