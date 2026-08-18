<?php
//Déclaration de ma variable d'affichage
$listeUtilisateur = '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header></header>
    <main>
        <h1>Liste des utilisateurs</h1>
        <ul>
            <?php 
                foreach($data as $row){
                    $listeUtilisateur .="<li>Pseudo :".$row['pseudo']." - Email : ".$row['email']." - Role :".$row['role']."</li>";
                };
                echo $listeUtilisateur;
            ?>
        </ul>
        <h2>Liste des articles</h2>
         <ul>
            <?php foreach($articles as $article) : ?>
                <li> <strong> <?= $article["title"] ?> </strong> écrit par <em> <?= $article["pseudo"] ?> </em> </li>
            <?php endforeach ?>
         </ul>
    </main>
    <footer></footer>
</body>
</html>