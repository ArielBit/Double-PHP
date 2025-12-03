<?php

$Dbnanme="doc";
$host="127.0.0.2";
$port=3307;
$user="root";
$pass="Ariel&007";

try{
    $connect= new PDO("mysql:dbname=$Dbnanme; host=$host; port=$port;charset=utf8" , $user, $pass);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}catch(PDOException $e) {
    echo "Erreur de connexion" . $e->getMessage();
}


?>  