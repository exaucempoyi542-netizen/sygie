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
// ABONNEMENT
$ecole=addslashes($_SESSION["username"]);
  $dat=date('Y-m-d');
  $req_ab=$con->query("SELECT * FROM abonnement WHERE ecole='$ecole' AND dat>'$dat' AND statut LIKE'%valide%' ORDER BY id DESC");
  $rep=$req_ab->fetch_assoc();
 

  require('head_ecole.php');
	?>
<body>
	<?php
 if (isset($_POST['btn'])) {
    // code...
$ecole=addslashes($_POST['ecole']);
$number=addslashes($_POST['nombrejr']);
  $dat=date('Y-m-d');
  $req_ab=$con->query("SELECT * FROM abonnement WHERE ecole='$ecole' AND dat>'$dat' AND statut LIKE'%valide%' ORDER BY id DESC");
  $rep=$req_ab->fetch_assoc();
  $l=$rep['dat']??"";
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
$valide=addslashes("en attente");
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
	swal('Ajouté !', {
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

<ul class="nav nav-primary">
					<li class="nav-item active">
							<a href="ecole.php">
								<i class="fas fa-home"></i>
								<p>Accueil</p>
							</a>
						</li>

						<li class="nav-item active">
							<a href="deconnexion.php">
								<i class="fas fa-home"></i>
								<p>Deconnexion</p>
							</a>
						</li>

						
							</ul>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<div class="main-panel">
			<div class="content">
				<div class="panel-header bg-primary-gradient">
					<div class="page-inner py-5">
						<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
							<div>
								<h2 class="text-white pb-2 fw-bold"><?php echo $nom_ecole;?></h2>
							<h5 class="text-white op-7 mb-2"><?php echo $annee_encours;?> </h5>
							</div>
							<div class="ml-md-auto py-2 py-md-0">
								<marquee><h5 class="text-white op-7 mb-2"><?php echo $ecole_artmin;?> </h5></marquee>
							</div>
						</div>
					</div>
				</div>
				<div class="page-inner mt--5">
	
<?php
$req_acquisition=$con->query("SELECT * FROM acquisition WHERE ecole='$id_ecole'");
$data_acquisition=$req_acquisition->fetch_assoc();
if (isset($acquisition['montant']) && $acquisition['statut']=="valide") {
	# code...

 ?>

<br><br>
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
										<thead>
            <th scope="col">N°</th>
            <th scope="col">Nom</th>
            <th scope="col">Statut</th>
            <th scope="col">Activer</th>
            <th scope="col">Activer auprès d'un agent</th>
          </tr> 
          </thead>
										<tbody>
<?php $req_sel=$con->query("SELECT * FROM ecole WHERE id='$id_ecole'  ORDER BY id DESC");
$nbr=1;
while ($etab=$req_sel->fetch_assoc()) {
   // code...
   $req_ab=$con->query("SELECT * FROM abonnement WHERE ecole='$id_ecole' ORDER BY id DESC");
   $data=$req_ab->fetch_assoc();
 
  ?>
  <tr>
              <td><?php echo $nbr;  ?></td>
              <td><?php echo $etab['lib']??"pas des données";  ?></td>
                <td><?php if (isset($data['dat'])) {
                  // code...
                  echo "Activé jusqu'au ".$data['dat']." ".$data['statut'];
                } else{
                  echo 'pas des données';
                }
                $req_attente=$con->query("SELECT * FROM abonnement WHERE ecole='$id_ecole' AND statut='en attente' ORDER BY id DESC");
                $nbr_attente=0;
                while ($rd=$req_attente->fetch_assoc()) {
                	// code...
                	$nbr_attente++;
                }

                  ?>
                  	<a href="">
                  		<?php if ($nbr_attente>0) {
                  			// code...
                  			echo "Veuillez activer ".$nbr_attente;
                  		}
                  		?>
                  	</a>
                  </td>
                <td> <form id="formID" action="" method="POST" enctype="multipart/form-data"><input name="ecole" type="hidden" value="<?php echo $etab['id'];  ?>" />
          <label class="">Nombre de jour : <span style="color:red; font-weight: bold; font-family: Arial, sans-serif ;">(*)</span></label>
              <div class="input-group">
                  <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
                  <input name="nombrejr" type="number" value="1" placeholder="" class="form-control validate[required]" required />
              </div><br> <div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter</button>
								</div> </form>   </td>
                
              <td><a href="https://wa.me/243828632699" title="Contacter"><i class="flaticon-customer-support" style="font-size:26px"></i></a></td> 
                
        </tr>  
<?php  $nbr++; } ?>
</tbody>
      </table> 
</div>

<?php }else{
	# code...
	echo '<script>
	window.location.href="ecole_acquisition.php";
	 </script>';
	//header("location: ecole_acquisition.php");
	?>


	<?php
} ?>













					
					
					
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
	<!--annonce adsens -->

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4214754254543874"
     crossorigin="anonymous"></script>
<!-- SYGIE -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-4214754254543874"
     data-ad-slot="1894645601"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
</body>
</html>