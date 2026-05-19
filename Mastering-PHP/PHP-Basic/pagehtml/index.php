<?php

    include_once 'function.php';
    $task = "encode";
    if(isset($_GET['task']) && $_GET['task'] != ''){
        $task = $_GET['task'];
    }
    $key  = "abcdefghijklmnopqrstuvwxyz1234567890";
    $oreginal_key  = "abcdefghijklmnopqrstuvwxyz1234567890";
    
    if("key" == $task){
        $oreginal_key = str_split($key);
        shuffle($oreginal_key);
        $key = join('', $oreginal_key);
    }else if(isset($_POST['key']) && $_POST['key'] != ''){
        $key = $_POST['key'];
    }


    $scrumbleData ='';
    if('encode' == $task){
        $data = $_POST['data'] ?? '';
        if( $data != ''){
            $scrumbleData = scrumbleData($data, $key);
        }
    }

    if('decode' == $task){
        $data = $_POST['data'] ?? '';
        if( $data != ''){
            $scrumbleData = decodeData($data, $key);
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
                <p>
                    <a href="/index.php?task=encode">Encode</a>
                    <a href="/index.php?task=decode">Decode</a>
                    <a href="/index.php?task=key">Generate Key</a>
                </p>

            </div>
        </div>
        <div class="row">
            <div class="column column-60 column-offset-20">
                <form action="index.php<?php if('decode' == $task){ echo "?task=decode"; } ?>" method="post">
                    <label for="key">Key</label>
                    <input type="text" name="key" id="key" <?php displayKey($key); ?> >
                    <label for="data">Data</label>
                    <textarea name="data" id="data"><?php if(isset($_POST['data'])){ echo $_POST['data'];} ?></textarea>
                    <label for="result">Result</label>
                    <textarea id="result"><?php echo $scrumbleData; ?></textarea>
                    <button type="submit">Do it for me</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>