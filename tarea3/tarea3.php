<?php


//Bubble Sort

function bubbleSort($list){
    $sizeOfList = count($list);

    for($i = 0;$i < $sizeOfList; $i++){
        for($j = 0; $j < $sizeOfList - $i -1; $j++){
            if( $list[$j] < $list[$j + 1]){
                $temporalBox = $list[$j];
                $list[$j] = $list[$j + 1];
                $list[$j + 1] = $temporalBox;
            }
        }
    }
    return $list;
}

$numbersDisordered = [5,3,8,6,2,9];

print_r ($numbersDisordered);
$numbersOrdered = bubbleSort($numbersDisordered);

print_r ($numbersOrdered);







//Merge Sort

function mergeSort($list){
    $lists = array_map(function($valor){
        return [$valor];},$list);
    while(count($lists) > 1){
        $newLists = [];
        
        for($i=0; $i < count($lists); $i += 2) {
            if($i + 1 < count($lists)){
                $combined = merge($lists[$i], $lists[$i + 1]);
                $newLists[] = $combined;
            }else{
                $newLists[] = $lists[$i];
            }

        }
        $lists = $newLists;
    }
    return $lists[0];

}


function merge($left,$rigth){
    $results = [];

    while(count($left) > 0 && count($rigth) > 0){
        if($left[0] <= $rigth[0]){
            $results[] = array_shift($left);
        }else{
            $results[] = array_shift($rigth);
        }
    }
    return array_merge($results, $left, $rigth);
}



$numeros = [12,9,5,7,6,3,1,4];
print_r($numeros);
$numerosOrdenados = mergeSort($numeros);
print_r($numerosOrdenados);


//Insertion Sort


function insertionSort($numeros) {
    $n = count($numeros);

    print_r($numeros);

    for ($i = 1; $i < $n; $i++) {
        $actual = $numeros[$i];
        $j = $i - 1;


        // Movemos los mayores a las derecha
        while ($j >= 0 && $numeros[$j] > $actual) {
            echo "  - $numeros[$j] > $actual → moviendo $numeros[$j] a la derecha\n";
            $numeros[$j + 1] = $numeros[$j];
            $j--;
        }

        // Insertamos el elemento actual en la posición correcta
        $numeros[$j + 1] = $actual;

    }

    return $numeros;
}

//Lista de prueba
$numeros = [3,2,1];


$ordenados = insertionSort($numeros);
print_r($ordenados);









    


?>