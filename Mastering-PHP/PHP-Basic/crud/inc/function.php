<?php

define('DB_NAME', '/var/www/html/Hasin-Hayder-Course/Mastering-PHP/PHP-Basic/crud/data/db.txt');
function seed(){
    $data = array(
        array(
            'id' => '1',
            'fname' => 'Rohim',
            'lname' => 'Khan',
            'roll' => '2'
        ), array(
            'id' => '2',
            'fname' => 'Korim',
            'lname' => 'Khan',
            'roll' => '3'
        ), array(
            'id' => '3',
            'fname' => 'Fahim',
            'lname' => 'Khan',
            'roll' => '5'
        ), array(
            'id' => '4',
            'fname' => 'Siraj',
            'lname' => 'Khan',
            'roll' => '1'
        )
    );

    $sirealizeData = serialize($data);
    file_put_contents(DB_NAME, $sirealizeData, LOCK_EX);
}

function generateData(){
    $sirealizeStudent = file_get_contents(DB_NAME); 
    $unsirealizeStudent = unserialize($sirealizeStudent);
    ?>

    <table>
        <tr>
            <td>Name</td>
            <td>Roll</td>
            <td>Action</td>
        </tr>
        <?php
            foreach($unsirealizeStudent as $student){
                ?>
                    <tr>
                        <td><?php printf('%s %s', $student['fname'], $student['lname']); ?></td>
                        <td><?php printf('%s', $student['roll']); ?></td>
                        <td><?php printf('<a href="/crud/index.php?task=edit&id=%s">Edit</a> | <a href="/crud/index.php?task=delete&id=%s">Delete</a>', $student['id'], $student['id']); ?></td>
                    </tr>
                <?php
            }
        ?>
    </table>

    <?php
}


function dataDisplay($fname, $lname, $roll){
    $found = false;
    $sirealizeStudent = file_get_contents(DB_NAME); 
    $unsirealizeStudent = unserialize($sirealizeStudent);
    foreach($unsirealizeStudent as $_student){
        if($_student['roll'] == $roll){
            $found = true;
            break;
        }
    }
    if(!$found){
    $newId = count($unsirealizeStudent) + 1;
    $student = array(
        'id' => $newId,
        'fname' => $fname,
        'lname' => $lname,
        'roll' => $roll
    );

    array_push($unsirealizeStudent, $student);
    $sirealizeData = serialize($unsirealizeStudent);
    file_put_contents(DB_NAME, $sirealizeData, LOCK_EX);
    return true;
    }
    return false;

}