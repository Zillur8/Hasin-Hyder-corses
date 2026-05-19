<?php

$filepath = "/var/www/html/Hasin-Hayder-Course/Mastering-PHP/PHP-Basic/file/f02.txt";

$students = array(
    array(
        'fname'=>'Rofik',
        'lname'=>'Ahmed','
        age' =>32,
        'class'=> 2,
        'roll'=>30
    ),
    array(
        'fname'=>'Rofik',
        'lname'=>'Ahmed','
        age' =>32,
        'class'=> 2,
        'roll'=>30
    ),
    array(
        'fname'=>'Rofik',
        'lname'=>'Ahmed','
        age' =>32,
        'class'=> 2,
        'roll'=>30
    )
);

            /*$fp = fopen($filepath, "w");
            foreach($student as $students){
                $fc = sprintf("%s,%s,%s,%s,%s\n", $students['fname'],$students['lname'],$students['age'], $students['class'], $students['roll']);
                fwrite($fp, $fc);
            }
            fclose($fp);*/
            
   /* $fp = fopen($filepath, "r");

while($data = fgets($fp)){
    $student = explode(",", $data );
    printf("Name: %s %s\nAge: %s\nClass: %s\nRoll: %s\n\n", $student[0],$student[1],$student[2],$student[3], $student[4]);
 }
 fclose($fp);
*/
/*$data = file($filepath);
unset($data[1]);
print_r($data);*/


/*$data = serialize($students);
file_put_contents($filepath,$data);*/


/*$data = file_get_contents($filepath);

$decode = unserialize($data);

unset($decode[2]);
print_r($decode);

$data = serialize($decode);
file_put_contents($filepath, $data, LOCK_EX);*/

/*$fileEncode = json_encode($students);
file_put_contents($filepath, $fileEncode, LOCK_EX);*/

$data = file_get_contents($filepath);
$decode = json_decode($data);
print_r($decode);
