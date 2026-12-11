<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Větvení switch</title>
    <style>
        h1,h2 {
            text-align: center;
            color: teal;

            .dulezite{
                font-weight: bold;
                color: red;
            };
        }
    </style>
</head>
<body>
    <h1>
        větvení programu
    </h1>
    <h2>
        Větvení switch
    </h2>
    <p>Jedná se o speciální způsob větvení, který se používá v situacíc, kdy je potřeba provnat hodnotu proměnné s několika možnostmi. Omezení spočívá v tom, že nedokáže pracovatt s více proměnnými.</p>
    <?php
        /*
        Syntaxe větvení switch:
            {
            case 'hodnota1'
                //blok kódu který se spustí pokud je  hodnota promměné hodna hodnotě 1
                break;

            case 'hodnota2':
                //blok kódu který se spustí pokud je  hodnota promměné hodna hodnotě 2
            
            default:
                //blok kódu který se spustí pokud hodnota proměnné není rova žádné proměnné z předchozích hodnot
            }
            - může obsahovat libovolný počet větví case
            - každá větev case musí být ukončena příkazem break
            - větev default je nepovinná, může být použita jen jednou, musí být zapsána jako poslední, nesmí obsahovat žádnou podmínku
        */
        //pomocí větvení switch rozhodněte jestli je obsah proměnné $volba ANO,NE,NEVÍM. Hodnotu proměnné vypište a připište k ní, že se jedná o testovací hlasování. V případě jiné hodnoty vypište že se jedná o neplatnou volbu
        //Vyřeše problém toho že naše větvení dokáže pracovat jen s malými písmeny.

        /*
        Poznámka:
        Převod řetězců z malých písmen na velká a obráceně:
        -na malá písmena: strtolower (string to lower)
                strtolower($promenna);
        -na velká písmena strtoupper();
        -první velké písmeno: ucfirst();
        */
        $volba = ""; //Možnosti: ano, ne, nevím
        strtolower($volba);
        switch ($volba) 
        {
            case "ano":
                echo "<span class='dulezite'>Vaše volba je $volba</span>";
                echo "<br> Jedná se o testovací hlasování";
                break;

            case "ne":
                echo "<span class='dulezite'>Vaše volba je $volba</span>";
                echo "<br> Jedná se o testovací hlasování";
                break;

            case "nevím":
                echo "<span class='dulezite'>Vaše volba je $volba</span>";
                echo "<br> Jedná se o testovací hlasování";
                break;

            default:
                echo "<span class='dulezite'>Neplatná volba</span>";
        };
        $prijmení = "zajic";
        $prijmení = ucfirst($prijmení);
    ?>
</body>
</html>