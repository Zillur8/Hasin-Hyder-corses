<?php

function displayKey($key){
    printf(" value = '%s' ", $key);
    
    
}


function scrumbleData($currentData, $key){
    $oreginalKey  = "abcdefghijklmnopqrstuvwxyz1234567890";
    $data = '';
    $length = strlen($currentData);
    for($i=0; $i<$length; $i++){
        $currentChar = $currentData[$i];
        $position = strpos($oreginalKey, $currentChar);
        if($position !== false){
            $data .= $key[$position];
        }else{
            $data .= $currentChar;
        }
    }

    return $data;
}


function decodeData($currentData, $key){
    $oreginalKey  = "abcdefghijklmnopqrstuvwxyz1234567890";
    $data = '';
    $length = strlen($currentData);
    for($i=0; $i<$length; $i++){
        $currentChar = $currentData[$i];
        $position = strpos($key, $currentChar);
        if($position !== false){
            $data .= $oreginalKey[$position];
        }else{
            $data .= $currentChar;
        }
    }

    return $data;
}