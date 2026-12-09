<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Větvení programu</title>
</head>
<body>
    <h1>Větvení Programu</h1>
    <p>Větvení programu je zpusob, jakym program rozhoduje, jaka cast kodu ma byt spustena dle urcitych podminek</p>
    <h2>Větvení typu IF...ELSE</h2>
    <p>Jedná se o univerzální způsob větvení, který lze použít v každé situaci. Podmínka se vyhodnotí a podle toho se spustí příslušný blok toků</p>
    <?php
        //obecná syntaxe větvení typu IF...ELSE
        /*
            if(podmínka)
                {
                    //blok kódu, který se spustí, pokdu je podmínka splněna
                }
           
            - část větvení IF() může existovat samostatně
            - větev IF() musí být zapsána vždy jako první
            - jedno větvení může obsahovat jen jedno IF()
        */
       
        //příklad větvení typu IF...ELSE: rozhodněte, jestli je hodnota proměnné $cislo větší než 0. Pokud ano, vypiste 'císlo je kladné' a vypište hodnotu $cislo
        $cislo = 3;
        if ($cislo > 0)
            {
                echo "Hodnota promenne ". '$cislo'. " je: ". $cislo;
                echo "<br><span class = 'dulezite'>cislo je kladne</span>";
            }
       
        elseif ($cislo == 0)
        {
                echo "<span class = 'dulezite'>cislo je nula</span>";
        }    


        /*
            {
                //blok kodu, ktery se spusti, pokud podminka neni splnena
            }


            - vetev ELSE je nepovinna, ale pokud je pouzita, musi byt zapsana vzdy jako posledni
            - vetev ELSE nesmi obsahovat zadnou podminku, protože se provede vzdy, pokud neni splnena některá z předchozích podmínek
            . každé větvení může obsahovat jen jednu větev ELSE
        */
        else {
            echo "Hodnota promenne ". '$cislo'. " je: ". $cislo;
            echo "<br><span class = 'dulezite'>cislo není kladné</span>";
        }


        /*
            - pokud je potreba rozlisit vice nez 2 moznosti jde pouzit moznost ELSEIF, ktera se provede, pokud není splněna předchozí podmínka a je splněna podminka ELSEIF
            - vetev ELSEIF je nepovinna, ale pokud je použita, musi byt zapsana vždy mezi vetve IF() a ELSE
            - jedno vetveni muze obsahovat libovolny pocet ELSEIF
        */
        
        /*
            //blok kodu, ktery se spusti pokud je podminka splnena
        */


        /*
            pomoci jednoho vetveni typu else rozhodnete o tom, zda je hodnota promenne $x kladná nebo zápodná nebo lichý nebo sudý. por každou možnost vypište odpovidajici text. např: "hodnota promenne 5x je kladná a sudá." nebo "Hodnota promenne $x je zaporná a lichá" nulu vyreste jako samostatnou vetev
        */
            $x = 5;
        if ($x > 0 AND $x % 2 == 0) {
            echo "Kladné číslo";
        } 
        elseif ($x < 0) {
            echo "Záporné číslo";
        } 
        else {
            echo "Nula";
        }
        echo "<hr>";
        /*
        Pomocí větvení typu IF... ELSE a dalčích větveních zanořených rozhodněte o tom, zda je hodnota proměnné $x kladná nebo záporná nebo lichá nebo sudá. Pro každou možnost vypište odpovídající text. Např: "Hodnota proměnné $x je kladná a sudá." nebo "Hodnota proměnné $x je záporná a lichá." Nulu vyřešte jako samostatnou větev.
        */
        if ($x > 0) {
            $odpoved = "Hodnota proměnné $x je kladná";
        } else {
            $odpoved = "Hodnota proměnné $x je záporná";
        }
        if ($x % 2 == 0) {
            $odpoved .= " a sudá.";
        } else {
            $odpoved .= " a lichá.";
        }
        echo $odpoved;
    ?>    
</body>
</html>

