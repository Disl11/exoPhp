<?php

//  Faire une fonction qui prend trois paramètres :
//  nom, prenom et age
//  Elle doit renvoyer une chaine de la forme :
//  "Bonjour" + nom + prenom + ",tu as" + age + "ans".

function moi($nom, $prenom, $age){

    echo "Bonjour " . $nom . " " . $prenom .  " , tu as " . $age . " ans !";
    
}

moi("brian", "farnier" , 32);

?>