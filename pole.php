<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        h1, h2, h3 {
            color: teal;
            text-align: center;
            text-decoration: underline;
        }
    </style>
    <meta charset="UTF-8">
    <title>Pole</title>
</head>
<body>
    <h1>Pole - Array</h1>
    <p>
        Pole je datová struktura, která sdružuje daný konečný počet prvků.
    </p>
    <p>
        Pole je vlastně proměnná, která může obsahovat více hodnot.
    </p>
    <p>
        Těmto hodnotám se říká prvky a poloha každého prvku v poli je jednoznačně určena pomocí indexu.
    </p>
    <p>
        Indexace prvků je nejčastěji číselná a začína od nuly.
    </p>
    <p>
        Každý prvek je potom jednoznačne urřen pomocí indexu a hodnoty.
    </p>
    <h2>Vytvoření pole</h2>
    <?php
        // Najednou:
        // $nazev_pole = array("prvek1", "prvek2", "prvek3",....);
        $jmena = array("Hildegarda", "Brunhilda", "Gertruda", "Vilhelmína", "Jenovéfa");
        //V novějších verzích PHP lze udělat zjednodušeně:
        $cisla = [1,5,15,"dvacet dva", NULL, 42];
        // Po prvcích:
        // $nazev_pole[index] - hodnota;
        $hmyz[0] = "včela";
        $hmyz[1] = "vosa";
        $hmyz[2] = "čmelák";
        $hmyz[3] = "sršeň";
    ?>
    <h2>Výpis pole</h2>
    <?php
        //co nefunguje:
        //echo $hmyz; //dozvíte se pouze typ objektu
        echo "<br>";
        //tímto způsobem jste schopni vypsat pouze konkrétní prvek
        echo $hmyz[1];
        //pro vypsání celého pole používáme příkaz print_r()
        //print_r($nazev_pole);
        print_r($jmena);
        //pomocí příkazu jazyka html <pre></pre> můžete pole vypsat přehledněji
        echo "<pre>";
        print_r($jmena);
        echo "</pre>";

        //počet prvků pole:
        //count($nazev_pole);
        echo "Počet prvků pole je: "  . count ($jmena);
    ?>
    <h2>Práce s prvky pole</h2>
    <?php
        //Přidání prvku
        $jmena[7] = "Filomena";
        $jmena[6] = "Xenie";
        echo "<pre>";
        print_r($jmena);
        echo "</pre>";
        echo "Počet prvků pole je: "  . count ($jmena);
        echo "<hr>";
        //Přidání prvku na konec pole:
        $jmena[] = "Siegfrída";
        echo "<pre>";
        print_r($jmena);
        echo "</pre>";
        echo "Počet prvků pole je: "  . count ($jmena);
        echo "<hr>";

        //Změna hodnoty prvku (opětovné definování)
        $jmena[7] = "Filoména";

        //odebrání prvku
        //unset($nazev_pole[INDEX]);
        unset($jmena[6]);
        echo "<pre>";
        print_r($jmena);
        echo "</pre>";
        echo "Počet prvků pole je: "  . count ($jmena);
        echo "<hr>";
    ?>
    <h2>Řazení prvků</h2>
    <p>Prvky v poli můžeme řadit buď podle indexu nebo podle hodnoty prvku</p>
    <?php
        $jmena[5] = "Lukrecie";
        echo "<pre>";
        print_r($jmena);
        echo "</pre>";
        echo "Počet prvků pole je: "  . count ($jmena);
        echo "<hr>";
        //podle indexu, můžeme vzestupně nebo sestupně
        //Použijeme FCI ksort($nazev_pole); pro vzestupné a ksort ($nazev_pole); pro sestupné řazení
        ksort($jmena);
        echo "<pre>";
        print_r($jmena);
        echo "</pre>";
        echo "Počet prvků pole je: "  . count ($jmena);
        echo "<hr>";

        krsort($jmena);
        echo "<pre>";
        print_r($jmena);
        echo "</pre>";
        echo "Počet prvků pole je: "  . count ($jmena);
        echo "<hr>";
        //podle hodnoty, můžeme vzestupně nebo sestupně
        //použijeme fci asort($nazev_pole); pro vzestupné a arsort($nazev_pole); pro sestupné řazení)
    ?>
    <h2>Jak funguje asociativní pole</h2>
    <p>je to takové pole které misto indexu pouziva klic (klic je textovy retezec, ktery clovkeu unsadni orientaci v poli)</p>
    <?php
        $kraje = array("Praha", "Brno", "České budějovice", "Liberec", "Plzeň");
        $kraje = array(
            "A" => "Praha",
            "B" => "Brno",
            "C" => "České budějovice",
            "L" => "Liberec",
            "P" => "Plzeň"
        );
        echo "<pre>";
        print_r($kraje);
        echo "</pre>";
        echo "Počet prvků pole je: "  . count ($kraje);
        echo "<hr>";
    ?>
    <h2>Převod dat mezi polem a proměnnou</h2>
    <?php
        //převod pole do retezce (Pouyiva se pro přehlednější vypsání hodnot uživateli)
        // implode("Oddělovač", $nazev_pole);
        $druhy_hmyzu = implode(" | ", $hmyz);
        echo "Druhy hmyzu na sledovaném území jsou: " . $druhy_hmyzu.".";
        //Převod řetězce na pole: (prevedeni dat s nevhodnou datovou strukturou na data lepe strojově zpracovatelna)
        //explode("odelovac pouzity v datech" ,$promnenna);
        //pomoci AI si nechte vytvořit seznam cca 20 pojmů na vámi zvolené téma, která budou oddělená vámi zvoleným oddělovačem
        $pocitace ="Procesor | Grafická karta | Operační paměť | Základní deska | Pevný disk | SSD | Napájecí zdroj | Chlazení | Operační systém | BIOS | USB | Ethernet | Wi-Fi | Monitor | Klávesnice | Myš | Síťová karta | IP adresa | Router | Firewall";
        $pocitace2 = explode(" | ", $pocitace);
        asort($pocitace2);
        echo "<pre>";
        print_r($pocitace2);
        echo "</pre>";
        echo "Počet prvků pole je: "  . count ($pocitace2);
        echo "<hr>";
    ?>
    <h2>Vícerozměrné pole</h2>
    <p>To je takové pole jehož každý prvek je opět polem.</p>
    <?php
        $lide = array(
            array("Jan", "Novák", 28, "Praha"),
            array("Petr", "Svoboda", 35, "Brno"),
            array("Jana", "Kovářová", 27, "Liberec"),
        );
        echo "<pre>";
        print_r($lide);
        echo "</pre>";
        //vzhledem k nižší složitosti struktury často používáme pole asociativní:
        $uzivatele = [
            ["Jmeno" => "Jan", "prijmeni" => "Novák", "vek" => 28, "mesto" => "Praha"],
            ["Jmeno" => "Petr", "prijmeni" => "Svoboda", "vek" => 35, "mesto" => "Brno"],
            ["Jmeno" => "Jana", "prijmeni" => "Kovářová", "vek" => 27, "mesto" => "Liberec"],
        ];
        echo "<pre>";
        print_r($uzivatele);
        echo "</pre>";

        //ukazka operací s vícerozměrným polem:

        //přidejte na konec pole uživatele Jakun Horák, 28, Brno
        $uzivatele[] = ["jmeno" => "Jakub", "vek" => "28", "prijmeni" => "Horák", "mesto" => "Brno"];
        echo "<pre>";
        print_r($uzivatele);
        echo "</pre>";

        //změnte věk uživatele Lucie na 35
        $uzivatele[1]["vek"] = 35;
        echo "<pre>";
        print_r($uzivatele);
        echo "</pre>";
        
        //Vypiste pouze krestní jména uživatelů:
        $krestni_jmena = array_column($uzivatele, "jmeno");
        echo "<pre>";
        print_r($krestni_jmena);
        echo "</pre>";
?>
</body>
</html>