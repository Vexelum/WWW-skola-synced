<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <style>
        body {
            background-color: cadetblue;
            color: white;
        }
        .skript {
            font-size: 24px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <h1>úvod do PHP</h1>
    <p>PHP je skriptovací jazyk zpracovávaný na straně serveru.</p>
    <?php 
        echo "Ahoj světe :-)";
    ?>
    <h2>Komentáře v PHP</h2>
    <p>Umožnují do kódu přidávat poznámky nebo k dočasnému zneplatnění kódu.</p>
    <?php
        echo "Dnes je pátek"; //příkaz echo slouží k vypsání hodnoty
        //echo dnes je pátek;
        /* komentar
        trva
        až 
        dokud
        ho neukončíme
        */
        echo "tady už není komentář";
    ?>
    <h2>Využití příkazů HTML uvnitř obsahu PHP skriptu</h2>
    <p>Občas potřebujeme abychom dokázali nějakou vlastnost jazyka HTML nastavit jen určité konkrétní části scriptu</p>
    <h3>Roztržení scriptu</h3>
    <p>Jedná se o techniku při které se kód PHP přeruší zapíše se požadované HTML a následně se v kódu pokračuje</p>
    <p>přiklad:</p>
    <?php
        echo "Jezděte";
    ?>
    <span class="skript">
        <?php
            echo "velmi";
        ?>
    </span>
    <?php
        echo "opatrně!";
    ?>
    <h3>2. zabalení příkazu HTML do příkazu pro výpis (ECHO)</h3>
    <p>Při této technice se HTML zabalí do příkazu jazyka PHP a využije se toho, že se ze serveru vrátí pouze výsledná hodnota. (tato hodnota je pro prohlíže snadno interpretovaná)</p>
    <?php
        echo "Jezděte";
        echo "<span class='skript'>";
        echo "velmi";
        echo "opatrně!";
    ?>
</body>
</html>