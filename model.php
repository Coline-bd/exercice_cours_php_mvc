<?php
function getUser($bdd){
    //2. Préparer une requête pour SELECT les utilisateurs
    $req = $bdd->prepare('SELECT pseudo, email, role FROM user INNER JOIN role ON role.id = user.role_id');

    $req->execute();

    return $req->fetchAll(PDO::FETCH_ASSOC);
}

function createUser(){
    //requete pour enrtegistrer un utilisateur
}

function deleteUser(){
    //requete pour enrtegistrer un utilisateur
}

function getArticle($bdd){
    $req = $bdd->prepare('SELECT a.title, u.pseudo FROM article as a INNER JOIN user as u ON a.user_id = u.id');

    $req->execute();

    return $req->fetchAll(PDO::FETCH_ASSOC);
}