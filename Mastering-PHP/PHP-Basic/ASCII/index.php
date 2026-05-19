<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASCII</title>
</head>
<body>
    <table>
        <?php 
            for($i=0; $i<=128; $i++){
               
                echo "<tr style='border:1px solid #000;'><td style='border:1px solid #000;'>$i</td><td style='border:1px solid #000; width:50px;'>"?><?php echo chr($i);"</td></tr> \n";
            }
        ?>
    </table>
</body>
</html>

