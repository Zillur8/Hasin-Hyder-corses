<?php
$strname = "Hello World,World is now inoviated";
        // $strarray = explode('l', $strname);
        // $countArray = count($strarray);
        // print_r($strarray);
        // // $strlength = strlen($strname);
        // for($i=0; $i<$countArray; $i++){
        //     // echo $strname[$i * -1];
        //     // $newarray =  
        //     echo strrev($strarray[$i])." ";
        //     // echo $i;
        //     }

    //    $splitString = str_split($strname);
    //    $string = implode("", $splitString);
    //    print_r($string);
    //    $strcount = count($splitString);
    
    //    for($i=0; $i<=$strcount; $i++){
    //     $letter = $splitString[$i];
    //     $substrcount = substr_count($string, $letter);
    //     echo " $letter count is $substrcount \n";
        
    //     }
        
        // $countValue = array_count_values($splitString);
        // print_r($countValue);
    //    $countKey = key_exists('l', $splitString);
    //    print_r($strcount);

foreach (count_chars($strname, 1) as $i => $val){
 echo "There were $val instance(s) of \"" , chr($i) , "\" in the string.\n";
}



// $data = "Two Ts and one F.";

// foreach (count_chars($data, 1) as $i => $val) {
//    echo "There were $val instance(s) of \"" , chr($i) , "\" in the string.\n";
// }
// ?>