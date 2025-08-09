<?php
require_once "config.php";

if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    try {
        $query = "SELECT * FROM users WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":id", $_GET["id"]);
        $stmt->execute();
        
        if($stmt->rowCount() == 1){
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $nom = $user["nom"];
            $email = $user["email"];
            $telephone = $user["telephone"];
            $created_at = $user["created_at"];
        } else {
            header("location: index.php");
            exit();
        }
    } catch(PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
} else {
    header("location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Voir l'Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 mx-auto">
                <h2>Détails de l'Utilisateur</h2>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($nom); ?></h5>
                        <p class="card-text">
                            <strong>Email:</strong> <?php echo htmlspecialchars($email); ?><br>
                            <strong>Téléphone:</strong> <?php echo htmlspecialchars($telephone); ?><br>
                            <strong>Date de création:</strong> <?php echo htmlspecialchars($created_at); ?>
                        </p>
                        <a href="index.php" class="btn btn-primary">Retour</a>
                        <a href="update.php?id=<?php echo trim($_GET["id"]); ?>" class="btn btn-warning">Modifier</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 