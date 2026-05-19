<?php

$numbers = range(0,55);
$random = mt_rand(0,33);

 
$luck= $numbers[$random];

if($luck % 2 == 0){
    echo "head";
}else{
    echo "tail";
}


echo "\n";


shuffle($numbers);
print_r($numbers);

$randomNumber = $numbers[3];
echo $randomNumber;