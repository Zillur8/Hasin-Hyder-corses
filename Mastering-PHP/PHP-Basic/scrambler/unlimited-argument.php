<?php

function unlimitedArugment(int $x=0, int $y=0, int $z=0 , int ...$unlimite): int {
    $result = 0;
    for($i=0; $i<count($unlimite); $i++){
        $result *= $unlimite[$i];
    }
    return $result;
}

echo unlimitedArugment();