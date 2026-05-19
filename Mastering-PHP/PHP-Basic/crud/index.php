<?php
    require_once ('inc/function.php');
    $info = "";
    $task = $_GET['task'] ?? 'report';
    $error = $_GET['error'] ?? '0';
    if('seed' == $task){
        seed();
        $info = "Seeding is complete";
    }

    $fname = '';
    $lname = '';
    $roll = '';
    if(isset($_POST['submit'])){
        $fname = filter_input(INPUT_POST, 'fname', FILTER_SANITIZE_STRING);
        $lname = filter_input(INPUT_POST, 'lname', FILTER_SANITIZE_STRING);
        $roll = filter_input(INPUT_POST, 'roll', FILTER_SANITIZE_STRING);

        if($fname != '' && $lname != '' && $roll != ''){
            $result = dataDisplay($fname, $lname, $roll);
            if($result){
                
                header('location: /crud/index.php?task=report');
            }else{
                $error=1;
            }
        }

        
        
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,300italic,700,700italic">

    <!-- CSS Reset -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.css"><style class="darkreader darkreader--sync" media="screen"></style>

    <!-- Milligram CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/milligram/1.4.1/milligram.css"><style class="darkreader darkreader--sync" media="screen"></style>

    <!-- You should properly set the path from the main file. -->

    <style>
        body{
            margin-top: 30px;
        }
    </style>

    <title>Page HTML</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="column column-60 column-offset-20">
                <h2>Data Scramble</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quaerat commodi nisi at laudantium a temporibus id numquam ab assumenda maiores.</p>
                <?php include_once ('inc/templates/nav.php'); ?>
                <hr/>
                <?php
                    if($info!=''){
                        echo "<p>{$info}</p>";
                    }
                ?>
            </div>
        </div>
        <?php if('1' == $error): ?>
        <div class="row">
            <div class="column column-60 column-offset-20">
                <blockquote>
                    Dublicate Roll Number
                </blockquote>
            </div>
        </div>
        <?php endif; ?>
        <?php if('report' == $task): ?>
        <div class="row">
            <div class="column column-60 column-offset-20">
                <?php generateData(); ?>
            </div>
        </div>
        <?php endif; ?>
        <?php if('add' == $task): ?>
        <div class="row">
            <div class="column column-60 column-offset-20">
                <form action="/crud/index.php?task=add" method="post">
                    <label for="fname">First Name</label>
                    <input type="text" id="fname" name="fname" value="<?php echo $fname; ?>">
                    <label for="lname">Last Name</label>
                    <input type="text" id="lname" name="lname" value="<?php echo $lname; ?>">
                    <label for="roll">Roll</label>
                    <input type="number" id="roll" name="roll" value="<?php echo $roll; ?>">
                    <button type="submit" class="button-primary" name="submit">Save</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>