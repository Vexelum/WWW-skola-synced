<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Větvení match</title>
    <style>
        .dulezite{
            font-size: 18px;
            background-color: orangered;
        }
        .ok{
            font-size: 18px;
            background-color: orangered;
            color: green;
        }
    </style>
</head>
<body>
    <h1>Větvení programu</h1>
    <h2>Větvení MATCH</h2>
    <?php
    /*
        - nové větvení od verze PHP 8.0 
        - toto větvení vrací přímou hodnotu (Lze ji uložit jako hodnotu proměnné a nebo rovnou vypsat pomocí funckce echo)
        - Každá větev může obsahovat jen návratovou hodnotu (nikoliv blok příkazu) a proto funkce nekončí příkazem break
        - v jendé větvi lze vyřešit více hodnot, které od sebe oddělíme čárkou
        - narozdíl od větvení switch se používá striktní porovnání hodnot ("===" místo "==")
        - podmínka na levé straně výrazu nemusí být jen konstanta (narozdíl od switch). Lze tak použí funcki match (true) pro vyhodnocení podmínek a vypsání té, která byla splněna

        Teoretická syntaxe
            match($vyraz)
            {
            podmínka1 => návratová hodnota 1,
            podmínka2 => návratová hodnota 2,
            podmínka3 => návratová hodnota 3,
            default => návratová hodnota pro ostatní situace,

            };
    */
    // Na základě hodnoty $stav vypište uživateli hlášku o stavu načtení stránky. Hodnoty které můžou nastat jsou 200 a 201 což je stránka úspěšně načtea, 404 - stránka nenalezena, 500.501 - Chyba serveru. V případě jiné hodnoty vypište neznámá chyba.

    $stav = 200; //200,201,404,500,501
    echo match($stav)
        {
            200, 201 => "<span class='ok'>Stránka úspěšně načtena</span>",
            404 => "<span class='ok'>Stránka nenalezena</span>",
            500, 501 => "<span class='ok'>Chyba serveru</span>",
            default => "<span class='dulezite'>Neznámá chyba</span>",
        };
    echo "<br>";
    //vypište jaká bude cena vstupenky na akci, když víte že: děti do 6 let neplatí, senioři nad 65 let platí 100 kč, studenti do 26 let, kteří mají isic platí 120kč a běžné stupné stojí o výkendu 250 kč a v pracovní dny 200 kč
    $vek = 3;
    $den = "sobota";
    $isic = TRUE;
    $cena = match(TRUE)
    {
        $vek <= 6 => 0,
        $vek >= 65 => 100,
        $isic and $vek < 26 => 120,
        $den === "sobota", $den === "neděle" => 250,
        default => 200
    };
    echo "<span class='ok'>Cena vstupenky je: $cena kč.</span>";
    ?>
</body>
</html>