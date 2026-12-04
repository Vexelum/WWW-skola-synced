<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cvičení</title>
    <style>
        .barva {
            color: red;
            font-size: 22px;
            font-family: 'Courier New', Courier, monospace;
        }
        .ramecek {
            border-color: red;
            border-style: solid;
        }

    </style>
</head>
<body>
    <?php 
    $tajemnstvi = "Toto je tajemství.";
    $stastnecislo = 7;
    echo "Hodnotu proměnné \$tajemnstvi je: . <span class=\"ramecek\">$tajemnstvi</span>";
    echo "<br>";
    echo "Hodnotu proměnné \$stastnecislo je: . <span class=\"barva\">$stastnecislo</span>";
    ?>
</body>
</html>
