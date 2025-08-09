<?php
try{
    $PDO =new PDO("mysql:host=localhost;dbname=gestion_des_resources_humains","root","");
       echo ("bonne connexion a la base de donnee");

}catch (PDOexception $e) {
     
    echo ("connexion echouer");

}
?>