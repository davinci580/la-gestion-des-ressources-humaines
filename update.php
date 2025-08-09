<?php
require_once "config.php";

$nom = $email = $telephone = "";
$nom_err = $email_err = $telephone_err = "";

if(isset($_POST["id"]) && !empty($_POST["id"])){
    $id = $_POST["id"];
    
    // Validation du nom
    if(empty(trim($_POST["nom"]))){
        $nom_err = "Veuillez entrer un nom.";
    } else {
        $nom = trim($_POST["nom"]);
    }
    
    // Validation de l'email
    if(empty(trim($_POST["email"]))){
        $email_err = "Veuillez entrer un email.";
    } else {
        $email = trim($_POST["email"]);
    }
    
    // Validation du téléphone
    $telephone = trim($_POST["telephone"]);
    
    // Vérification des erreurs avant modification
    if(empty($nom_err) && empty($email_err)){
        $sql = "UPDATE users SET nom=?, email=?, telephone=? WHERE id=?";
        
        if($stmt = mysqli_prepare($conn, $sql)){
            mysqli_stmt_bind_param($stmt, "sssi", $nom, $email, $telephone, $id);
            
            if(mysqli_stmt_execute($stmt)){
                header("location: index.php");
                exit();
            } else {
                echo "Une erreur s'est produite.";
            }
        }
        mysqli_stmt_close($stmt);
    }
    
} else {
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id = trim($_GET["id"]);
        
        $sql = "SELECT * FROM users WHERE id = ?";
        if($stmt = mysqli_prepare($conn, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $id);
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result);
                    
                    $nom = $row["nom"];
                    $email = $row["email"];
                    $telephone = $row["telephone"];
                } else {
                    header("location: index.php");
                    exit();
                }
                
            } else {
                echo "Une erreur s'est produite.";
            }
        }
        
        mysqli_stmt_close($stmt);
    } else {
        header("location: index.php");
        exit();
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'employer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 mx-auto">
                <h2>Modifier l'Utilisateur</h2>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group mb-3">
                        <label>Nom</label>
                        <input type="text" name="nom" class="form-control <?php echo (!empty($nom_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nom; ?>">
                        <span class="invalid-feedback"><?php echo $nom_err;?></span>
                    </div>
                    <div class="form-group mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>">
                        <span class="invalid-feedback"><?php echo $email_err;?></span>
                    </div>
                    <div class="form-group mb-3">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="<?php echo $telephone; ?>">
                    </div>
                    <input type="hidden" name="id" value="<?php echo $id; ?>"/>
                    <div class="form-group mb-3">
                        <input type="submit" class="btn btn-primary" value="Mettre à jour">
                        <a href="index.php" class="btn btn-secondary ml-2">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html> 