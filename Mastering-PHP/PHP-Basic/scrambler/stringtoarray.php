<?php   


$name = 'Faruk, Rohim, Korim, Sumon';

$nameArray = explode(', ', $name);
print_r($nameArray);

echo "========= \n";

$jasonString = json_encode($nameArray);

$random = mt_rand(0,3);

print_r($jasonString);

echo "\n ========= \n";

$random = $nameArray[$random];

echo $random;