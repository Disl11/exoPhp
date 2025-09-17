<?php
//  Avec le tableau de l'exercice 1 et une boucle,
//   afficher toutes les valeurs de ce tableau.


$mois = ["Janvier","Fevrier","Mars","Avril","Mai","Juin","Juillet","Aout","Septembre","Octobre", "Novembre", "Decembre"];


// for($i = 0 ; $i < count($mois); $i++){
//     echo $mois[$i] . "<br>";
// }

foreach($mois as $numero){
    echo $numero ."<br>";
}


// ?>