<?php
//CONTROLLER
//Import des ressources
include('utils.php');
include('model.php');

function homepage(){
    //1.Connexion à la BDD
    $bdd = connect();

    //Appel du model pour récupération des données
    $data = getUser($bdd);

    $articles=getArticle($bdd);


    //Appel de la view pour effectuer l'affichage
    include('view.php');
}
