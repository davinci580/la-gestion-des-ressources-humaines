<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>connexion </title>
    <link rel="stylesheet" href="employer.css">
</head>
<body>
    
    <div class="login-container">
         <h2>EMPLOYER</h2>
    <form action=" traitement.php" method="POST">
       
        <form>
            <label for="nom">nom</label>
            <input type="text" id="nom" name="nom" placeholder="Votre nom">
            
            <label for="prenom">prenom</label>
            <input type="text" id="prenom" name="prenom" placeholder="Votre prenom">
           
            <label for="date naissance">date maissance</label>
            <input type="date" id="date_naissance" name="date_naissances" placeholder="Votre date de naissance">
             
           <label for="sexe">sexe</label>  
           <select name="sexe" id="sexe"> 
                     <option value="Homme"> Homme </option>
                     <option value="Femme"> Femme </option>
                  </select>
            
            <label for="email">email</label>
            <input type="text" id="email" name="email" placeholder="Votre email ">
           
            <label for="tel">telephone</label>
            <input type="number" id="telephone" name="telephone" placeholder="Votre numero">
            
            <label for="adresse">adresse</label>
            <input type="text" id="adresse" name="adresse" placeholder="Votre adresse">
           
            <label for="statut">statut</label>
            <input type="text" id="statut" name="statut" placeholder="Votre statut">
            
            <button type="submit"name=createC>Se connecter</button>
        </form>
    </div>
    <div class="footer">
        <ul>
            <li>✔ INTERFACE DE CONNEXION DES EMPLOYER</li>
            <li>✔ CHAQUE EMPLOYER A SON PROFIL</li>
           
        </ul>
    </div>
</body>
</html>