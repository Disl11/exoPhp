<?php
// Avec le tableau de l'exercice 5,
//  afficher toutes les valeurs de ce tableau ainsi que les clés associés.
//  Cela pourra être, par exemple, de la forme :
//  "Le département" + nom_departement + "a le numéro" + num_departement


$hautDeFrance = [ 
    02 => "Aisne",
    60 => "Oise",
    80 => "Somme",
    59 => "Nord",
    62 => "Pas-de-calais"
];


foreach($hautDeFrance as $numero => $departement){
    echo  "Le departement ". $departement . " a le numero ". $numero . "<br>";
}
?>