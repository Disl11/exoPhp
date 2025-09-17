<?php


//  Faire une fonction qui prend deux paramètres : age, genre.
//  Le paramètre genre peut prendre comme valeur :- Homme- Femme
//  La fonction doit renvoyer en fonction des paramètres :
//  Vous êtes un hommeetvous êtes majeur
//  Vous êtes un hommeetvous êtes mineur
//  Vous êtes une femme et vous êtes majeur
//  Vous êtes une femme et vous êtes mineur
//  Gérer tous les cas.





function majeurOuPas($age, $genre){

    if($age >= 18 && $genre === true ){

    echo "vous etes majeur et un homme  ";

}if($age <= 18 && $genre === true){
    echo "vous etes mineur et un homme";

}if($age >= 18 && $genre === false){
    echo "vous etes  majeur et une femme";

}if($age <= 18 && $genre === false){
    echo "vous etes mineur et une femme ";
};

}

majeurOuPas(32, false);

?>