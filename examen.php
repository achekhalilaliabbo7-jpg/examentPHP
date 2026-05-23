<?php

//permet de lire le fichier json
$contenu = file_get_contents("ExamColis.json");

//permet de transfomer JSON en tableau PHP
$colis = json_decode($contenu, true);

//verifie si le fichier est vide
if($colis == null){
    $colis[];
}

//c'est pour ajouter un colis
if(isset($_POST['bntAjout'])){
    $numero = $_POST['numero'];
    $client = $_POST['client'];
    $telephone = $_POST['telephone'];
    $description = $_POST['description'];
    $statut = $_POST['statut'];

//permet de creer un nouveau colis
    $nouveauColis =[
        "numero" => $numero,
        "client" => $client,
        "telephone" => $telephone,
        "description" => $description,
        "statut" => $statut,
    ];
//c'est pour ajouter le nouveau colis dans le tableau
    $colis[] = $nouveauColis;
//reconvertit le fichier en json
    $nouveauColis = json_encode($colis, JSON_PRETTY_PRINT);
//permet d'enregistrer les donnees du nouveau colis dans le fichier json
    file_put_contents("ExamColis.json", $nouveauColis);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Ajout de Colis</h2>
// formulaire qui envoie les donnees vers php
    <form method="post">
        Numéro:
        <input type="text" name="numero"><br><br>

        Client:
        <input type="text" name="numero"><br><br>

        Téléphone:
        <input type="number" name="telephone"><br><br>

        Description:
        <input type="text" name="description"><br><br>
<!--le menu pour choisir le statut-->
        Statut:
        <select name="statut">
            <option><En attente</option>
            <option><En cours</option>
            <option><Livré</option</option>
        </select><br></br>
<!--button qui envoie le formulaire
        <button name = "btnAjout" type = "submit">Ajouter</button>
    </form><br><br>

    <h2>Liste des colis</h2>
    <table border="1">
        <tr>
            <th>Numéro></th>
            <th>Client></th>
            <th>Téléphone></th>
            <th>Description></th>
            <th>Statut></th>
        </tr>
<!--foreach permet de parcourir un tableau et d'afficher tous ses elements-->
        <?php foreach($colis as $c){}

</body>
</html>