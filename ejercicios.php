<?php


/* ==========================================================
   PROBLEMA 1: Serie Fibonacci
   ========================================================== */
/**
 * Funcion que genera los primeros n terminos de la serie Fibonaccii
 * La serie comienza con 0 y 1  y cada termino subsiguiente es la suma de los dos anteriores
 *
 * @param int $n - numero de terminos a generar
 * @return array - lista con la serie Fibonacci
 */
function generarFibonacci($n) {
    $serie = [];

    // Caso base: si n es 0  devolver arreglo vacio
    if ($n <= 0) {
        return $serie;
    }

    // Primer termino
    $serie[] = 0;

    // Segundo termino (solo si n > 1)
    if ($n > 1) {
        $serie[] = 1;
    }

    // Generamos los siguientes terminos hasta n
    for ($i = 2; $i < $n; $i++) {
        $serie[] = $serie[$i - 1] + $serie[$i - 2];
    }

    return $serie;
}

echo "Serie Fibonacci (10 términos): \n";
print_r(generarFibonacci(10));
echo "\n\n";


/* ==========================================================
   PROBLEMA 2: Numeros Primos
   ========================================================== */
/**
 * Funcion que determina si un numero es primo
 * Un numero primo es divisible solo entre 1 y el mismo
 *
 * @param int $num - numero a evaluar
 * @return bool - true si es primo y false si no
 */
function esPrimo($num) {
    // Los numeros menores a 2 no son primos
    if ($num < 2) {
        return false;
    }

    // Verificamos divisores desde 2 hasta la raiz cuadrada del numero
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i === 0) {
            return false;
        }
    }

    return true;
}

echo "¿El numero 7 es primo?: " . (esPrimo(7) ? "Si" : "No") . "\n";
echo "¿El numero 10 es primo?: " . (esPrimo(10) ? "Si" : "No") . "\n\n";


/* ==========================================================
   PROBLEMA 3: Palindromos
   ========================================================== */
/**
 * Funcion que determina si una cadena de texto es un palindromo
 * Se ignoran mayusculas, minusculas y espacios
 *
 * @param string $texto cadena a evaluar
 * @return bool - true si es palindromo y false si no lo es
 */
function esPalindromo($texto) {
    // Convertimos a minusculas y eliminamos los espacios
    $texto = strtolower(str_replace(' ', '', $texto));

    // Invertimos el texto
    $invertido = strrev($texto);

    // Comparamos
    return $texto === $invertido;
}


echo "¿'Anita lava la tina' es palíndromo?: " . (esPalindromo("Anita lava la tina") ? "Sí" : "No") . "\n";
echo "¿'Hola Mundo' es palíndromo?: " . (esPalindromo("Hola Mundo") ? "Sí" : "No") . "\n";

?>
