
<?php 
$req=$con->query("SELECT * FROM organisation");
			$data=$req->fetch_assoc();
			$nom=$data['nom']??"";
			$description=$data['description']??"";
			$logo=$data['logo']??"";
			$adr=$data['adr']??"";
			$tel=$data['tel']??"";
            $mail=$data['mail']??"";
            
            $req_annee=$con->query("SELECT * FROM annee WHERE statut='on'");
$data_annee=$req_annee->fetch_assoc();
$annee_encours=addslashes($data_annee['lib']??"");

$req_tx=$con->query("SELECT * FROM taux ");
$data_tx=$req_annee->fetch_assoc();
$tx=round($data_annee['lib'],2);



            ?>