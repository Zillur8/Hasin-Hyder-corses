<?php

// $n = 58000;

// for($i = $n, $factNumber=1; $i > 0; $i--){
//     $factNumber += $i;
// }

// printf("%d factorial number is %d", $n, $factNumber);


$n = 5;
for($i=0; $i<=10; $i++){
    $res=1;
    for($j=$i; $j>1;$j--){
        $res= $res* $i;
        $n++;
    }
    echo "Factorial {$i} is {$res} \n";
}

echo "Total {$n} number of operation \n";


// $k= 3;
// for($i=0; $i<=10; $i++){
//     $result=1;
//     for($j=$i; $j>1; $j--){
//         $result *= $i;
//         $k++;
//     }
//     echo "Factorial {$i} is {$result} \n";
// }

// echo "Total {$k} number of operation \n";
