<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("../base.php");
			require("../variable_ecole.php");

    $id=!empty($_GET['id']) ? trim($_GET['id']) : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title><?php echo $_SESSION["username"]; ?></title>

	<!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="../logo_ecole/<?php echo $ecole_logo;?>">
	<link rel="icon" type="image/png" sizes="32x32" href="../logo_ecole/<?php echo $ecole_logo;?>">
	<link rel="icon" type="image/png" sizes="16x16" href="../logo_ecole/<?php echo $ecole_logo;?>">
	<<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'UA-119386393-1');
	</script>
    <?php

if (isset($_POST['btn_grade'])) {
	// code...
	
	$motif=addslashes($_POST['motif']);
	$detail=addslashes($_POST['detail']);
	$montant=addslashes($_POST['montant']);
	$nom=addslashes($_POST['nom']);
	$devise=addslashes($_POST['devise']);
	$date=addslashes($_POST['dat']);
	
	
	
	

    $req_update_provlnce=$con->query("UPDATE caisse SET motif='$motif', detail='$detail', montant='$montant', devise='$devise', nom='$nom', dat='$date' WHERE id='$id'");


   
	echo '<script type="text/javascript">
	window.alert("Motif modifié avec succès");
	</script>';

       

   header("location:ecole_caisse_entre_list.php"); 
}
?>	
</head>
<body>
	

<?php require("ecole_nav.php"); ?>
	<div class="left-side-bar">
	<?php require('logo_menu.php');?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			
	<?php require("menu_ecole.php");
			 ?>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20">
        <div class="min-height-200px">
		<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Gestion caisse </h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../ecole.php">Accueil</a></li>
									<li class="breadcrumb-item"><a href="ecole_accueil.php">Gestion caisse</a></li>
                                    <li class="breadcrumb-item"><a href="ecole_caisse_entre_list.php">Journal des recettes</a></li>
									
									
									
									<li class="breadcrumb-item active" aria-current="page">Editer  <?php 
                                    $req_update=$con->query("SELECT * FROM caisse WHERE id='$id'");
                                        $data_update=$req_update->fetch_assoc();
                                        $lib=$data_update['motif'];
										$deposant=$data_update['nom'];
										$detail=$data_update['detail'];
										$date=$data_update['dat'];
										$devise=$data_update['devise'];
										$montant=round($data_update['montant'],2);

                                        echo $lib." ---> Montant : ".round($montant,2)."".$devise;
                                    ?></li>
								</ol>
							</nav>
						</div>
						<div class="col-md-6 col-sm-12 text-right">
							<div class="dropdown">
								<a class="btn btn-primary dropdown-toggle" href="ecole_caisse_entre_list.php" role="button" >
									Retour 
								</a>
								<!--<div class="dropdown-menu dropdown-menu-right">
									<a class="dropdown-item" href="#">Export List</a>
									<a class="dropdown-item" href="#">Policies</a>
									<a class="dropdown-item" href="#">View Assets</a>
								</div>-->
							</div>
						</div>
					</div>
				</div>
                
		


				<div class="pd-20 card-box mb-30">
<h3 align="center">Modifier <?php echo $lib." de ".round($montant,2)."".$devise;?></h3><br/>
<form method="POST" enctype="multipart/form-data" action="">

	
							<label>Motif entrée</label>
								<div class="input-group custom">
				<select name="motif" class="form-control">
				<option value="<?php echo $lib;?>"> <?php echo $lib;?> </option>
				 	
				<?php $m=$con->query("SELECT * FROM motif WHERE operation='Entre'");
				while ($section=$m->fetch_assoc()) {
				 	// code...
 
				 	?>
				 	<option value="<?php echo $section['lib'];?>"> <?php echo $section['lib'];?> </option>
				 	<?php
				 } ?>
			</select>
			<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
								<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">Détail motif</label>						
	
		<div class="col-sm-12 col-md-10">
			<input value="<?php echo $detail;?>" name="detail" class="form-control" type="text"  >
		</div>
	</div>

	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Montant</label>
		<div class="col-sm-12 col-md-10">
			<input value="<?php echo $montant;?>" name="montant" class="form-control" type="text"  required>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Devise</label>
		<div class="col-sm-12 col-md-10">
			<select name="devise" class="form-control">
			<option value="<?php echo $devise;?>"><?php echo $devise;?></option>
				<option value="CDF">CDF</option>
				<option value="USD">USD</option>
			</select>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Déposant</label>
		<div class="col-sm-12 col-md-10">
			<input value="<?php echo $deposant;?>" name="nom" class="form-control" type="text"  required>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">date</label>
		<div class="col-sm-12 col-md-10">
			<input value="<?php echo $date;?>" name="dat" class="form-control" type="date"  required>
		</div>
	</div>


	<div class="form-group row">
			<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_grade" value="Modifier">
										
										
									</div>
									
									
								</div>
			</div>
	
</form>
							
</div>
				
				<div class="pd-20 card-box mb-30">
<h3 align="center"> Infos sur l'école</h3><br/>
<div class="profile-photo">
								<a href="modal" data-toggle="modal" data-target="#modal" class="edit-avatar"><i class="fa fa-eye"></i></a>
								<img src="../logo_ecole/<?php echo $ecole_logo;?>" alt="" class="avatar-photo">
								<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
									<div class="modal-dialog modal-dialog-centered" role="document">
										<div class="modal-content">
											<div class="modal-body pd-5">
												<div class="img-container">
													<img id="image" src="../logo_ecole/<?php echo $ecole_logo;?>" alt="Picture">
												</div>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-default" data-dismiss="modal">Fermer</button>
											</div>
										</div>
									</div>
								</div>
							</div>

							<h5><?php echo $nom_ecole;?> </h5><br/>
							<h5>Province/Ville: <?php echo $ecole_province;?> </h5><br/>
                            <h5>Territoire/commune: <?php echo $ecole_commune;?> </h5><br/>
							<h5>Adresse: <?php echo $ecole_adresse;?> </h5><br/>
							<h5>Téléphone: <?php echo $ecole_tel;?> </h5><br/>






			</div>




			<?php require("footer.php"); ?>
		</div>
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script>
</body>
</html>