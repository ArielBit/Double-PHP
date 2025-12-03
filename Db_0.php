<?php
$Dbn="doc";
$host="127.0.0.2";
$port=3307;
$user="root";
$pass="Ariel&007";

try{
    $connect= new PDO("mysql:dbname=$Dbn; host=$host; port=$port", $user, $pass);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //Vérification par la method get

    if($_SERVER["REQUEST_METHOD"] == "GET") {
        $nom_util = filter_input(INPUT_GET, 'nom_util', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_GET, 'email', FILTER_SANITIZE_EMAIL);
        $mdp = filter_input(INPUT_GET, 'mdp', FILTER_SANITIZE_SPECIAL_CHARS );
        $decision = filter_input(INPUT_GET, 'decision', FILTER_SANITIZE_SPECIAL_CHARS);

        //Vérification de l'existence des champs

        if($nom_util && $email && $mdp && $decision){

            $stmt=$connect-> prepare("SELECT COUNT(*) FROM cont WHERE nom_util= :nom_util AND email= :email AND mot_de_passe= :mdp AND decision= :decision");
            $stmt->bindParam(':nom_util', $nom_util);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':mdp', $mdp);
            $stmt->bindParam(':decision', $decision);
            $stmt->execute();
            $count= $stmt->fetchColumn();


            if($count >0) {
                echo "Ce compte existe déjà.";

            }
            else{
                //Insersion des champs
                $stmt=$connect->prepare("INSERT INTO cont (nom_util, email, mot_de_passe, decision) VALUES(:nom_util, :email, :mdp, :decision)");
                $stmt->bindParam(':nom_util', $nom_util);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam('mdp', $mdp);
                $stmt->bindParam(':decision', $decision);

                if($stmt->execute()){
                    echo "Les données ont été enregistrés avec succès";
                    header("Location: Conf.html");
                }else{
                    echo "Erreur lors de l'insertion des données";  
                }
            }

        }
    }else{
            echo "Tous les champs sont obligatoires";
        }



}catch(PDOException $e) {
    echo "Erreur de connexion" . $e->getMessage();
}


?>