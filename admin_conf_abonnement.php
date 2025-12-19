<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>SYGIE</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="assets/img/grise.jpg"/>

	<!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script>
	
<?php 
require("base.php");
require("variable.php");
?>
	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">
	<!--   Core JS Files   -->
	<script src="assets/js/core/jquery.3.2.1.min.js"></script>
	<script src="assets/js/core/popper.min.js"></script>
	<script src="assets/js/core/bootstrap.min.js"></script>

	<!-- jQuery UI -->
	<script src="assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
	<script src="assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

	<!-- jQuery Scrollbar -->
	<script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>


	<!-- Chart JS -->
	<script src="assets/js/plugin/chart.js/chart.min.js"></script>

	<!-- jQuery Sparkline -->
	<script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

	<!-- Chart Circle -->
	<script src="assets/js/plugin/chart-circle/circles.min.js"></script>

	<!-- Datatables -->
	<script src="assets/js/plugin/datatables/datatables.min.js"></script>

	<!-- Bootstrap Notify -->
	<script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

	<!-- jQuery Vector Maps -->
	<script src="assets/js/plugin/jqvmap/jquery.vmap.min.js"></script>
	<script src="assets/js/plugin/jqvmap/maps/jquery.vmap.world.js"></script>

	<!-- Sweet Alert -->
	<script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

	<!-- Atlantis JS -->
	<script src="assets/js/atlantis.min.js"></script>

	<!-- Atlantis DEMO methods, don't include it in your project! 
	<script src="assets/js/setting-demo.js"></script>
	<script src="assets/js/demo.js"></script>
	-->

</head>
<body>
	<?php
 if (isset($_POST['btn'])) {
    // code...
$ecole=addslashes($_POST['ecole']);
$n=addslashes($_POST['nombrejr']);
$number=$n*30;
  $dat=date('Y-m-d');
  $req_ab=$con->query("SELECT * FROM abonnement WHERE ecole='$ecole' AND dat>'$dat' AND statut LIKE'%valide%' ORDER BY id DESC");
  $rep=$req_ab->fetch_assoc();
  $l=$rep['dat'];
  $fit=date('Y-m-d', strtotime("$l +1 day"));
  $fin=$fit;
 // $number=(int)$numberd+1;
$datdeb=$fit;
$datfin=date('Y-m-d', strtotime("$fin +$number day"));
$datfinr=date('Y-m-d', strtotime("$l +$number day"));
//LIBERER L'ESPACE
//$req_lib=$con->query("DELETE FROM abonnement WHERE entreprise='$entreprise'");
//
$start_date = date_create($datdeb);
$end_date   = date_create($datfin); 
$interval = DateInterval::createFromDateString('1 day');
$daterange = new DatePeriod($start_date, $interval ,$end_date);
$nbrjr=0;
$valide=addslashes("valide");
 foreach($daterange as $date1){
   $dt=$date1->format('Y-m-d');
       // echo $date1->format('Y-m-d').'<br>';
   $re=$con->query("INSERT INTO abonnement (ecole, dat, statut) VALUES ('$ecole', '$dt', '$valide')");
   $nbrjr++;
    }
 //$red=$con->query("INSERT INTO abonnement (entreprise, dat, statut) VALUES ('$entreprise', '$datfin', '$valide')");

 $archive=$con->query("INSERT INTO historique (ecole, nbrjr, datdeb, datfin, statut) VALUES ('$ecole', '$nbrjr', '$datdeb', '$datfinr', '$valide')");
  // code... 
  echo "<script type='text/javascript'>
	swal('Activé !', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});

</script>";

}

