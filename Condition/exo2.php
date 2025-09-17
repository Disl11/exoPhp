<?php
//  Créer deux variables age et genre.
//  La variable genre peut prendre comme valeur :- Homme- Femme
//  En fonction de l'âge et du genre afficher la phrase correspondante :
//  Vous êtes un hommeetvous êtes majeur
//  Vous êtes un hommeetvous êtes mineur
//  Vous êtes une femme et vous êtes majeur
//  Vous êtes une femme et vous êtes mineur
//  Gérer tous les cas.

$age = 31;
$genre = false;

if($age >= 18 && $genre === true ){

    echo "vous etes majeur et un homme  ";

}if($age <= 18 && $genre === true){
    echo "vous etes mineur et un homme";

}if($age >= 18 && $genre === false){
    echo "vous etes  majeur et une femme";

}if($age <= 18 && $genre === false){
    echo "vous etes mineur et une femme ";
};


?>