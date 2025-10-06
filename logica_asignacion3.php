<?php
declare(strict_types=1);

/**
 * 4 Ejercicios de Lógica con Estructuras de Datos en PHP (solo consola)
 * - 1: Lista Invertida
 * - 2: Suma de Números Pares
 * - 3: Frecuencia de Caracteres
 * - 4: Pirámide de Asteriscos
 * Ejecutar: php ejercicios_estructuras_cli.php
 */

// =====================================
// FUNCIONES BASE
// =====================================

/** Lee entrada desde la consola */
function leer(string $prompt): string {
    echo $prompt;
    $line = fgets(STDIN);
    return $line === false ? '' : trim($line);
}

/** Convierte un string a arreglo de caracteres (UTF-8 seguro) */
function str_to_chars(string $txt): array {
    if (function_exists('mb_str_split')) {
        return mb_str_split($txt, 1, 'UTF-8');
    }
    $chars = preg_split('//u', $txt, -1, PREG_SPLIT_NO_EMPTY);
    return $chars === false ? [] : $chars;
}

// =====================================
// EJERCICIO 1 – LISTA INVERTIDA
// =====================================
function listaInvertida(array $nums): array {
    return array_values(array_reverse($nums));
}

// =====================================
// EJERCICIO 2 – SUMA DE NÚMEROS PARES
// =====================================
function sumaPares(array $nums): int {
    $suma = 0;
    foreach ($nums as $n) {
        if (is_numeric($n) && ((int)$n % 2 === 0)) {
            $suma += (int)$n;
        }
    }
    return $suma;
}

// =====================================
// EJERCICIO 3 – FRECUENCIA DE CARACTERES
// =====================================
function frecuenciaCaracteres(string $texto, bool $ignorarMayusMinus = false): array {
    if ($ignorarMayusMinus) {
        $texto = mb_strtolower($texto, 'UTF-8');
    }
    $chars = str_to_chars($texto);
    $freq = [];
    foreach ($chars as $ch) {
        if (!isset($freq[$ch])) $freq[$ch] = 0;
        $freq[$ch]++;
    }
    ksort($freq);
    return $freq;
}

// =====================================
// EJERCICIO 4 – PIRÁMIDE DE ASTERISCOS
// =====================================
function piramideAsteriscos(int $h): string {
    if ($h <= 0) return '';
    $salida = "";
    for ($i = 1; $i <= $h; $i++) {
        $espacios = str_repeat(' ', $h - $i);
        $asteriscos = str_repeat('*', 2 * $i - 1);
        $salida .= $espacios . $asteriscos . PHP_EOL;
    }
    return $salida;
}

// =====================================
// MENÚ INTERACTIVO
// =====================================
function menu() {
    echo "=================================\n";
    echo "  4 EJERCICIOS DE LÓGICA EN PHP  \n";
    echo "=================================\n";
    echo "1) Lista Invertida\n";
    echo "2) Suma de Números Pares\n";
    echo "3) Frecuencia de Caracteres\n";
    echo "4) Pirámide de Asteriscos\n";
    echo "5) Salir\n";
    echo "=================================\n";

    while (true) {
        $op = leer("Selecciona una opción (1-5): ");

        switch ($op) {
            case '1':
                $entrada = leer("Ingresa números separados por coma (ej: 1,2,3,4): ");
                $nums = array_map('trim', explode(',', $entrada));
                $invertido = listaInvertida($nums);
                echo "Lista invertida: [" . implode(', ', $invertido) . "]\n";
                break;

            case '2':
                $entrada = leer("Ingresa números separados por coma: ");
                $nums = array_map('trim', explode(',', $entrada));
                $suma = sumaPares($nums);
                echo "Suma de números pares: {$suma}\n";
                break;

            case '3':
                $texto = leer("Ingresa una cadena de texto: ");
                $ign = strtolower(leer("¿Ignorar mayúsculas/minúsculas? (s/n): ")) === 's';
                $frecuencia = frecuenciaCaracteres($texto, $ign);
                echo "Frecuencia de caracteres:\n";
                foreach ($frecuencia as $char => $count) {
                    echo "  '{$char}' => {$count}\n";
                }
                break;

            case '4':
                $altura = (int) leer("Ingresa la altura de la pirámide: ");
                echo piramideAsteriscos($altura);
                break;

            case '5':
            case 'q':
            case 'Q':
                echo "¡Hasta luego!\n";
                exit;

            default:
                echo "Opción no válida.\n";
        }

        echo "---------------------------------\n";
    }
}

// =====================================
// EJECUCIÓN PRINCIPAL
// =====================================
if (php_sapi_name() !== 'cli') {
    echo "Este archivo se debe ejecutar desde la consola (CLI).\n";
    exit(1);
}

menu();
