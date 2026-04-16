<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>




<?php

$li = 1;





$totalLines = 8;

$pattern = [1, 2, 1, 2, 3, 2, 3, 4];

while ($li <= $totalLines) {
    

$starsToPrint = $pattern[$li - 1];
    
    
    $count = 0;
    
    while ($count < $starsToPrint) {
        
    
    echo "*";


        $count++;
    }
    
    echo "<br>"; 


    $li++;




    }


?>





    
</body>
</html>