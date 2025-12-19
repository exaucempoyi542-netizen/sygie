<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
	$dat=date("Y-m-d");
	//$req_annee=$con->query("SELECT * FROM encours");
			//$datayear=$req_annee->fetch_assoc();
			//$annee=$datayear['lib']??'';


     					
			if (isset($_POST['btn'])) {
				$id_agent=addslashes($_POST["id"]);
				$nom=addslashes($_POST["noms"]);
				$lieu=addslashes($_POST["lieu"]);
				$dat_naiss=addslashes($_POST["date_naiss"]);

				$acte_enfant=$_FILES['acte_enfant'];
				$nomOrigine_acte_enfant=$_FILES['acte_enfant']['name'];
				$nomDestination_acte_enfant=date("Ydmhs").$nomOrigine_acte_enfant;
				$repertoireDestination_enfant=dirname(__FILE__)."/acte_enfant/";
				$result_acte=move_uploaded_file($_FILES["acte_enfant"]["tmp_name"],$repertoireDestination_enfant.$nomDestination_acte_enfant);
			   // $reqtr=$con->query("TRUNCATE TABLE photo_agent WHERE id='$id_agent'");
				  //$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
				 
				 
				  $req_insert=$con->query("INSERT INTO agent_enfant  VALUES ('$id_agent', '$nom','$lieu', '$dat_naiss','$repertoireDestination_enfant')");
				  echo '<script type="text/javascript">window.alert("Enfant ajouté avec succès!!")</script>';

				  header("location: sd_agent_info_famille.php");
			 
			  
		  
			  
		  }   
		  /*
		  if (isset($_POST['btn_info'])) {
				$id_agent=addslashes($_POST["id"]);
				$pere=addslashes($_POST["pere"]);
				$mere=addslashes($_POST['mere']);
				$prov=addslashes($_POST["province"]);
				$territoire=addslashes($_POST['territoire']);
				$secteur=addslashes($_POST["secteur"]);
				$adresse=addslashes($_POST["adresse"]);
				$tel=addslashes($_POST["tel"]);
				$mail=addslashes($_POST["mail"]);
				$paie=addslashes($_POST["paie"]);
				$ets=addslashes($_POST["type_ets"]);
				$id_ets=addslashes($_POST["id_sd"]);
		
				//$reqtr=$con->query("TRUNCATE TABLE info_agent WHERE id='$id_agent'");
				//$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
				//$req_insert=$con->query("INSERT INTO info_agent  VALUES ('$id_agent', '$pere','$mere','$prov', '$territoire', '$secteur', '$adresse', '$tel', '$mail', '$paie', '$ets', '$id_ets')");
			
			//$req_insert=$con->query("INSERT INTO info_agent (nom_pere, nom_mere, prov_origine, territoire_origine, secteur, adresse, tel, mail, situation_paie, ets, id_ets)  VALUES ('$id_agent', '$pere','$mere','$prov', '$territoire', '$secteur', '$adresse', '$tel', '$mail', '$paie', '$ets', '$id_ets')");
			  
			  $req_insert=$con->query("UPDATE info_agent  SET nom_pere='$pere', nom_mere='$mere', prov_origine='$prov', territoire_origine='$territoire', secteur='$secteur', adresse='$adresse', tel='$tel', mail='$mail', situation_paie='$paie', ets='$ets', id_ets='$id_ets' WHERE id='$id_agent'");
			  header("location: sd_agent_info.php");
		   
		echo "<script type='text/javascript'>
			swal(' informations modifié !', {
								icon : 'success',
								buttons: {        			
									confirm: {
										className : 'btn btn-success'
									}
								},
							});
		
		</script>";
			   
		
			
		}*/










            
	if (isset($_POST['btn_annee'])) {
		// code...
		$lib=addslashes($_POST['lib']);
		$req=$con->query("INSERT INTO annee (lib) VALUES ('$lib')");
		header("location: add_annee.php");
	}
	if (isset($_POST['btn_motif_sortie'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$req=$con->query("INSERT INTO motif_sortie (lib) VALUES ('$lib')");
			header("location: motif_sortie.php");
	}
if (isset($_POST['btn_motif_entre'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$req=$con->query("INSERT INTO motif_entre (lib) VALUES ('$lib')");
			header("location: motif_entre.php");
	}

if (isset($_POST['btn_motif'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$req=$con->query("INSERT INTO motif (lib) VALUES ('$lib')");
			header("location: motif.php");
	}

if (isset($_POST['btn_categorie'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$req=$con->query("INSERT INTO categorie (lib) VALUES ('$lib')");
			header("location: new_categorie.php");
	}
if (isset($_POST['btn_encours'])) {
		// code...
	    $release=$con->query("TRUNCATE TABLE encours");
		$lib=addslashes($_POST['lib']);
		$req=$con->query("INSERT INTO encours (lib) VALUES ('$lib')");
		header("location: add_annee_encours.php");
	}
	if (isset($_POST['btn_taux'])) {
		// code...
	    $release=$con->query("TRUNCATE TABLE taux");
		$montant=addslashes($_POST['montant']);
		$req=$con->query("INSERT INTO taux (montant) VALUES ('$montant')");
		header("location: taux.php");
	}

	if (isset($_POST['btn_salaire'])) {
		// code...
		$matricule=addslashes($_POST['matricule']);
		$montant=addslashes($_POST['montant']);
		$dimes=addslashes($_POST['dime']);
		$frais_scol=addslashes($_POST['frais_scol']);
		$cnss=addslashes($_POST['cnss']);
		$dgi=addslashes($_POST['dgi']);
		$devise=addslashes($_POST['devise']);
		$req=$con->query("UPDATE salaire SET montant='$montant', devise='$devise', dimes='$dimes' , frais_scol='$frais_scol', cnss='$cnss', dgi='$dgi' WHERE matricule='$matricule'");
		header("location: new_salaire.php");
	}

if (isset($_POST['btn_org'])) {
		// code...
		$nom=addslashes($_POST['nom']);
		$devise=addslashes($_POST['devise']);
		$email=addslashes($_POST['email']);
		$tel=addslashes($_POST['tel']);
		$adresse=addslashes($_POST['adresse']);
		$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/logo/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $release=$con->query("TRUNCATE TABLE ecole");
      $req_insert=$con->query("INSERT INTO ecole (nom, devise, adresse, tel, email, logo) VALUES ('$nom', '$devise', '$adresse', '$tel', '$email', '$nomDestination')");
      header("location: organisation_update.php");

	}

	if (isset($_POST['btn_section'])) {
		// code...
		$lib=addslashes($_POST['lib']);
		$req=$con->query("INSERT INTO section (lib) VALUES ('$lib')");
		header("location: new_section.php");
	}
	if (isset($_POST['btn_pri'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$datnais=addslashes($_POST['datnais']);
	$lieu=addslashes($_POST['lieunais']);
	$classe=addslashes($_POST['classe']);
	$dat=date("Y-m-d");
	$pswrd="1234";
		$matricule=substr($nom, 0, 3)."".rand(1, 1000)."".rand(1, 1000);

	$req=$con->query("INSERT INTO eleve VALUES('$matricule','$nom','$post','$prenom','$sexe','$lieu','$datnais','normal','primaire','$classe','aucune','$dat', 'valide', '$annee')");

	$type="eleve";
	
	$req_connexion=$con->query("INSERT INTO connexion (username, pswrd, type) VALUES ('$matricule', '1234', '$type') ");

		header("location: new_eleve.php");
}


if (isset($_POST['btn_edbase'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$datnais=addslashes($_POST['datnais']);
	$lieu=addslashes($_POST['lieunais']);
	$classe=addslashes($_POST['classe']);
	$dat=date("Y-m-d");
	$pswrd="1234";
	$matricule=substr($nom, 0, 3)."".rand(1, 1000)."".rand(1, 1000);
	$req=$con->query("INSERT INTO eleve VALUES('$matricule','$nom','$post','$prenom','$sexe','$lieu','$datnais','normal','éducation de base','$classe','aucune','$dat', 'valide', '$annee')");

	$type="eleve";
	
	$req_connexion=$con->query("INSERT INTO connexion (username, pswrd, type) VALUES ('$matricule', '1234', '$type') ");

		header("location: new_eleve.php");

}
if (isset($_POST['btn_mat'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$datnais=addslashes($_POST['datnais']);
	$lieu=addslashes($_POST['lieunais']);
	$classe=addslashes($_POST['classe']);
	$dat=date("Y-m-d");
	$pswrd="1234";
		$matricule=substr($nom, 0, 3)."".rand(1, 1000)."".rand(1, 1000);

	$req=$con->query("INSERT INTO eleve VALUES('$matricule','$nom','$post','$prenom','$sexe','$lieu','$datnais','normal','maternelle','$classe','aucune','$dat', 'valide', '$annee')");

	$type="eleve";
	
	$req_connexion=$con->query("INSERT INTO connexion (username, pswrd, type) VALUES ('$matricule', '1234', '$type') ");

		header("location: new_eleve.php");
}
if (isset($_POST['btn_human'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$datnais=addslashes($_POST['datnais']);
	$lieu=addslashes($_POST['lieunais']);
	$classe=addslashes($_POST['classe']);
	$section=addslashes($_POST['section']);
	$dat=date("Y-m-d");
	$pswrd="1234";
		$matricule=substr($nom, 0, 3)."".rand(1, 1000)."".rand(1, 1000);

	$req=$con->query("INSERT INTO eleve VALUES('$matricule','$nom','$post','$prenom','$sexe','$lieu','$datnais','normal','humanité','$classe','$section','$dat', 'valide', '$annee')");

	$type="eleve";
	
	$req_connexion=$con->query("INSERT INTO connexion (username, pswrd, type) VALUES ('$matricule', '1234', '$type') ");

		header("location: new_eleve.php");

}

if (isset($_POST['btn_enseignant'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$datnais=addslashes($_POST['datnais']);
	$lieu=addslashes($_POST['lieunais']);
	$dat=date("Y-m-d");
	$pswrd="1234";
		$matricule=substr($nom, 0, 3)."".rand(1, 1000)."".rand(1, 1000);

	$req=$con->query("INSERT INTO enseignant VALUES('$matricule','$nom','$post','$prenom','$sexe','$lieu','$datnais', 'valide')");

	$type="enseignant";
	$req_salaire=$con->query("INSERT INTO salaire  VALUES ('$matricule', '0', '0', '0', '0', '0', 'USD', '$annee','$type')");

	$req_connexion=$con->query("INSERT INTO connexion (username, pswrd, type) VALUES ('$matricule', '1234', '$type') ");

		header("location: new_eleve.php");

}

if (isset($_POST['btn_admin'])) {
	// code...
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$datnais=addslashes($_POST['datnais']);
	$lieu=addslashes($_POST['lieunais']);
	$dat=date("Y-m-d");
	$pswrd="1234";
		$matricule=substr($nom, 0, 3)."".rand(1, 1000)."".rand(1, 1000);

	$req=$con->query("INSERT INTO administratif VALUES('$matricule','$nom','$post','$prenom','$sexe','$lieu','$datnais', 'valide')");

	$type="administratif";
	
	$req_connexion=$con->query("INSERT INTO connexion (username, pswrd, type) VALUES ('$matricule', '1234', '$type') ");
$req_salaire=$con->query("INSERT INTO salaire  VALUES ('$matricule', '0', 'USD', '$annee','$type')");

		header("location: new_eleve.php");

}

if (isset($_POST['btn_frais'])) {
		// code...
			$lib=addslashes($_POST['lib']);
			$premiere=addslashes($_POST['premiere']);
			$deuxieme=addslashes($_POST['deuxieme']);
			$troisieme=addslashes($_POST['troisieme']);
			$devise=addslashes($_POST['devise']);
			$categorie=addslashes($_POST['categorie']);
			$cycle=addslashes($_POST['cycle']);
			$classe=addslashes($_POST['classe']);
			$section=addslashes($_POST['section']);
			$req=$con->query("INSERT INTO frais (lib, categorie,premiere,deuxieme, troisieme, devise,  annee, cycle, classe, section) VALUES ('$lib', '$categorie', '$premiere', '$deuxieme','$troisieme','$devise', '$annee', '$cycle', '$classe', '$section')");
			header("location: new_frais.php");
	}
	
if (isset($_POST['btn_update_photo_enseignant'])) {
		// code...
	$matricule=addslashes($_POST['matricule']);
	$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/photo/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $delete=$con->query("DELETE FROM photo WHERE matricule='$matricule'");
			$req=$con->query("INSERT INTO photo (matricule, logo) VALUES ('$matricule', '$nomDestination')");		
				header("location: parametre_enseignant.php");
	}

	if (isset($_POST['btn_update_photo_admin'])) {
		// code...
	$matricule=addslashes($_POST['matricule']);
	$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/photo/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $delete=$con->query("DELETE FROM photo WHERE matricule='$matricule'");
			$req=$con->query("INSERT INTO photo (matricule, logo) VALUES ('$matricule', '$nomDestination')");		
				header("location: parametre_admin.php");
	}
	if (isset($_POST['btn_update_eleve'])) {
	// code...
	$matricule=addslashes($_POST['matricule']);
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$datnais=addslashes($_POST['datnais']);
	$lieu=addslashes($_POST['lieu']);
	$dat=date("Y-m-d");
	$req=$con->query("UPDATE eleve SET  nom='$nom', post='$post', prenom='$prenom', sexe='$sexe', lieu='$lieu', datnais='$datnais' WHERE matricule='$matricule'");


		header("location: parametre_eleve.php");

}
if (isset($_POST['btn_update_enseignant'])) {
	// code...
	$matricule=addslashes($_POST['matricule']);
	$nom=addslashes($_POST['nom']);
	$post=addslashes($_POST['post']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$datnais=addslashes($_POST['datnais']);
	$lieu=addslashes($_POST['lieu']);
	$dat=date("Y-m-d");
	$req=$con->query("UPDATE enseignant SET  nom='$nom', post='$post', prenom='$prenom', sexe='$sexe', lieu='$lieu', datnais='$datnais' WHERE matricule='$matricule'");


		header("location: parametre_enseignant.php");

}

if (isset($_POST['btn_cours'])) {
		// code...
		$lib=addslashes($_POST['lib']);
		$section=addslashes($_POST['section']);
		$cycle=addslashes($_POST['cycle']);
		$classe=addslashes($_POST['classe']);
		$return=addslashes($_POST['return']);
		$req=$con->query("INSERT INTO cours (lib, cycle, classe, section, annee) VALUES ('$lib', '$cycle', '$classe', '$section', '$annee') ");
		header("location: $return.php");
	}
	if (isset($_POST['btn_role'])) {
		// code...
		$matricule=addslashes($_POST['matricule']);
		$role=addslashes($_POST['role']);
		$del=$con->query("DELETE FROM role WHERE  matricule='$matricule'");
		$req=$con->query("INSERT INTO role VALUES ('$matricule', '$role')");
		header("location: new_role.php");
	}

	if (isset($_POST['btn_role_concepteur'])) {
		// code...
		$matricule=addslashes($_POST['matricule']);
		$role=addslashes($_POST['role']);
		$del=$con->query("DELETE FROM role WHERE  matricule='$matricule'");
		$req=$con->query("INSERT INTO role VALUES ('$matricule', '$role')");
		header("location: new_role_concept.php");
	}
	if (isset($_POST['btn_communique_agent'])) {
	
	$titre=addslashes($_POST['titre']);
	$description=$_POST['description'];
	$cat=addslashes($_POST['categorie']);
	$dat=date("Y-m-d");
	$fichier="#";
	if (isset($_FILES['logo'])) {
		// code...
			$logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/pdf_communique/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);

 if ($result==TRUE) {
      	// code...
      	$fichier=$nomDestination;
      }	}
	$req=$con->query("INSERT INTO communique_agent (titre, description,fichier, categorie, annee, dat, users, statut) VALUES ('$titre', '$description','$fichier', '$cat', '$annee', '$dat', '$users', 'valide')");
	$return=addslashes($_POST['return']);
	header("location: add_communique_tous_role.php");
}


if (isset($_POST['btn_courr_ent_dg'])) {
	
	$exp=addslashes($_POST['exp']);
	$resume=$_POST['resume'];
	$observ=$_POST['obs'];
	$direction=addslashes($_POST['direction']);
	$dat=date("Y-m-d");
	$ane=date("Y");

	$crgm="CRGM/";
	$id=$con->query("SELECT * FROM courrier_entrent");
	$idord=$id->fetch_assoc();
	$ref= $crgm."".$direction."/".$idord."/".$ane;

	$fichier="#";
	if (isset($_FILES['fichier'])) {
		// code...
			$logo=$_FILES['fichier'];
      $nomOrigine=$_FILES['fichier']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/pdf_courrier/";
      $result=move_uploaded_file($_FILES["fichier"]["tmp_name"],$repertoireDestination.$nomDestination);

 if ($result==TRUE) {
      	// code...
      	$fichier=$nomDestination;
      }	}
	$req=$con->query("INSERT INTO courrier_entrent (dat, exp,resume, obs, fichier, ref, direction, user,annee) VALUES ('$dat', '$exp','$resume', '$observ','$nomDestination', '$ref','$direction','$users', '$annee')");
	$return=addslashes($_POST['return']);
	header("location: courrier_entrant_dg.php");
}

if (isset($_POST['btn_courr_sortant'])) {
	
	$destinataire=addslashes($_POST['dest']);
	$resume=$_POST['resume'];
	$observ=$_POST['obs'];
	$direction=addslashes($_POST['direction']);
	$dat=date("Y-m-d");
	$ane=date("Y");

	$crgm="CRGM/";
	$id=$con->query("SELECT * FROM courrier_sortant");
	$idord=$id->fetch_assoc();
	$ref= $crgm."".$direction."/".$idord."/".$ane;

	$fichier="#";
	if (isset($_FILES['fichier'])) {
		// code...
			$logo=$_FILES['fichier'];
      $nomOrigine=$_FILES['fichier']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/pdf_courrier/";
      $result=move_uploaded_file($_FILES["fichier"]["tmp_name"],$repertoireDestination.$nomDestination);

 if ($result==TRUE) {
      	// code...
      	$fichier=$nomDestination;
      }	}
	$req=$con->query("INSERT INTO courrier_sortant (dat, dest,resume, obs, fichier, ref, direction, user,annee) VALUES ('$dat', '$destinataire','$resume', '$observ','$nomDestination', '$ref','$direction','$users', '$annee')");
	$return=addslashes($_POST['return']);
	header("location: courrier_sortant_dg.php");
}


?>