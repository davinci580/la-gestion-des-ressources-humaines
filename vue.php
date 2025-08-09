<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>liste des enprunts</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">


    <style>
        table  td, table th{
        vertical-align:middle;
        text-align:right;
        padding:20px!important;
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <header class="d-flex justify-content-between my-4">
            <h1>liste des enprunts</h1>
            <div>
                <a href="index.php" class="btn btn-primary">ajouter</a>
            </div>
        </header>
        <?php
        session_start();
        if (isset($_SESSION["create"])) {
        ?>
        <div class="alert alert-success">
            <?php 
            echo $_SESSION["create"];
            ?>
        </div>
        <?php
        unset($_SESSION["create"]);
        }
        ?>
         <?php
        if (isset($_SESSION["update"])) {
        ?>
        <div class="alert alert-success">
            <?php 
            echo $_SESSION["update"];
            ?>
        </div>
        <?php
        unset($_SESSION["update"]);
        }
        ?>
        <?php
        if (isset($_SESSION["delete"])) {
        ?>
        <div class="alert alert-success">
            <?php 
            echo $_SESSION["delete"];
            ?>
        </div>
        <?php
        unset($_SESSION["delete"]);
        }
        ?>
        <?php
        if (isset($_SESSION["Error"])) {
        ?>
        <div class="alert alert-success">
            <?php 
            echo $_SESSION["Error"];
            ?>
        </div>
        <?php
        unset($_SESSION["Error"]);
        }
        ?>
        
        
        <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>nom</th>
                <th>prenom</th>
                <th>adresse</th>
                <th>telephone</th>
                <th>email</th>
                <th>titre</th>
                <th>auteur</th>
                <th>annee</th>
                <th>genre</th>
                <th>disponibilite</th>
                <th>date_enprunt</th>
                <th>date_retour</th>
                
                <th>action</th>
                
            </tr>
        </thead>
        <tbody>
        
        <?php
        include('connexion.php');
        $sql="SELECT ut.*,li.*,unp.*
        FROM  utilisateur ut,livre li,enprunt unp
        WHERE unp.idlivre=li.idlivre AND unp.idutil=ut.idutil";
     
        $stmt =$PDO->query($sql);
        $result=$stmt->fetchAll();
        foreach($result as $data){
            ?>
            <tr>
                <td><?php echo $data['idutil']; ?></td>
                <td><?php echo $data['nom']; ?></td>
                <td><?php echo $data['prenom']; ?></td>
                <td><?php echo $data['adresse']; ?></td>
                <td><?php echo $data['tel']; ?></td>
                <td><?php echo $data['email']; ?></td>
                <td><?php echo $data['idlivre']; ?></td>
                <td><?php echo $data['titre']; ?></td>
                <td><?php echo $data['auteur']; ?></td>
                <td><?php echo $data['annee']; ?></td>
                <td><?php echo $data['genre']; ?></td>
                <td><?php echo $data['disponibiliter']; ?></td>
                <td><?php echo $data['date_unprunt']; ?></td>
                <td><?php echo $data['date_retour']; ?></td>
             
                
                
                <td>
                    <a href="reat.php?id=<?php echo $data['idCl']; ?>" class="btn btn-info">Read More</a>
                    <a href="update.php?id=<?php echo $data['idCl']; ?>" class="btn btn-warning">Edit</a>
                    <a href="delete.php?id=<?php echo $data['idCl']; ?>" class="btn btn-danger">Delete</a>
                </td>
            </tr>
            <?php
        }
        ?>
        </tbody>
        </table>
    </div>
</body>
</html>