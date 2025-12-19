<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
require("variable_ecole.php");
require("head_ecole.php");
	?>

<body>
<?php  
$table_dette_frais=$con->query("CREATE TABLE IF NOT EXISTS dette_frais (id int(11) not null auto_increment primary key, id_eleve varchar(555), nom varchar(555),post varchar(555),prenom varchar(555),sexe varchar(555),total_frais varchar(255),montant_paye varchar(255), dette varchar(255), devise varchar(555), annee varchar(255), ecole varchar(255), classe varchar(255), cycle varchar(255), options varchar(255), section varchar(255))");

$table_paiement_dette=$con->query("CREATE TABLE IF NOT EXISTS paiement_dette (id int(11) not null auto_increment primary key, id_dette varchar(555), eleve varchar(222), montant varchar(255), devise varchar(255),  date_paie varchar(255),ecole varchar(255))");
if (isset($_POST['valider'])) {
	// code...
$eleve=addslashes($_POST['eleve']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);

	
	$insert=$con->query("UPDATE eleve SET statut='on' WHERE id='$eleve'");

   
echo "<script type='text/javascript'>
	swal(' Validé !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}
if (isset($_POST['invalider'])) {
	// code...
$eleve=addslashes($_POST['eleve']);
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']);

	// code...
	$insert=$con->query("UPDATE eleve SET statut='off' WHERE id='$eleve'");

   
echo "<script type='text/javascript'>
	swal(' Invalidé !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";
}
 ?>	
	<div class="loader-bg">
      <div class="loader-bar">
      </div>
   </div>
	<div class="wrapper">
		<div class="main-header">
			<!-- Logo Header -->
			<div class="logo-header" data-background-color="blue">
				
				<a href="" class="logo">
					<img src="logo_ecole/<?php echo $ecole_logo;?>" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

				</a>
				<button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon">
						<i class="icon-menu"></i>
					</span>
				</button>
				<button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
				<div class="nav-toggle">
					<button class="btn btn-toggle toggle-sidebar">
						<i class="icon-menu"></i>
					</button>
				</div>
			</div>
			<!-- End Logo Header -->

			<!-- Navbar Header -->
			<nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">
				
				<div class="container-fluid">
					<div class="collapse" id="search-nav">
						<form class="navbar-left navbar-form nav-search mr-md-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<button type="submit" class="btn btn-search pr-1">
										<i class="fa fa-search search-icon"></i>
									</button>
								</div>
								<input type="text" placeholder="Search ..." class="form-control">
							</div>
						</form>
					</div>
					<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
						<li class="nav-item toggle-nav-search hidden-caret">
							<a class="nav-link" data-toggle="collapse" href="#search-nav" role="button" aria-expanded="false" aria-controls="search-nav">
								<i class="fa fa-search"></i>
							</a>
						</li>


						

<?php require("raccourcis_ecole.php"); ?>
					
					



						

					</ul>
				</div>
			</nav>
			<!-- End Navbar -->
		</div>

		<!-- Sidebar -->
		<div class="sidebar sidebar-style-2">			
			<div class="sidebar-wrapper scrollbar scrollbar-inner">
				<div class="sidebar-content">
					
<!-- require menu -->

<?php require("menu_ecole.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">
				
				<div class="page-inner mt--5">
					<br><br>
<?php 
$id_eleve=addslashes($_GET['id']);
$annant=addslashes($_GET['annee']);
/*$classant=addslashes($_GET['classant']);
$sectionant=addslashes($_GET['sectionant']); 
$optionsant=addslashes($_GET['optionsant']); */


/*$annnv=addslashes($_GET['annnv']);
$cyclenv=addslashes($_GET['cyclenv']);
$classenv=addslashes($_GET['classenv']);
$sectionnv=addslashes($_GET['sectionnv']); 
$optionsnv=addslashes($_GET['optionsnv']); */

         
if (isset($_POST['migration'])) {
	$matricule=addslashes($_POST['matricule']);
	$nom=$_POST['nom'];
	//$id=substr($nom, 0,3).date("is");
	$id_majuscule=$_POST['eleve'];
	$post=$_POST['post'];
	$prenom=$_POST['prenom'];
	$sexe=$_POST['sexe'];
	$lienais=$_POST['lienais'];
	$datnais=$_POST['datnais'];
	$statut=$_POST['statut'];
	$categorie=$_POST['categorie'];
	$id=$_POST['eleve'];
	//$pswrd="1234";

	
	$annee=$_POST['annnv'];
	$classe=$_POST['classnv'];
	$cycle=$_POST['cyclnv'];
	$section=$_POST['section'];
	$option=$_POST['option'];
	$dat=date("Y-m-d");

	$sectionant=$_POST['sectionant'];
	$optionsant=$_POST['optionsant'];
	$classant=$_POST['classant'];
	$cyclant=$_POST['cyclant'];
	$annant=$_POST['annant'];
		$datant=$_POST['datant'];

//$req
$req_eleve=$con->query("SELECT * FROM hist_eleve WHERE nom='$nom' AND post='$post' AND prenom='$prenom' AND ecole='$id_ecole' AND cycle='$cyclant' AND section='$sectionant' AND options='$optionsant' AND classe='$classant' AND datnais='$datant' AND annee='$annant'");
	$data_eleve=$req_eleve->fetch_assoc();
	if (isset($data_eleve['datnais'])) {
		
		echo "<script type='text/javascript'>
		swal(' Eleve'.$nom.' '.$post.' '.$prenom.' existe déjà dans cette école !', {
							icon : 'success',
							buttons: {        			
								confirm: {
									className : 'btn btn-success'
								}
							},
						});
	
	</script>";
}else{

	$req_update_eleve=$con->query("UPDATE eleve SET cycle='$cycle', classe='$classe', annee='$annee', section='$section', options='$option', dat='$dat' WHERE id='$id'");

    $req_insert=$con->query("INSERT INTO hist_eleve (id,nom, post, prenom, sexe,lianais, datnais, cycle,classe,section, options, ecole,dat,annee,statut, categorie) VALUES ('$id','$nom','$post','$prenom','$sexe','$lienais','$datnais','$cyclant','$classant','$sectionant','$optionsant','$id_ecole','$datant', '$annant', '$statut', '$categorie')");

    $req_frais=$con->query("SELECT * FROM frais WHERE categorie='$categorie' AND classe='$classant' AND cycle='$cyclant' AND ecole='$id_ecole' AND annee='$annant' AND section='$sectionant'  AND ecole='$id_ecole' AND annee='$annant'");
$total_frais=0;
$devise_frais="";
while ($frais=$req_frais->fetch_assoc()) {
	
	$total_frais=$total_frais+(int)$frais['premiere'];
	$total_frais=$total_frais+(int)$frais['deuxieme'];
	$total_frais=$total_frais+(int)$frais['troisieme'];
	$devise_frais=$frais['devise'];
}
/*
Paiement 
*/

$req_paiement=$con->query("SELECT * FROM recu WHERE matricule='$matricule' AND annee='$annant'");

$montant_paiement=0;
$devise="";
while ($paiement=$req_paiement->fetch_assoc()) {

	$montant_paiement=$montant_paiement+(int)$paiement['montantpercu'];
	$devise=$paiement['devise'];
}
$reste=$total_frais-$montant_paiement;

if ($reste>0) {
	
	$insert=$con->query("INSERT INTO dette_frais(id_eleve, nom, post, prenom, sexe, total_frais, montant_paye, dette, devise, annee, ecole, classe, cycle, options,section) VALUES ('$matricule', '$nom', '$post', '$prenom', '$sexe', '$total_frais', '$montant_paiement', '$reste', '$devise_frais', '$annant', '$id_ecole', '$classant', '$cyclant', '$optionsant','$sectionant')");
}

/*
Autres frais...
*/
$total_autre_frais=0;
$devise_autre_frais="";
$req_autre_frais=$con->query("SELECT * FROM autres_frais WHERE classe='$classant' AND cycle='$cyclant' AND section='$sectionant' AND options='$optionsant' AND ecole='$id_ecole' AND annee='$annant'");
while ($autre_frais=$req_autre_frais->fetch_assoc()) {
	
	$total_autre_frais=$total_frais+(int)$autre_frais['montant'];
	$devise_autre_frais=$autre_frais['devise'];
}
/*
Traitement autres frais
*/
   
echo "<script type='text/javascript'>
		/*swal(' Eleve'.$annee.' '.$post.' '.$prenom.' est migré avec succès', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});*/
alert('".$annee." ".$id."');
</script>";
       
//}
    
}
}


//
?>
<div class="page-header">
						<h4 class="page-title">Migration</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="ecole.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							<li class="nav-item">
								<a href="ecole_migr_elev_rech.php"> ELEVE</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							
							
						</ul>
					</div>
				
					<!--<div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"> 
                                                
														
					<h4  style="color: blue;"   class="page-title">ANNEE ANTERIEUR <?php echo $annant;?> <br> 

CYCLE: <span style="color:brown;"> <?php 


echo $cyclant; ?></span><br>
CLASSE: <span style="color:brown;"> <?php echo utf8_decode($classant); ?></span><br>


		SECTION: <span style="color:brown;"> <?php echo $sectionant; ?></span><br>
OPTION: <span style="color:brown;"> <?php echo $optionsant; ?></span><br>
				
	
	

</h4>
Total Elève:<b><span style="color: red;"> 
                                                
                                               							
                                                <?php $req_all_elev=$con->query("SELECT * FROM eleve  WHERE  ecole='$id_ecole' AND classe='$classant' AND annee='$annant' AND cycle='$cyclant' AND options='$optionsant' AND section='$sectionant'");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>		 <span>---M:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_ele=$con->query("SELECT * FROM eleve  WHERE sexe='M' AND ecole='$id_ecole' AND classe='$classant' AND annee='$annant' AND cycle='$cyclant' AND options='$optionsant' AND section='$sectionant'");
                                           $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_ele->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
                                                         echo $nbr_elev_M;

                                                         ?> </span></b>

														<span>---F:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM eleve  WHERE sexe='F' AND ecole='$id_ecole' AND classe='$classant' AND annee='$annant' AND cycle='$cyclant' AND options='$optionsant' AND section='$sectionant' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b>
														 




														</div>

										<div class="card-tools">
                                        
										<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label">
													<i class="fa fa-pencil"></i>
												</span>
												Exporter
											</a>

											<a href="rapport/liste_eleve_classe.php" class="btn btn-info btn-border btn-round btn-sm">
												<span class="btn-label">
													<i class="fa fa-print"></i>
												</span>
												Imprimer
											</a>

											<form method="POST" action="rapport/rap_liste_eleve_classe.php">
					
						
							<input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
								
							<input name="section" value="<?php echo $section;?>" type="hidden">
								
							
								
								
									
									<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span> Imprimer</button>-->
									<!--<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="javascript:window.location.href=''"><i class="fa fa-pencil">Exporter</i></button>
														
				</form>

<h4  style="color: red;"   class="page-title">NOUVELLE ANNEE DE MIGRATION <?php echo $annnv;?> <br> 

CYCLE: <span style="color:brown;"> <?php echo $cyclenv; ?></span><br>
CLASSE: <span style="color:brown;"> <?php echo utf8_decode($classenv); ?></span><br>


		SECTION: <span style="color:brown;"> <?php echo $sectionnv; ?></span><br>
OPTION: <span style="color:brown;"> <?php echo $optionsnv; ?></span><br>
				
	
	

</h4>
Total Elève:<b><span style="color: red;"> 
                                                
                                               							
                                                <?php
                                                $new_classe=utf8_decode($classenv); $req_all_elev=$con->query("SELECT * FROM eleve  WHERE  ecole='$id_ecole' AND classe='$classenv' AND annee='$annnv' AND cycle='$cyclenv' AND options='$optionsnv' AND section='$sectionnv'");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>		 <span>---M:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_ele=$con->query("SELECT * FROM eleve  WHERE sexe='M' AND ecole='$id_ecole' AND classe='$classenv'  AND annee='$annnv' AND cycle='$cyclenv' AND options='$optionsnv' AND section='$sectionnv'");
                                           $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_ele->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
					
                                                         echo $nbr_elev_M;

                                                         ?> </span></b>

														<span>---F:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM eleve  WHERE sexe='F' AND ecole='$id_ecole' AND classe='$classenv' AND annee='$annnv' AND cycle='$cyclenv' AND options='$optionsnv' AND section='$sectionnv' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b>
														 
					
										</div>
									</div>
								</div>
								</div>

	<div>--><?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE id='$id_eleve' AND ecole='$id_ecole' AND statut='on' AND annee='$annant' ORDER BY nom ASC");
											
											$data_all_users=$req_all_users->fetch_assoc();
												
											?>
				
	
	<h4  style="color: blue;"   class="page-title">MIGRATION DE L'ELEVE <?php echo utf8_decode($data_all_users['nom']);?></h4>
	<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												
												<th scope="col">ID</th>
												<th scope="col">Noms </th>
										
												<th scope="col">Classe    </th>
												<th scope="col">Section/Option    </th>
												<th style="text-align: center;" scope="col" colspan="2">Actions </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE id='$id_eleve' AND ecole='$id_ecole' AND statut='on' AND annee='$annant' ORDER BY nom ASC");
											
											$data_all_users=$req_all_users->fetch_assoc();
											$classant=addslashes($data_all_users['classe']);
												
											?>
											<tr>
												
                                                <td><?php echo $data_all_users['id'];?> </td>
												<td><?php echo $data_all_users['nom'];?><br><?php echo $data_all_users['post'];?>
											<br><?php echo $data_all_users['prenom'];?>
											<br> Sexe: <?php echo $data_all_users['sexe'];?> 
											</td>
												<td><?php echo utf8_decode($data_all_users['classe']);?><br><?php echo $data_all_users['cycle'];?><br><?php echo "Annee :".$data_all_users['annee'];?> </td>
												  
												<td><?php echo "Section : ".$data_all_users['section'];?><br><?php echo "Option: ".$data_all_users['options'];?> </td>
												
													 
										
									
											


												 <td>

												 	<form method="POST" action="">
													<!--<input type="hidden" name="cycle" value="<?php echo $cyclenv;?>">
										<input type="hidden" name="classe" value="<?php echo $classenv;?>">
										<input type="hidden" name="section" value="<?php echo $sectionnv;?>">
										<input type="hidden" name="options" value="<?php echo $optionsnv;?>">-->
										<input type="hidden" name="categorie" value="<?php echo $data_all_users['categorie'];?>">
										<input type="hidden" name="matricule" value="<?php echo $data_all_users['id'];?>">
										<input type="hidden" name="nom" value="<?php echo $data_all_users['nom'];?>">
										<input type="hidden" name="post" value="<?php echo $data_all_users['post'];?>">
										<input type="hidden" name="prenom" value="<?php echo $data_all_users['prenom'];?>">
										<input type="hidden" name="lienais" value="<?php echo $data_all_users['lienais'];?>">
										<input type="hidden" name="datnais" value="<?php echo $data_all_users['datnais'];?>">
										<input type="hidden" name="id" value="<?php echo $data_all_users['id'];?>">
										<input type="hidden" name="sexe" value="<?php echo $data_all_users['sexe'];?>">
																	
												<!-- ancien eleve -->
										<input type="hidden" name="sectionant" value="<?php echo $data_all_users['section'];?>">
										<input type="hidden" name="optionsant" value="<?php echo $data_all_users['options'];?>">
										<input type="hidden" name="classant" value="<?php echo $classant;?>">
										<input type="hidden" name="cyclant" value="<?php echo $data_all_users['cycle'];?>">
										<input type="hidden" name="annant" value="<?php echo $annant;?>">
										<input type="hidden" name="datant" value="<?php echo $data_all_users['dat'];?>">
										<input type="hidden" name="statut" value="<?php echo $data_all_users['statut'];?>">
										<input type="hidden" name="categorieant" value="<?php echo $data_all_users['categorie'];?>">
										
										<!-- ancienne classe-->
										<input type="hidden" name="eleve" value="<?php echo $data_all_users['id'];?>">
                                        <div class="form-group">
												<label for="email2">Nouvelle année</label>

												<select class="form-control" name="annnv">
													<?php $req=$con->query("SELECT * FROM annee WHERE ecole='$id_ecole' AND statut='off'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>

                                            <script>
												function loadOption() {
													// body...
				
			var type = document.getElementById("section").value;
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_option.php?section=" + type, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("option").innerHTML = xhr.responseText;
                }else{
                	 document.getElementById("option").innerHTML = xhr.responseText;
                }
            };
            xhr.send();

            recupererCours();
												}

												function getclasse() {
													// body...
			var type = document.getElementById("cycle_ecole").value;
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_classe.php?cycle=" + type+"&ecole=<?php echo $id_ecole; ?>", true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("classe_ecole").innerHTML = xhr.responseText;
                }else{
                	 document.getElementById("classe_ecole").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
												}
												   
												window.load=()=>{
													getclasse();
												}

											</script>


                                            <div class="form-group">
												<label for="email2">Nouveau Cycle</label>
                                                <select  class="form-control" name="cyclnv" id="cycle_ecole" >
												
										       	<?php $req=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
											</div>

											<div class="form-group">
												<label for="email2">Nouvelle Classe</label>
                                               			<select class="form-control" name="classnv">
													<?php $req=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?> / <?php echo $data['cycle'] ?>
													</option>
													<?php  } ?>
												</select>
										
											</div>
											<div class="form-group">
												<label for="email2">Section </label>
												<select class="form-control" name="section">
													<option value="Aucune">Aucune</option>
													<?php $req=$con->query("SELECT * FROM section WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
											</div>
											<div class="form-group">
												<label for="email2">Option </label>
												<select class="form-control" name="option">
													<option value="Aucune">Aucune</option>
													<?php $req=$con->query("SELECT * FROM options WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
												
												
											</div>

										<button class="btn btn-success" name="migration">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											MIGRER L'élève
										</button>
									</form>
										</td>
										
												
											</tr>
											
										</tbody>
									</table></div>
									<div>

										</div>
											<div>
					
					<!--<h4  style="color: red;"   class="page-title">LISTE DES ELEVES MIGRER ANNEE SCOLAIRE  <?php echo $annnv;?> </h4>

					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th style="text-align: center;" scope="col" >Action</th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$new_classe=utf8_decode($classenv);
											$req_all_users=$con->query("SELECT * FROM hist_eleve  WHERE classe='$new_classe' AND cycle='$cyclenv' AND options='$sectionnv' AND ecole='$id_ecole' AND statut='on' AND annee='$annnv' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=eleve&return=ecole_migr_select"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												  
												 
                        
											</tr>
											<?php $num++; }  ?>
										</tbody>
									</table></div>-->
									<div>

										</div>
											<div>
					
					
				</div>
			</div>

			<?php require("footer.php"); ?>


		</div>
		
	
	</div>
	
	<script type="text/javascript">
		

		function partager() {
		// body...
	window.navigator.share({
  title: document.title,
  text: "Hello World",
  url: "https://developer.mozilla.org",
}); 
	}
	WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['assets/css/fonts.min.css']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});

	

	</script>
	<!--annonce adsens 

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874"
     crossorigin="anonymous"></script>

<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-4214754254543874"
     data-ad-slot="1894645601"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>

 SYGIE -->
</body>
</html>