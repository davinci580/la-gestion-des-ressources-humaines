
<?php
require "connexion.php";
if(isset($_POST['createC'])){
$nom= htmlspecialchars($_POST['nom']);
$prenom=htmlspecialchars($_POST['prenom']);
$date_naissance=htmlspecialchars($_POST['date_naissance']);
$sexe=htmlspecialchars($_POST['sexe']);
$email=htmlspecialchars($_POST['email']);
$telephone=htmlspecialchars($_POST['tel']);
$adresse=htmlspecialchars($_POST['adresse']);
$date_embauche=htmlspecialchars($_POST['date_embauche']);
$statut=htmlspecialchars($_POST['statut']);
$salaire=htmlspecialchars($_POST['salaire']);


//CRYPTAGE DU MOT DE PASSE
 
 //CONDITION D'EXISTANCE
if(!empty($nom)&&!empty($prenom)&&!empty($date_naissance)&&!empty($sexe)&&!empty($email)
  &&!empty($telephone)&&!empty($adresse)&&!empty($date_embauche)&&!empty($statut)&&!empty($salaire)) {

 //REQUETE D'INSERTION A LA BASE DE DONNEE
 
 



  $sql="INSERT INTO employer (id_employer,nom,prenom,date_naissance,sexe,email,telephone,adresse,date_embauche,statut,salaire)
 VALUES (NULL,'$nom','$prenom','$date_naissance','$sexe','$email','$telephone','$adresse','$date_embauche','$statut','$salaire')";
  
  $res=$PDO->prepare($sql);
  $res->execute([]);
  $id=$PDO->lastInsertId();
if($id!=''){
   session_start(); //DEMARE LA SESSION UTILISATEURS
   $_SESSION['create']='employer enregistrer avec success';
   header("location:employer.php");

}else{
   session_start(); //DEMARE LA SESSION UTILISATEURS
   $_SESSION['error']='employer n \a pas ete enregistre';
   header("location:utilisateur.php");
   
   
  }
}else{
  session_start(); //DEMARE LA SESSION UTILISATEURS
   $_SESSION['error']='veuillez renseigne tout les champs';
   header("location:employer.php");
   
  }
}
if(isset($_POST['createP'])){
    $login= htmlspecialchars($_POST['login']);
    $mot_de_passe=(int)htmlspecialchars($_POST['mot_de_passe']);
    
    
    //CRYPTAGE DU MOT DE PASSE
     
     //CONDITION D'EXISTANCE
    if(!empty($nom)&&!empty($adresse)){
    
     //REQUETE D'INSERTION A LA BASE DE DONNEE
     $sql="INSERT INTO utilisateur(id_util,login,)
     VALUES (NULL,'$nom','$adresse')";
      
      $res=$PDO->prepare($sql);
      $res->execute([]);
      $id=$PDO->lastInsertId();
    if($id!=''){
       session_start(); //DEMARE LA SESSION UTILISATEURS
       $_SESSION['create']='valider';
       header("location:employer.php");
    
    }else{
       session_start(); //DEMARE LA SESSION UTILISATEURS
       $_SESSION['error']='non reconnue';
       header("location:utilisateur.php");
       
       
      }
    }else{
      session_start(); //DEMARE LA SESSION UTILISATEURS
       $_SESSION['error']='veuillez renseigne tout les champs';
       header("location:utilisateur.php");
       
      }
    }
    /*if(isset($_POST['createV'])){
        //recuperation et formatage des caracteres
        $utilisateur= htmlspecialchars($_POST['utilisateur']);
        $livre=htmlspecialchars($_POST['livre']);
        $enprunt=(int)htmlspecialchars($_POST['enprunt']);
        
        $p=$PDO->query("SELECT date_enprunt FROM livre WHERE idlivre=$livre");
        $p->execute([]);
        $d=$p->fetch();
        $livre=(int)$d['date_enprunt'];
        
        
         
         //CONDITION D'EXISTANCE
        if(!empty($utilisateur)&&!empty($livre)&&!empty($enprunt) ){
        
         //REQUETE D'INSERTION A LA BASE DE DONNEE
         $date=date("YYYY-MM-DD");
         $sql="INSERT INTO 
         enprunt (idutil,idlivre,date_enprunt,date_retour)
         VALUES ('$utilisateur','$livre','$date_enprunt','$date_enprunt')";
          
          $res=$PDO->prepare($sql);
          //$num_fac=hash("md5",$produit*$quantite+rand(0,20000));
          //$num_fac=substr($num_fac,20);
          //$prix_total=$prix*$quantite;
          $sql2="INSERT INTO 
          livre(idlivre,,titre,auteur,annee,genre,disponibilite)
          values (null,'$idlivre','$titre','$auteur','$annee','$genre','$disponibilite')";
          $res2=$PDO->prepare($sql2);

          $res->execute([]);
          $res2->execute([]);
          $id=$PDO->lastInsertId();
        if($id!=''){
           session_start(); //DEMARE LA SESSION UTILISATEURS
           $_SESSION['create']='enprunt effectuer  avec success';
           header("location:livre.php");
        
        }else{
           session_start(); //DEMARE LA SESSION UTILISATEURS
           $_SESSION['error']='enprunt n \a pas ete effectuer';
           header("location:livre.php");
           
           
          }
        }else{
          session_start(); //DEMARE LA SESSION UTILISATEURS
           $_SESSION['error']='veuillez renseigne tout les champs';
           header("location:livre.php");
           
          }
        }**/
if(isset($_POST['update'])){
  //RECUPERATION ET FORMATAGE DES CARACTERES
$nom= htmlspecialchars($_POST['nom']);
$prenom=htmlspecialchars($_POST['prenom']);
$adresse=htmlspecialchars($_POST['adresse']);
//$sexe=htmlspecialchars($_POST['sexe']);
$tel=htmlspecialchars($_POST['tel']);
//$taille=htmlspecialchars($_POST['taille']);
$email=htmlspecialchars($_POST['email']);
//$passeword=htmlspecialchars($_POST['passeword']);
$id=htmlspecialchars($_POST['id']);
if(!empty($nom)&&!empty($prenom)&&!empty($adresse)&&!empty($sexe)&&!empty($tel)&&!empty($email)){

  if(!empty($passeword)){
    $passeword=passeword_hash($passeword,PASSEWORD_DEFAULT);
  }else{
    $sql="SELECT passeword FROM eleve WHERE numero=:id";
    $rs=$PDO->prepare($sql);
    $d=['id'=>(int)$id];
    $rs->execute($d);
    $dt=$rs->fetch();
    $passeword=$dt['passeword'];
  }
  $sql="UPDATE utilisateur SET nom=:nom,pernom=:prenom,adresse=:adresse,tel=:tel,email=:email,passeword=:pass WHERE numero=:id";
  $stmt=$PDO->prepare($sql);
  $data=['nom'=>$nom,'prenom'=>$prenom,'adresse'=>$adresse,'sexe'=>$sexe,'tel'=>$tel,'email'=>$email,'pass'=>$passeword , 'id'=>$id];
  $stmt->execute($data);
  $nb=$stmt->rowCount();
  
  if($nb>=0){
    session_start();
    $_SESSION['update']='utilisateur modifier avec success';
    header("location:vue.php");

  }else{
 session_start();
    $_SESSION['Error']='une erreur est suvernue lors de la modification';
    header("location:update.php ?id=".$id);
    
  }
}else{
  session_start();
    $_SESSION['Error']='veuillez renseigne tout les champs';
    header("location:update.php ?id=".$id);
    
}
}
  
?>