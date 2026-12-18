<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $pozde = 100;
    $zameskanost = 67;
    $neomluveno = 15;
    if ($neomluveno > 8) {
        echo("Trojka z chování");
    }
    elseif ($pozde >= 10 or $zameskanost >= 100){
        echo("Dvojka z chování");
    }
    else {
        echo("Jednička z chování");
    }

    echo("<br>");
    /*Druhé cvičení*/
    $kodZony = "US";
    $vaha = 7;
    switch ($kodZony) {
        case "CZ":
            echo("Pás jedna");
            break;
        case "SK":
            echo("Pás dvě");
            break;
        case "DE":
        case "AT":
        case "PL":
            echo("Pás tři");
            break;
        case "US":
            if ($vaha <= 5) {
                echo("Pás čtyři");
            } else {
                echo("Pás pět");
            }
            break;
        default:
            echo("Chyba, pás nula");
    }

    ?>
</body>
</html>