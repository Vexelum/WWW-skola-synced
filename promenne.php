<html>
<head>
    <meta charset="UTF-8">
    <title>Promenne</title>
    <style>
        h1, h2 {
            color: teal;
            text-align: center;
            text-decoration: underline;
        }
    </style>
    
</head>
<body>
    <h1>Proměnné</h1>
    <p>Proměná je označení pro identifikátor který uchovává určitou informaci během při běhu programu</p>
    <h2>Vypsání proměnné</h2>
    <?php 
        $text = "dnes je středa";
        $cislo1 = 42;
        $test2 = "sedmého října";
        $hodnota = -8;
        
        echo ($text);
        echo "<br>";
        echo $text;
        echo "<br>";
        echo "$text";
        
    ?>
</body>
</html>