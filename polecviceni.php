<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pole cviceni</title>
    <style>

    </style>
</head>
<body>
    <?php
    $predmety[1] = "cestina";
    $predmety[2] = "chemie";
    $predmety[3] = "fyzika";
    $predmety[4] = "telocvik";
    print_r($predmety);
    echo "<br>";
    $predmety[] = "informatika";
    $predmety[2] = "CHE";
    print_r($predmety);
    echo "<br>";
    asort($predmety);
    print_r($predmety);
    echo "<br>";
    unset($predmety[4]);
    print_r($predmety);
    echo "<br>";
    echo "Pocet prvku: " . '$predmety' . " je: " . count($predmety);
    $dny = "pondělí | úterý | středa | čtvrtek | pátek";
    $dny = explode(" | ", $dny);
    echo "<br>";
    print_r($dny);
    ?>
</body>
</html>