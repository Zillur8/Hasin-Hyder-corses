<?php

$numbers = array(1,2,3,4,56,7);

function sum($oldvalue, $newvalue){
    return $oldvalue + $newvalue;

}

$sumvalue = array_reduce($numbers, 'sum');

echo $sumvalue;
// 1+2+3+4+56+7