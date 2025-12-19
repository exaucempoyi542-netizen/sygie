<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("../base.php");
	require("../variable_administratif.php");
$dat=date("Y-m-d");
//$users=addslashes($_SESSION["username"]);
if (isset($_POST['btn_taux'])) {
		// code...
	    $release=$con->query("TRUNCATE TABLE taux");
		$montant=addslashes($_POST['montant']);
		$req=$con->query("INSERT INTO taux (montant) VALUES ('$montant')");
		header("location: taux.php");
	}
if (isset($_POST['btn_motif_entre'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$req=$con->query("INSERT INTO motif_entre (lib) VALUES ('$lib')");
			header("location: motif_entre.php");
	}
	if (isset($_POST['btn_motif_sortie'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$req=$con->query("INSERT INTO motif_sortie (lib) VALUES ('$lib')");
			header("location: motif_sortie.php");
	}

	if (isset($_POST['btn_motif'])) {
		// code...
		$lib=addslashes($_POST['lib']);
		$operation=addslashes($_POST['operation']);
		$entreprise=addslashes($session['contact']);
		$req_insert=$con->query("INSERT INTO motif (lib, operation,ecole) VALUES ('$lib','$operation',$id_ecole)");
	  if ($req_insert==TRUE) {
		// code...
		echo '<script type="text/javascript">
		window.alert("Ajouté!");
	  </script>';
	  }
	  else{
		echo '<script type="text/javascript">
		window.alert("Echec!");
	  </script>';
	  }
	  
			header("location: caisse_motif.php");
	
		} 
	if (isset($_POST['btn_org'])) {
		// code...
		$nom=addslashes($_POST['nom']);
		$description=addslashes($_POST['description']);
		$tel=addslashes($_POST['tel']);
		$adr=addslashes($_POST['adr']);
			$mail=addslashes($_POST['mail']);
		$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/logo/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $release=$con->query("TRUNCATE TABLE organisation");
      $req_insert=$con->query("INSERT INTO organisation (nom, description, logo, adr, tel,mail) VALUES ('$nom', '$description', '$nomDestination', '$adr', '$tel','$mail')");
      header("location: organisation_update.php");

	}

	if (isset($_POST['btn_branche'])) {
		// code...
		$lib=addslashes($_POST['lib']);
		$description=addslashes($_POST['description']);
		
	$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/logo/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $req_insert=$con->query("INSERT INTO branche (lib, description, logo) VALUES ('$lib', '$description', '$nomDestination')");
      header("location: new_branche.php");

	}
	
		if (isset($_POST['btn_servic'])) {
		// code...
		$lib=addslashes($_POST['lib']);
		$description=addslashes($_POST['description']);
		$branche=addslashes($_POST['branche']);
		
	$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/logo/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $req_insert=$con->query("INSERT INTO services (lib, description, logo, dat, branche) VALUES ('$lib', '$description', '$nomDestination','$dat','$branche')");
      header("location: new_services.php");

	}
	if (isset($_POST['btn_membre'])) {
		// code...
	$matricule=substr($nom, 0, 3)."".rand(1, 1000)."".rand(1, 1000);
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);	
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lieu=addslashes($_POST['lieu']);
	$datnais=addslashes($_POST['datnais']);
	$adr=addslashes($_POST['adr']);
	$tel=addslashes($_POST['tel']);
	$cat=addslashes($_POST['categorie']);
	$req=$con->query("INSERT INTO membre (matricule,nom, post, prenom, sexe, lieu, datnais, adr, tel, categorie, dat, statut) VALUES ('$matricule','$nom', '$post', '$prenom', '$sexe', '$lieu', '$datnais', '$adr',  '$tel', '$cat', '$dat', 'valide')");
	$username=substr($nom, 0, 3)."".rand(1, 1000)."".rand(1, 1000);
	$type="";
	if ($cat=="client") {
		// code...
		$type="client";
	}
	else{
		$type="membre";
	}
	$req_connexion=$con->query("INSERT INTO connexion (username, pswrd, type) VALUES ('$matricule', '1234', '$type') ");
	header("location: new_membre.php");
	}
if (isset($_POST['btn_update_membre'])) {
		// code...
	$matricule=addslashes($_POST['matricule']);
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);	
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lieu=addslashes($_POST['lieu']);
	$datnais=addslashes($_POST['datnais']);
	$adr=addslashes($_POST['adr']);
	$tel=addslashes($_POST['tel']);
	$req=$con->query("UPDATE membre SET  nom='$nom', post='$post', prenom='$prenom', sexe='$sexe', lieu='$lieu', datnais='$datnais', adr='$adr', tel='$tel' WHERE matricule='$matricule'");
	
	header("location: parametre_client.php");
	}


	if (isset($_POST['btn_users'])) {
		// code...
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);	
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	//$id=addslashes($_POST['id']);
	
	$pswrd=addslashes($_POST['pswrd']);


	$username=substr($nom, 0, 3)."".rand(1, 100)."".rand(1, 100);



	$req=$con->query("INSERT INTO users VALUES ('$username','$nom', '$post', '$prenom', '$sexe', '$pswrd')");
	$type="users";
	
	$req_connexion=$con->query("INSERT INTO connexion (username, pswrd, type) VALUES ('$username', '$pswrd', '$type') ");
	header("location: new_users.php");
	}
	if (isset($_POST['btn_demande'])) {
		// code...
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);	
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lieu=addslashes($_POST['lieu']);
	$datnais=addslashes($_POST['datnais']);
	$adr=addslashes($_POST['adr']);
	$tel=addslashes($_POST['tel']);
	$cat=addslashes($_POST['categorie']);
	$matricule=substr($nom, 0, 3)."".rand(1, 1000)."".rand(1, 1000);
	$req=$con->query("INSERT INTO membre (matricule,nom, post, prenom, sexe, lieu, datnais, adr, tel, categorie, dat, statut) VALUES ('$matricule','$nom', '$post', '$prenom', '$sexe', '$lieu', '$datnais', '$adr',  '$tel', '$cat', '$dat', 'en attente')");
	$username=substr($nom, 0, 3)."".rand(1, 1000)."".rand(1, 1000);
	$type="";
	if ($cat=="client") {
		// code...
		$type="client";
	}
	else{
		$type="membre";
	}
	$req_connexion=$con->query("INSERT INTO connexion (username, pswrd, type) VALUES ('$matricule', '1234', '$type') ");

	header("location: $type.php");
	}

