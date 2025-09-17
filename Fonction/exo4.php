<?php

// Faire une fonction qui prend en paramètre deux nombres.
// La fonction doit retourner :- Le premier nombre est plus grand si le premier nombre est plus grand que le deuxième.
//  Le premier nombre est plus petit si le premier nombre est plus petit que le deuxième.
//  Les deux nombres sont identiques si les deux nombres sont égaux





function comparaison($nb_a, $nb_b){

    if ($nb_a > $nb_b){
    
    echo "Le nombre : " . $nb_a  . " et plus grand que le nombre : " . $nb_b ;

} elseif($nb_a < $nb_b){
    echo "Le nombre : " . $nb_a  . " et plus petit que le nombre : " . $nb_b ;

}else{ 
    echo "Les deux nombre sont identique.";
}

}

comparaison(5,6);


?>