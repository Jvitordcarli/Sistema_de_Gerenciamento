<?php
declare(strict_types=1);

function validateString(string $value, int $minLen = 1, int $maxLen = 60): ?string {
    $value = trim($value);
    if ($value === '') return "Campo não pode ficar vazio.";
    if (mb_strlen($value) < $minLen) return "Texto muito curto (mín. $minLen).";
    if (mb_strlen($value) > $maxLen) return "Texto muito longo (máx. $maxLen).";
    return null;
}

function validateInt(string $value, int $min = 0, int $max = 1000000): array {
    $value = trim($value);
    if ($value === '') return [false, 0, "Campo não pode ficar vazio."];

    if (filter_var($value, FILTER_VALIDATE_INT) === false) {
        return [false, 0, "Digite um número inteiro válido."];
    }

    $intVal = (int)$value;
    if ($intVal < $min || $intVal > $max) {
        return [false, 0, "Valor fora do intervalo ($min a $max)."];
    }

    return [true, $intVal, null];
}

function validateFloat(string $value, float $min = 0.0, float $max = 100000000.0): array {
    $value = trim(str_replace(',', '.', $value));
    if ($value === '') return [false, 0.0, "Campo não pode ficar vazio."];

    if (!is_numeric($value)) {
        return [false, 0.0, "Digite um número válido (ex: 19.90)."];
    }

    $floatVal = (float)$value;
    if ($floatVal < $min || $floatVal > $max) {
        return [false, 0.0, "Valor fora do intervalo ($min a $max)."];
    }

    return [true, $floatVal, null];
}

function validateBool(string $value): array {
    $value = trim(mb_strtolower($value));

    $trueValues  = ['s', 'sim', '1', 'true'];
    $falseValues = ['n', 'nao', 'não', '0', 'false'];

    if (in_array($value, $trueValues, true))  return [true, true, null];
    if (in_array($value, $falseValues, true)) return [true, false, null];

    return [false, false, "Digite: s/n, sim/nao, 1/0, true/false."];
}