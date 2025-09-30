<?php

function rastgeleDegerDizisiOlustur(array $dizi, int $adet): array
{

    $temizlenmisDizi = array_filter($dizi);


    $rastgeleAnahtarlar = array_rand($temizlenmisDizi, $adet);

    $sonucDizisi = array_map(function ($anahtar) use ($temizlenmisDizi) {
        return $temizlenmisDizi[$anahtar];
    }, (array)$rastgeleAnahtarlar);

    return $sonucDizisi;
}


$planets = ["Mercury", "Venus", "Earth", "Mars", "Jupiter", "Saturn", "Uranus", "Neptune", "", "", NULL];


echo "<pre>";
print_r(rastgeleDegerDizisiOlustur($planets, 2));
echo "</pre>";

echo "<pre>";
print_r(rastgeleDegerDizisiOlustur($planets, 3));
echo "</pre>";

echo "<pre>";
print_r(rastgeleDegerDizisiOlustur($planets, 2));
echo "</pre>";

echo "<pre>";
print_r(rastgeleDegerDizisiOlustur($planets, 4));
echo "</pre>";

echo "<pre>";
print_r(rastgeleDegerDizisiOlustur($planets, 5));
echo "</pre>";


?>