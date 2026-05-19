<?php

$yearName = 2000;

/*
1. division by 4 
2. division by 400
3. division by 100
*/

if($yearName % 4 == 0 && $yearName % 400 == 0 && $yearName %100 == 0 ){
    echo "{$yearName} is a lepeyear";
}else{
    echo "{$yearName} is not a lepeyear";
}

echo "\n";

$ternaryOutput = ($yearName % 4 == 0 && $yearName % 400 == 0 && $yearName %100 == 0 ) ? "{$yearName} is a Lepeyear" : "{$yearName} is not a Lepeyear";
echo $ternaryOutput ."\n";



// switch case

switch($yearName){
    case (0 == $yearName % 4):
        switch($yearName){
            case (0 == $yearName % 400):
                switch($yearName){
                    case(0 == $yearName % 100):
                        echo "{$yearName} is a lepeyear";
                        break;
                }
                break;
        }
        break;

    default:
        echo "{$yearName} is not a lepeyear";
}