if (isset($_POST['btn_active'])) {
  // code...
  $ecole=addslashes($_POST['ecole']);
  $req_up=$con->query("UPDATE abonnement SET statut='valide' WHERE ecole='$ecole' AND statut='en attente'");
   $req_up=$con->query("UPDATE historique SET statut='valide' WHERE ecole='$ecole' AND statut='en attente'");
   $req_up=$con->query("UPDATE paiement_abonnement SET statut='valide' WHERE ecole='$ecole' AND statut='en attente'");

   
echo "<script type='text/javascript'>
	swal('Activé !', {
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
					<img src="assets/img/logo.png" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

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


						

<?php require("raccourcis_externe.php"); ?>
					
					



						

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

<?php require("menu_admin.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">
				
				<div class="page-inner mt--5">
					<br><br>

<div class="page-header">
						<h4 class="page-title">Création</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="admin_session.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Abonnement </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
							
					<?php  

if (!isset($_POST['rec'])) {
	// code...



?>
                    <h4 class="card-title">Voir la liste école </h4>
					<form method="POST" action="">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
                                       
                                           
											<div class="form-group">
												<label for="email2">Rechercher une école</label>
												<input type="text" class="form-control" id="nom_rec" placeholder="Tapez le nom de l'école" name="nom_rec" required>
												
											</div>
                                            
											
											
                                            
                                            
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="rec" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Rechercher </button>
									<!--<button class="btn btn-danger" onclick="javascript:window.location.href='ecole.php'">Annuler</button>
--></div>
							</div>
						</div>
					</div>
</form>

<?php }else{

$nom_rec=addslashes($_POST['nom_rec']);



?>

<h4 class="card-title">RESULTAT DE LA RECHERCHE </h4>

<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">N°</th>
            <th scope="col">Nom de l'école </th>
            <th scope="col">Statut  </th>
             <th scope="col">Activer</th>
											</tr>
										</thead>
										<tbody>
											<?php $req_sel=$con->query("SELECT * FROM ecole WHERE id LIKE '%$nom_rec%' ORDER BY id DESC");
$nbr=1;
while ($etab=$req_sel->fetch_assoc()) {
   // code...
   $contact=addslashes($etab['id']);
   $req_ab=$con->query("SELECT * FROM abonnement WHERE ecole='$contact' ORDER BY id DESC");
   $data=$req_ab->fetch_assoc();
   

  ?>
  <tr>
            <td><?php echo $nbr;  ?></td>
              <td><?php echo $etab['lib']??"pas des données";  ?></td>
                <td><?php if (isset($data['dat'])) {
                  // code...
                  echo "Activé jusqu'au ".$data['dat']??""." ".$data['statut']??"";
                } else{
                  echo 'pas des données';
                }  ?>
                  
<?php if ($data['statut']=="en attente") {
  // code...
  $entreprise=$data['ecole'];
  $r=$con->query("SELECT * FROM abonnement WHERE ecole='$entreprise'  AND statut LIKE'%attente%' ORDER BY id DESC");
  $p=0;
  while ($dc=$r->fetch_assoc()) {
    // code...
    $p++;
  }
  ?>
<form id="formID" action="" method="POST" enctype="multipart/form-data"><input name="ecole" type="hidden" value="<?php echo $etab['id'];  ?>" />
         
              </div><br>  <div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn_active" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Activer <?php if ($p>1) {
                // code...
                
                echo $p." jours";
              }else {
                echo $p." jour";
              } ?></button>
								</div>   </form>

<?php }
 ?>
                </td>
                <td> <form id="formID" action="" method="POST" enctype="multipart/form-data"><input name="ecole" type="hidden" value="<?php echo $etab['id'];  ?>" />
          <label class="">Nombre de mois : <span style="color:red; font-weight: bold; font-family: Arial, sans-serif ;">(*)</span></label>
              <div class="input-group">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                  <input name="nombrejr" type="number" value="1" placeholder="" class="form-control validate[required]" required />
              </div><br>
              <div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter</button>
								</div> 
               </form>   </td>
               
                 
        </tr>  
<?php  $nbr++; } ?>
										</tbody>
									</table></div>
<?php 

}?>










					<br><br>
					<h4 class="card-title">Liste des écoles </h4>
					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">N°</th>
            <th scope="col">Nom de l'école </th>
            <th scope="col">Statut  </th>
             <th scope="col">Activer</th>
											</tr>
										</thead>
										<tbody>
											<?php $req_sel=$con->query("SELECT * FROM ecole  ORDER BY id DESC");
$nbr=1;
while ($etab=$req_sel->fetch_assoc()) {
   // code...
   $contact=addslashes($etab['id']);
   $req_ab=$con->query("SELECT * FROM abonnement WHERE ecole='$contact' ORDER BY id DESC");
   $data=$req_ab->fetch_assoc();
   

  ?>
  <tr>
            <td><?php echo $nbr;  ?></td>
              <td><?php echo $etab['lib']??"pas des données";  ?></td>
                <td><?php if (isset($data['dat'])) {
                  // code...
                  echo "Activé jusqu'au ".$data['dat']??""." ".$data['statut']??"";
                } else{
                  echo 'pas des données';
                }  ?>
                  
<?php if ($data['statut']=="en attente") {
  // code...
  $entreprise=$data['ecole'];
  $r=$con->query("SELECT * FROM abonnement WHERE ecole='$entreprise'  AND statut LIKE'%attente%' ORDER BY id DESC");
  $p=0;
  while ($dc=$r->fetch_assoc()) {
    // code...
    $p++;
  }
  ?>
<form id="formID" action="" method="POST" enctype="multipart/form-data"><input name="ecole" type="hidden" value="<?php echo $etab['id'];  ?>" />
         
              </div><br>  <div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn_active" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Activer <?php if ($p>1) {
                // code...
                
                echo $p." jours";
              }else {
                echo $p." jour";
              } ?></button>
								</div>   </form>

<?php }
 ?>
                </td>
                <td> <form id="formID" action="" method="POST" enctype="multipart/form-data"><input name="ecole" type="hidden" value="<?php echo $etab['id'];  ?>" />
          <label class="">Nombre de mois : <span style="color:red; font-weight: bold; font-family: Arial, sans-serif ;">(*)</span></label>
              <div class="input-group">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                  <input name="nombrejr" type="number" value="1" placeholder="" class="form-control validate[required]" required />
              </div><br>
              <div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter</button>
								</div> 
               </form>   </td>
               
                 
        </tr>  
<?php  $nbr++; } ?>
										</tbody>
									</table></div>


					
					
					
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
	
</body>
</html>