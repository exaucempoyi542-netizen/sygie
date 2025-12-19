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
require("variable_enseignant.php");
//$id=!empty($_GET['id']) ? trim($_GET['id']) : '';
?>
	<!-- CSS Files -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/atlantis.min.css">

	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="assets/css/demo.css">


</head>
<body>
	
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


						

<?php require("raccourcis_enseignant.php"); ?>
					
					



						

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

<?php require("menu_enseignant.php"); ?>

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

$id=addslashes($_GET['id']); 

$annee=addslashes($_GET['annee']); 

$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id'");
$data=$req_eleve->fetch_assoc();
            $nom=addslashes($data['nom']);
            $post=addslashes($data['post']);
            $prenom=addslashes($data['prenom']);
            $cycle=addslashes($data['cycle']);
            $classe=addslashes($data['classe']);
            $section=addslashes($data['section']);
            $option=addslashes($data['options']);


?>

<div class="page-header">
						<h4 class="page-title">Registre</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="enseignant.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="enseignant_registre.php">Menu</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="enseignant_registre_eleve.php">Registre eleve</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="enseignant_registre_eleve_mens.php">Registre annuel eleve</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href=""><?php echo $nom." ".$post." ".$prenom;?></a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
						</ul>
					</div>
				  
                                               							         
<br>


<div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title"><h4 class="page-title"> <span style="color:blue;">REGISTRE PRESENCE  ANNEE SCOLAIRE: </span> <?php echo $annee;?><br><hr>
Elève: <span style="color:brown;"><?php echo $nom." ".$post." ".$prenom; ?></span><br>                                                               
Cycle: <span style="color:brown;"><?php echo $cycle; ?></span><br>
Classe:<span style="color:brown;"><?php echo $classe; ?></span><br>
                <?php if ($cycle=="HUMANITE") {
                    ?>
                  Section:<span style="color:brown;"><?php echo $section; ?></span><br>
                    Option:<span style="color:brown;"><?php echo $option; ?></span><br>'
               <?php     
                }        
                ?>
    </h4>
														
														
														</div>
										<div class="card-tools">
                                        
											<!--<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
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
											</a>-->

											<form method="POST" action="rapport/rap_regist_eleve_annuel.php">
					
						
							<input name="id" value="<?php echo $id;?>" type="hidden">
                            <input name="cycle" value="<?php echo $cycle;?>" type="hidden">
							<input name="classe" value="<?php echo $classe;?>" type="hidden">
							<input name="annee" value="<?php echo $annee;?>" type="hidden">
							<input name="section" value="<?php echo $section;?>" type="hidden">
                            <input name="option" value="<?php echo $option;?>" type="hidden">
                            <input name="nom" value="<?php echo $nom;?>" type="hidden">
                            <input name="post" value="<?php echo $post;?>" type="hidden">
                            <input name="prenom" value="<?php echo $prenom;?>" type="hidden">
							
								
								
									
									<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
												<i class="fa fa-print"></i>
											</span> Imprimer</button>
									<!--<button class="btn btn-info btn-border btn-round btn-sm mr-2" onclick="javascript:window.location.href=''"><i class="fa fa-pencil">Exporter</i></button>
														-->
				</form>



										</div>
									</div>
								</div>
								</div>


						<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
                                        <th scope="col">MOIS</th>
								<th scope="col">JOURS PRESENT</th>
								<th scope="col">JOURS ABSENT</th>
                                <th scope="col">MOYENNE</th>
                                <th scope="col">STATUT</th>
								
								<!--<th scope="col">TOTAL MALADE</th>
								<th scope="col">TOTAL JOURS CONGES</th>-->
											</tr>
    
										</thead>
										
											
						<tbody>
                            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='09' AND annee='$annee'");
$nbr_present9=0;
$nbr_absent9=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present9++;
    }else{
        // code...
        $nbr_absent9++;
    }
}
            
            ?> 		 
                        <th>
                        Septembre

                                 </th>              
                        <th>
                        <?php echo $nbr_present9; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent9; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='10' AND annee='$annee'");