if (isset($_POST['btn_categorie_service'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$req=$con->query("INSERT INTO categorie_service (lib) VALUES ('$lib')");
			header("location: categorie_service.php");
	}
	if (isset($_POST['btn_categorie'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$req=$con->query("INSERT INTO categorie (lib) VALUES ('$lib')");
			header("location: new_categorie.php");
	}
	if (isset($_POST['btn_cotisation'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$montant=addslashes($_POST['montant']);
			$devise=addslashes($_POST['devise']);
			$categorie=addslashes($_POST['categorie']);
			$req=$con->query("INSERT INTO cotisation (lib, montant, devise, categorie, dat) VALUES ('$lib', '$montant', '$devise', '$categorie', '$dat')");
			header("location: new_cotisation.php");
	}
	if (isset($_POST['btn_service'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$description=addslashes($_POST['description']);
			$montant=addslashes($_POST['montant']);
			$devise=addslashes($_POST['devise']);
			$datfin=addslashes($_POST['datfin']);
			$branche=addslashes($_POST['branche']);
			$categorie=addslashes($_POST['categorie']);
			$periode=addslashes($_POST['periode']);
			
				$logo=$_FILES['logo'];
				
				$nomOrigine=$_FILES['logo']['name'];
				$nomDestinationS=date("Ydmhs").$nomOrigine;
				$repertoireDestination=dirname(__FILE__)."/logo/";
				$result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestinationS);
			   
			$req=$con->query("INSERT INTO servicE (lib, description,montant, devise, datdeb, datfin, logo, branche, categorie, periode) VALUES ('$lib', '$description','$montant', '$devise', '$dat', '$datfin', '$nomDestination', '$branche', '$categorie' ,'$periode')");
			header("location: new_service.php");
	}


	if (isset($_POST['btn_formation'])) {
		// code...
		$lib=addslashes($_POST['lib']);
		$description=addslashes($_POST['description']);
		$debut=addslashes($_POST['debut']);
		$fin=addslashes($_POST['fin']);
		$logo=$_FILES['logo'];
		$montant=addslashes($_POST['montant']);
		$devise=addslashes($_POST['devise']);
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/photo/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);

			$req=$con->query("INSERT INTO formation  (lib, description , montant ,devise,debut, fin ,logo) VALUES ('$lib', '$description', '$montant','$devise','$debut','$fin','$nomDestination')");		
				header("location: new_formation.php");
	}
	if (isset($_POST['btn_update_photo'])) {
		// code...
			$matricule=addslashes($_POST['matricule']);
		$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/photo/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $delete=$con->query("DELETE FROM photo WHERE matricule='$matricule'");
			$req=$con->query("INSERT INTO photo (matricule, logo) VALUES ('$matricule', '$nomDestination')");		
				header("location: parametre_client.php");
	}
	if (isset($_POST['btn_update_photo_users'])) {
		// code...
			$matricule=addslashes($_POST['matricule']);
		$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/photo/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $delete=$con->query("DELETE FROM photo WHERE matricule='$matricule'");
			$req=$con->query("INSERT INTO photo (matricule, logo) VALUES ('$matricule', '$nomDestination')");		
				header("location: parametre_users.php");
	}

	if (isset($_POST['btn_facturation'])) {
		// code...
	$client=addslashes($_POST['client']);
	$motif=addslashes($_POST['motif']);
	$montant=addslashes($_POST['montant']);
	$devise=addslashes($_POST['devise']);
	$req=$con->query("INSERT INTO facturation (client,montant, devise, motif, dat, users) VALUES ('$client', '$montant', '$devise', '$motif', '$dat', '$users')");		
				header("location: new_facturation.php");
	}

	if (isset($_POST['btn_facture'])) {
		// code...
		$ref="FAC".date("dimhs");
	$facturation=addslashes($_POST['facturation']);
	$client=addslashes($_POST['client']);
	$montant=addslashes($_POST['montant']);
	$devise=addslashes($_POST['devise']);
	$req=$con->query("INSERT INTO facture (facturation, client,montant, devise,  dat, users, ref) VALUES ('$facturation','$client', '$montant', '$devise',  '$dat', '$users', '$ref')");		
				header("location: new_facture.php");
	}
	if (isset($_POST['btn_paiement'])) {
		// code...
	$ref="COT".date("dimhs");
	$cotisation=addslashes($_POST['cotisation']);
	$membre=addslashes($_POST['membre']);
	$montant=addslashes($_POST['montant']);
	$devise=addslashes($_POST['devise']);
	$req=$con->query("INSERT INTO paiement (cotisation, membre,montant, devise,  dat, users, ref) VALUES ('$cotisation','$membre', '$montant', '$devise',  '$dat', '$users', '$ref')");		
				header("location: new_paiement.php");
	}
	
		if (isset($_POST['btn_immo'])) {
		    
		    
		// code...
		$dat=date("Y-m-d");

  $jour=date("D");
  $mois=date("m");
   $annee=date("Y");
  
		$lib=addslashes($_POST['lib']);
		$description=addslashes($_POST['description']);
			$adresse=addslashes($_POST['adresse']);
	
		$montant=addslashes($_POST['montant']);
		$devise=addslashes($_POST['devise']);
			$type=addslashes($_POST['type']);
		
			$tel=addslashes($_POST['tel']);

			$req=$con->query("INSERT INTO immo  (lib, description , montant ,devise, type, adress,statut, svente, dat,jour,mois,annee,tel) VALUES ('$lib', '$description', '$montant','$devise','$type','$adresse','Valide','En attente','$dat','$jour','$mois','$annee','$lib')");		
			$req_sel=$con->query("SELECT *FROM immo WHERE lib='$lib' AND description='$description' ");
			$data_immo=$req_sel->fetch_assoc();
			$id_immo=$data_immo['id'];
			
				header("location: new_immo_image.php?id_immo=$id_immo");
	}

	if (isset($_POST['btn_immo_image'])) {
		    
		    
		// code...
		$dat=date("Y-m-d");

  $jour=date("D");
  $mois=date("m");
   $annee=date("Y");
  
		$lib=addslashes($_POST['lib']);
		$description=addslashes($_POST['description']);
			$adresse=addslashes($_POST['adresse']);
	
		$montant=addslashes($_POST['montant']);
		$devise=addslashes($_POST['devise']);
			$type=addslashes($_POST['type']);
		
		$logoa=$_FILES['logoa'];	
      $nomOriginea=$_FILES['logoa']['name'];
      $nomDestinationa=date("Ydmhs").$nomOriginea;
      $repertoireDestinationa=dirname(__FILE__)."/photo/";
      $resulta=move_uploaded_file($_FILES["logoa"]["tmp_name"],$repertoireDestinationa.$nomDestinationa);
      
	$logob=$_FILES['logob'];	
      $nomOrigineb=$_FILES['logob']['name'];
      $nomDestinationb=date("Ydmhs").$nomOrigineb;
      $repertoireDestinationb=dirname(__FILE__)."/photo/";
      $resultb=move_uploaded_file($_FILES["logob"]["tmp_name"],$repertoireDestinationb.$nomDestinationb);
      
	$logoc=$_FILES['logoc'];	
      $nomOriginec=$_FILES['logoc']['name'];
      $nomDestinationc=date("Ydmhs").$nomOriginec;
      $repertoireDestinationc=dirname(__FILE__)."/photo/";
      $resultc=move_uploaded_file($_FILES["logoc"]["tmp_name"],$repertoireDestinationc.$nomDestinationc);
	$video=$_FILES['video'];	
      $nomOriginev=$_FILES['video']['name'];
      $nomDestinationv=date("Ydmhs").$nomOriginev;
      $repertoireDestinationv=dirname(__FILE__)."/photo/";
      $resultv=move_uploaded_file($_FILES["video"]["tmp_name"],$repertoireDestinationv.$nomDestinationv);

			$req=$con->query("INSERT INTO immo  (lib, description , montant ,devise, type, imga, imgb, imgc, video, adress,statut, svente, dat,jour,mois,annee) VALUES ('$lib', '$description', '$montant','$devise','$type','$nomDestinationa','$nomDestinationb','$nomDestinationc','$nomDestinationv','$adresse','Valide','En attente','$dat','$jour','$mois','$annee')");		
				header("location: new_immo.php");
	}

	if (isset($_POST['btn_fonction'])) {
		// code...
			$lib=addslashes($_POST['lib']);
	
			$req_v=$con->query("SELECT * FROM fonct WHERE lib='$lib' ");
							$data_v=$req_v->fetch_assoc(); 
				
							
							 
						   
							if (isset($data_v['lib'])) {
							  echo "<script type='text/javascript'>
						swal(' Fonction ".$lib." existe déjà!', {
											icon : 'success',
											buttons: {        			
												confirm: {
													className : 'btn btn-success'
												}
											},
										});
					
					</script>"; 
							}else{
			$req=$con->query("INSERT INTO fonct (lib) VALUES ('$lib')");
			echo "<script type='text/javascript'>
			swal(' Fonction ".$lib." ajoutée !', {
								icon : 'success',
								buttons: {        			
									confirm: {
										className : 'btn btn-success'
									}
								},
							});
		
		</script>";    
			
		
		  }
			header("location: emp_liste_fonc.php");
	}
?>