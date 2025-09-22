<?php
//Ejercicio 1
//array_reverse()
function invertirLista($array){
    $arraycitoNuevo = [];

    for($i = count($array)-1; $i>= 0; $i--){
        $arraycitoNuevo[] = $array[$i];
    }

    return $arraycitoNuevo;
}

//Ejercicio 2

function sumarParesArray($array){
    $total = 0;

    foreach($array as $numero){
        if($numero % 2 === 0){
            $total += $numero;
        }
    }

    return $total;
}

//Ejercicio 3

function contarFrecuenciaCaracteres($stringParam){
    $frecuenciaCaracter = [];

    //cortar el string en caracteres -> str_split
    $caracteres = str_split($stringParam);
    //print_r($caracteres);

    foreach($caracteres as $caracter){
        //isset() -> DETERMINA EL VALOR EXISTE, SI ESO PASO NOS DA UN TRUE
        if(isset($frecuenciaCaracter[$caracter])){
            $frecuenciaCaracter[$caracter]++;
        }else{
            $frecuenciaCaracter[$caracter] = 1;
        }
    }

    return $frecuenciaCaracter;
}

//Ejercicio 4

function imprimirPiramide(){
    $filas = 5;

    //1er bucle es para la ALTURA
    //por eso empieza en 1 y se repite hasta la cantidad de altura que queremos que tenga
    for($i = 1; $i <= $filas; $i++){
        //2do bucle controla los espacios en blanco antes de dibujar los asteriscos
        for ($espacios = 1; $espacios <= $filas - $i; $espacios++){
            echo " ";
        }

        //3er bucle controlar los asteriscos por fila
        //formula para saber cuantos asteriscos necesitamos en (2 * $i -1)
        for($asteriscos = 1; $asteriscos <= (2 * $i - 1); $asteriscos++){
            echo "*";
        }

        echo "\n";
    }
}

echo "Ejercicio 1: Lista Invertida\n";
print_r(invertirLista([1, 2, 3, 4, 5]));

echo "\nEjercicio 2: Suma de Pares\n";
echo sumarParesArray([1, 2, 3, 4, 5, 6]);

echo "\n\nEjercicio 3: Frecuencia de Caracteres\n";
print_r(contarFrecuenciaCaracteres("Holiwis como andis?"));

echo "\nEjercicio 4: Pirámide\n";
imprimirPiramide();
?>