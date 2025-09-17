<?php
// Avec le tableau de l'exercice 1, 
//modifier le mois de aout pour lui ajouter l'accent manquant.

 $mois = ["Janvier","Fevrier","Mars","Avril","Mai","Juin","Juillet","Aout","Septembre","Octobre", "Novembre", "Decembre"];


 for( $i = 0; $i < count($mois); $i++){
    echo $mois[$i]. "<br>";
    if($mois[$i] == "Aout"){
        $mois[$i] = "AOUUUUTT";
        echo "modification de " .  $mois[$i];
    };

 }
    echo print_r($mois);
    echo $mois[7];
?>