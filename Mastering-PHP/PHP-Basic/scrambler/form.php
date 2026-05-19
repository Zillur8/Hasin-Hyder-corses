<?php
    // include_once "form-function.php";
    // $fruits = ['Mango', 'Apple', 'banana','Orenge','Pinapple'];
    if(isset($_FILES['photofile'])){
        $totalFile = count($_FILES['photofile']['name']);
        for($i=0; $i<$totalFile; $i++){
            $target = "/var/www/html/Hasin-Hayder-Course/Mastering-PHP/PHP-Basic/submitfiles/" 
              . basename($_FILES['photofile']['name'][$i]);
            move_uploaded_file($_FILES['photofile']['tmp_name'][$i], $target);

        }
    }

 
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    

    <div class="container">
        <pre>
            <p>
          
                <?php

                    print_r($_POST);
                    print_r($_FILES);
                    // $sfruits = $_POST['fname'];
                    // if(count($sfruits)> 0){
                        // echo "You have selected:".join(", ", $sfruits);
                    // }
                ?>
                
            </p>
        </pre>
        <div class="row">
            <div class="column column-60 column-offset-20">
                <!-- <form action="" method="post">
                    <select style="height:200px;" name="fname[]" id="fruitName" multiple>
                        <option value="">Select A Fruits</option>
                        <?php 
                        // optionFruits($fruits); ?>
                    </select>
                    <button type="submit">Submit</button>
                </form> -->

                <form method="post" enctype="multipart/form-data">
                    <label for="user">Name:</label>
                    <input type="text" id="user" name="username"><br>
                    <label for="file">Photo</label>
                    <input type="file" id="file" name="photofile[]">
                    <input type="file" id="file" name="photofile[]">
                    <input type="file" id="file" name="photofile[]">
                    <button type="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>