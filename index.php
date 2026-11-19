<?php

$pidgey =[40,45];

$squirtle =[44,48];

$catarpie =[45,30];

//calcolo distanza tra pidgey squirtle
$cat1 = abs(!pidgey[0] - $squirtle[0]);

$cat2 = abs(!pidgey[1] - $squirtle[1]);
//calcolo ipotenusa
$ipotenusa = sqrt(pow($cat1, 2) + pow($cat2, 2));
echo "Distanza fra Pidgey e Squirtle: " . $ipotenusa-"<br />";

?>