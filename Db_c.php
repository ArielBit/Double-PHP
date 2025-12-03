<?php
$Dbnanme="doc";
$host="127.0.0.2";
$port=3307;
$user="root";
$pass="Ariel&007";

try{
    $connect= new PDO("mysql:dbname=$Dbnanme; host=$host; port=$port; charset=utf8", $user, $pass);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //Vérification par la method get

    if($_SERVER["REQUEST_METHOD"] == "GET") {
        $e_u = trim($_GET['e_u']);
        $mdp = trim($_GET['mdp']);
        

        //Vérification de l'existence des champs

        if( filter_var($e_u,FILTER_VALIDATE_EMAIL )){
            //Vérification de l'EMAIL

            $stmt=$connect-> prepare("SELECT COUNT(*) FROM cont WHERE email= :e_u  AND mot_de_passe= :mdp ");

        }else {
            $stmt=$connect->prepare("SELECT COUNT(*) FROM cont WHERE nom_util= :e_u AND mot_de_passe= :mdp");
        }
            $stmt->bindParam(':e_u', $e_u);
            $stmt->bindParam(':mdp', $mdp);
            $stmt->execute();
            $count= $stmt->fetchColumn();

            if($count >0){
                echo " Votre Compte exist bel et bien.";
                header("Location:Tema.html");
                exit();
            } else{
                echo "Ce compte n'exist pas <a href=\"Co.html\">Créer</a> en un SVP. ";
            }
    }else{
            echo "Tous les champs sont obligatoires";
        }



}catch(PDOException $e) {
    echo "Erreur de connexion" . $e->getMessage();
}


?>