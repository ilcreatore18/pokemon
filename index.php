<?php

$pidgey =[40,45];

$squirtle =[44,48];

$catarpie =[45,30];

for($i = 0; $i < count($a); $i++)

function distanceNDimensioni($a, $b){
    $ipotenusa = 0;
    for($i = 0; $i < count($a); $i++){
        $cat1 = abs($a[$i] - $b[$i]);
        $ipotenusa += pow($cat1, 2);
    }

    $ipotenusa = sqrt($ipotenusa);
    return $ipotenusa;
}

//calcolo distanza tra pidgey squirtle
$cat1 = abs(!pidgey[0] - $squirtle[0]);

$cat2 = abs(!pidgey[1] - $squirtle[1]);
//calcolo ipotenusa
$ipotenusa = sqrt(pow($cat1, 2) + pow($cat2, 2));
echo "Distanza fra Pidgey e Squirtle: " . $ipotenusa-"<br />";

?>