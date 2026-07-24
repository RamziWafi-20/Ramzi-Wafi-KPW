<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Function</title>
</head>

<body>
<h1>Berlatih Function PHP</h1>

<?php

echo "<h3>Soal No 1 Greetings</h3>";

/*
Soal No 1
Greetings
*/

function greetings($nama)
{
    echo "Halo $nama, Selamat Datang di Jabar Coding Camp!<br>";
}

greetings("Bagas");
greetings("Wahyu");
greetings("Abdul");

echo "<br>";

echo "<h3>Soal No 2 Reverse String</h3>";

/*
Soal No 2
Reverse String
*/

function reverseString($kata)
{
    $hasil = "";

    for ($i = strlen($kata) - 1; $i >= 0; $i--) {
        $hasil .= $kata[$i];
    }

    echo $hasil . "<br>";
}

reverseString("abduh");
reverseString("Bootcamp");
reverseString("We Are JCC Developers");

echo "<br>";

echo "<h3>Soal No 3 Palindrome</h3>";

/*
Soal No 3
Palindrome
*/

function palindrome($kata)
{
    $balik = "";

    for ($i = strlen($kata) - 1; $i >= 0; $i--) {
        $balik .= $kata[$i];
    }

    if ($kata == $balik) {
        echo "true<br>";
    } else {
        echo "false<br>";
    }
}

palindrome("civic");      
palindrome("nababan");    
palindrome("jambaban");   
palindrome("racecar");    

echo "<br>";

echo "<h3>Soal No 4 Tentukan Nilai</h3>";

/*
Soal No 4
Tentukan Nilai
*/

function tentukan_nilai($nilai)
{
    if ($nilai >= 85 && $nilai <= 100) {
        return "Sangat Baik";
    } elseif ($nilai >= 70 && $nilai < 85) {
        return "Baik";
    } elseif ($nilai >= 60 && $nilai < 70) {
        return "Cukup";
    } else {
        return "Kurang";
    }
}

echo tentukan_nilai(98) . "<br>"; // Sangat Baik
echo tentukan_nilai(76) . "<br>"; // Baik
echo tentukan_nilai(67) . "<br>"; // Cukup
echo tentukan_nilai(43) . "<br>"; // Kurang

?>

</body>
</html>