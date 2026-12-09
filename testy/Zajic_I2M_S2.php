<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test</title>
</head>
<body>
    <?php
    $predmety = ["Čj", "Mat", "Př", "WWW"];
    print_r($predmety);
    $predmety[] = "AJ";
    $predmety[1] = "CHE";
    krsort($predmety);
    unset($predmety[0]);
    echo "<br>";
    echo "Počet prvků pole " . '$predmety' . " je: " . count($predmety);
    $ostatní = "HDW, ASW, DIM, ANG, ZSV";
    $ostatní = explode(", ", $ostatní);
    echo "<br>";
    print_r($ostatní);
    $lide = [
        "K" => "Karel",
        "P" => "Petr",
        "L" => "Lukáš"
    ];
    ?>
</body>
</html>