$nbr_present10=0;
$nbr_absent10=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present10++;
    }else{
        // code...
        $nbr_absent10++;
    }
}
            
            ?> 		 
                        <th>
                        Octobre

                                 </th>              
                        <th>
                        <?php echo $nbr_present10; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent10; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>

            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='11' AND annee='$annee'");
$nbr_present11=0;
$nbr_absent11=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present11++;
    }else{
        // code...
        $nbr_absent11++;
    }
}
            
            ?> 		 
                        <th>
                        Novembre

                                 </th>              
                        <th>
                        <?php echo $nbr_present11; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent11; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>	
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='12' AND annee='$annee'");
$nbr_present12=0;
$nbr_absent12=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present12++;
    }else{
        // code...
        $nbr_absent12++;
    }
}
            
            ?> 		 
                        <th>
                        Décembre

                                 </th>              
                        <th>
                        <?php echo $nbr_present12; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent12; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>			

            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='01' AND annee='$annee'");
$nbr_present1=0;
$nbr_absent1=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present1++;
    }else{
        // code...
        $nbr_absent1++;
    }
}
            
            ?> 		 
                        <th>
                        Janvier

                                 </th>              
                        <th>
                        <?php echo $nbr_present1; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent1; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>	
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='02' AND annee='$annee'");
$nbr_present2=0;
$nbr_absent2=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present2++;
    }else{
        // code...
        $nbr_absent2++;
    }
}
            
            ?> 		 
                        <th>
                        Février

                                 </th>              
                        <th>
                        <?php echo $nbr_present2; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent2; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='03' AND annee='$annee'");
$nbr_present3=0;
$nbr_absent3=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present3++;
    }else{
        // code...
        $nbr_absent3++;
    }
}
            
            ?> 		 
                        <th>
                        Mars

                                 </th>              
                        <th>
                        <?php echo $nbr_present3; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent3; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='04' AND annee='$annee'");
$nbr_present4=0;
$nbr_absent4=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present4++;
    }else{
        // code...
        $nbr_absent4++;
    }
}
            
            ?> 		 
                        <th>
                        Avril

                                 </th>              
                        <th>
                        <?php echo $nbr_present4; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent4; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='05' AND annee='$annee'");
$nbr_present5=0;
$nbr_absent5=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present5++;
    }else{
        // code...
        $nbr_absent5++;
    }
}
            
            ?> 		 
                        <th>
                        Mai

                                 </th>              
                        <th>
                        <?php echo $nbr_present5; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent5; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='06' AND annee='$annee'");
$nbr_present6=0;
$nbr_absent6=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present6++;
    }else{
        // code...
        $nbr_absent6++;
    }
}
            
            ?> 		 
                        <th>
                        Juin

                                 </th>              
                        <th>
                        <?php echo $nbr_present6; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent6; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='07' AND annee='$annee'");
$nbr_present7=0;
$nbr_absent7=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present7++;
    }else{
        // code...
        $nbr_absent7++;
    }
}
            
            ?> 		 
                        <th>
                        Juillet

                                 </th>              
                        <th>
                        <?php echo $nbr_present7; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent7; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>

                          <tr>
								<th colspan="1" scope="col">TOTAL</th>
								<th>
										<?php 
                                        $total_present=$nbr_present9+$nbr_present10+$nbr_present11+$nbr_present12+$nbr_present1+$nbr_present2+$nbr_present3+$nbr_present4+$nbr_present5+$nbr_present6+$nbr_present7;
                                        echo $total_present; ?>	jour(s) présent(s)

												 </th>
												 <th>
												 <?php 
                                              
                                                $total_absence=$nbr_absent9+$nbr_absent10+$nbr_absent11+$nbr_absent12+$nbr_absent1+$nbr_absent2+$nbr_absent3+$nbr_absent4+$nbr_absent5+$nbr_absent6+$nbr_absent7;
                                                echo $total_absence; ?>	jour(s) absent(s) </th>
                                                 <th>
												 <?php //echo $total_absent_ann; ?>	moyen
												 </th>
                                                 <th>
												 <?php //echo $nbr_absent; ?>
												 </th>
										
								
							</tr>
						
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
</body>
</html>