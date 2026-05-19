<?php

// function recursiveN($i, $z){

//     if($i > $z){
//         return;
//     }
//     echo $i."\n";

//     $i++;

//     recursiveN($i, $z);
// }

// recursiveN(1, 200);


// febonacchi seris

function febonacchiN($n1, $n2, $n4){

    static $n3;
    $n3 = $n3 ?? 1;

    if($n3 > $n4){
        return;
    }
    $n3++;
    echo $n1." ";
    $_temp = $n1 + $n2;
    $n1 = $n2;
    $n2 = $_temp;

    febonacchiN($n1, $n2, $n4);
}

febonacchiN(0,1,25);