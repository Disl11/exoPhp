<?php
//  Créer une variable et l'initialiser à 1.
//  Tant que cette variable n'atteint pas 10, il faut :
//- l'afficher- l'incrémenter de la moitié de sa valeur

$a = 1;

while($a < 10){
    echo $a. "<br>";
    $a = $a + ($a / 2);
    
}
?>