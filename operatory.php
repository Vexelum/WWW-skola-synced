<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operátory</title>
    <style>
        .dulezite
        {
            border: 2px solid gold;
            background-color: bisque;


        }
        h1, h2
        {
            color: teal;
            text-align: center;


        }
    </style>
</head>
<body>
    <h1>Operátory</h1>
    <p class="dulezite">
        jsou specialni symboly, které provadí operaci s jednou nebo více hodnotami. Můžeme je dělit mapříklad podle počtu operandů (unární, binární, tenární) nebo podle druhu (arimetrické, logické, pro porovnání,...)
    </p>
    <h2>Operátory, které se jinam nepodarilo zaradit...</h2>
    <p>Operátor prirazeni: slouží k prirazeni hodnoty k nejakemu objektu a zapisuje se pomoci symbolu =</p>
    <?php
        $text = "dnes je středa";
        $dny = ["pondělí", "úterý", "středa", "čtvrtek"];
        $cislo = 42;
    ?>
    <p class="dulezite">
        <b>řetězcoví operátor:</b> slouží ke spojování řetězců dohromady. Zapisuje se pomocí symbolu "."
    </p>
    <?php
        echo $text." 11.11.2026";
        $text2 = $text.$cislo;
        echo "<br>".$text2;
    ?>
    <h2>Arimetrické Operátory</h2>
    <p class="dulezite">
        Používají se k zápisu jednotných arimetrických operací. jedná se o binárí operátory pracující se dvěma operatory
    </p>
    <?php
    //definice proměnných
        $a = 42;
        $b = 8;
        $c = -5;


        //vypiste vypocet souctu $a a $b
        echo $a + $b;
        echo "<hr>";
        //vypiste obsah prommené soucet, ktera obsahuje soucet hodnot $a a $b
        $soucet = $a + $b;
        echo $soucet;
        echo"<hr>";
        //hodnotu prommene $a snizte o 2 a vypiste ji (pouzijte standartni i zkraceny zapis):
        $a = $a -2;
        echo $a;
        echo "<hr>";
        $a -= 2;
        echo $a;
        echo "<hr>";
        //vypiste výsledek podílu funkcí $a a $c:
        echo $a / $c;
        echo "<hr>";
        //třetí mocnina promměné $b
        echo $b ** 3;
        echo "<br>";
        //existuje i funkce pow(základ, mocnitel)
        echo pow($b, 3);
        echo "<hr>";
        //Vypocitejte druhou odmocninu z cisla 169
        echo 169 ** 0.5;
        echo "<br>";
        echo 169 ** (1/2);
        echo "<br>";
        echo sqrt(169);
        echo "<hr>";
        //kolik je 1/3 součtu promennych $a a $c (vyreste v jednom vyrazu)
        echo ($a + $c) / 3;
        echo "<br>";
        echo (1/3) * ($a + $c);
        echo "<hr>";
        //kolik je modulo pri deleni $a promennou $b
        echo $a % $b;
        echo "<hr>";
        //zjistete jestli je cislo 35455176 dělitelné 3, 4 nebo 7?
        $d = 35455176;
        echo $d % 3;
        echo "<br>";
        echo $d % 4;
        echo "<br>";
        echo $d % 7;
        echo "<hr>";
        //Ověřte jestli je vaše rodné číslo pravé
        $rc = "";
        echo $rc % 11;
    
    ?>
</body>
</html>
