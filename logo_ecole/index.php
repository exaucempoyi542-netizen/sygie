<?php 
session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: ../index.php");
		exit();
	}
		require("../base.php");
		require("../variable_ecole.php");
		$province=addslashes($_SESSION["province"]);
		$commune=addslashes($_POST['commune']);
		$adresse=addslashes($_SESSION["adresse"]);
		$tel=addslashes($_POST['tel']);
		$artmin=addslashes($_SESSION["artmin"]);
	  $logo=$_FILES['logo'];
      $nomOrigine=$_FILES['logo']['name'];
      $nomDestination=date("Ydmhs").$nomOrigine;
      $repertoireDestination=dirname(__FILE__)."/";
      $result=move_uploaded_file($_FILES["logo"]["tmp_name"],$repertoireDestination.$nomDestination);
      $release=$con->query("DELETE FROM info_ecole WHERE id='$user'");
      $req_insert=$con->query("INSERT INTO info_ecole  VALUES ('$id_ecole', '$province', '$commune', '$adresse', '$tel', '$artmin', '$nomDestination')");
      header("location: ../ecole_info.php");
      ?>
