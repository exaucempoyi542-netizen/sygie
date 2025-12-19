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
	?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title><?php echo $nom_ecole;?></title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="logo_ecole/<?php echo $ecole_logo;?>"/>

	<!-- Fonts and icons -->
	<script src="assets/js/plugin/webfont/webfont.min.js"></script><!-- CSS Files -->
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
$cycle=addslashes($_POST['cycle']);

?>			
<div class="page-header">
						<h4 class="page-title">Frais scolaire</h4>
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
								<a href="ecole_frais_sco_menu.php">Cycle</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="ecole_menu_frais_scolaire.php"><?php echo $cycle;?>  </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    
<br>
			 <center> <h4     class="page-title">LISTE DE FRAIS SCOLAIRE CYCLE <?php echo $cycle;?> </h4>  </center>

<?php if ($cycle=="HUMANITE") {

 $req_sect=$con->query("SELECT * FROM section WHERE cycle='$cycle' AND ecole='$id_ecole'");

while ($data_section=$req_sect->fetch_assoc()) {
 $lib_sect=$data_section['lib']??"";
 //$lib_option=$data_section['lib']??"";

 $req_opt=$con->query("SELECT * FROM options WHERE section='$lib_sect' AND ecole='$id_ecole'");


  ?>   
	 <h4  style="color: black;"   class="page-title">Section: <?php echo $lib_sect;?> </h4>
    <?php  
$num=1;
 $reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole' ORDER BY lib ASC");
 while ($cat=$reqcat->fetch_assoc()) {
    
     $libcat=addslashes($cat['lib']);
     $cat=$libcat;
     ?>
    <b> <span style="color:blue"> <?php echo $num.". ".$cat;?> </span> </b>	
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">

<thead>
<tr>
<th scope="col">Classe  </th>

    <th scope="col">1ere Tranche  </th>
    <th scope="col">2eme Tranche  </th>
    <th scope="col">3eme Tranche  </th>
    <th scope="col">Devise </th>
    
    
    <th scope="col">Total  </th>
    <th colspan="2" scope="col">Actions </th>
    
</tr>
</thead>
<tbody>

     <?php
$req_all_users=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND cycle='$cycle' AND categorie='$libcat' AND section='$lib_sect' ORDER BY classe ASC ");
//$num=1;
while ($data_all_users=$req_all_users->fetch_assoc()){

    $premiere=$data_all_users['premiere'];
    $deuxieme=$data_all_users['deuxieme'];
    $troisieme=$data_all_users['troisieme'];
    $ttfrais=$premiere+$deuxieme+$troisieme;
    

?>

<tr>
    
    <td><?php echo $data_all_users['classe'];?> </td>
    
    
    <td><?php echo $data_all_users['premiere'];?> </td>
    <td><?php echo $data_all_users['deuxieme'];?> </td>
    <td><?php echo $data_all_users['troisieme'];?> </td>
    <td><?php echo $data_all_users['devise'];?> </td>
    <td> <?php echo $ttfrais;?></td>
    <td>
        
            <a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=frais&return=ecole_frais_liste_cycle"><i class="fas fa-trash"></i></a>

            
        
     </td>
     <td style="text-align: center;">
                                        
											<form method="POST" action="ecole_frais_edit.php">
													<input type="hidden" name="cycle" value="<?php echo $cycle;?>">
										<input type="hidden" name="classe" value="<?php echo $data_all_users['classe'];?>">
										<input type="hidden" name="section" value="<?php echo $data_all_users['section'];?>">
										<input type="hidden" name="premiere" value="<?php echo $data_all_users['premiere'];?>">
										<input type="hidden" name="deuxieme" value="<?php echo $data_all_users['deuxieme'];?>">
										<input type="hidden" name="troisieme" value="<?php echo $data_all_users['troisieme'];?>">
										<input type="hidden" name="devise" value="<?php echo $data_all_users['devise'];?>">
										<input type="hidden" name="categorie" value="<?php echo $libcat;?>">
										<input type="hidden" name="option" value="<?php echo $data_all_users['options'];?>">
										
                                        
                                        <input type="hidden" name="id" value="<?php echo $data_all_users['id'];?>">
                                       

                                                <button class="btn btn-success" name="valider">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Modifier
										</button>

												</form>		
                                               
												 </td>
										
</tr>
<?php  }?>

</tbody>
</table>

</div> <?php $num++; }  
}
    
}else {
    ?>


             <?php 
                                            $num=1;
                                             $reqcat=$con->query("SELECT * FROM categorie WHERE ecole='$id_ecole' ORDER BY lib ASC");
                                             while ($cat=$reqcat->fetch_assoc()) {
                                                
                                                 $libcat=addslashes($cat['lib']);
                                                 $cat=$libcat;
                                                 ?>
                                                <b> <span style="color:blue"> <?php echo $num.". ".$cat;?> </span> </b>	
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
	
										<thead>
											<tr>
                                            <th scope="col">Classe  </th>
                                            
												<th scope="col">1ere Tranche  </th>
                                                <th scope="col">2eme Tranche  </th>
                                                <th scope="col">3eme Tranche  </th>
                                                <th scope="col">Devise </th>
                                                
                                                
                                                <th scope="col">Total  </th>
												<th colspan="2" scope="col">Actions </th>
												
											</tr>
										</thead>
										<tbody>
											
                                                 <?php
											$req_all_users=$con->query("SELECT * FROM frais WHERE ecole='$id_ecole' AND cycle='$cycle' AND categorie='$libcat' ORDER BY classe ASC ");
											//$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()){

                                                $premiere=$data_all_users['premiere'];
                                                $deuxieme=$data_all_users['deuxieme'];
                                                $troisieme=$data_all_users['troisieme'];
                                                $ttfrais=$premiere+$deuxieme+$troisieme;
												

											?>
                                           
											<tr>
												
                                                <td><?php echo $data_all_users['classe'];?> </td>
												
												
                                                <td><?php echo $data_all_users['premiere'];?> </td>
                                                <td><?php echo $data_all_users['deuxieme'];?> </td>
                                                <td><?php echo $data_all_users['troisieme'];?> </td>
                                                <td><?php echo $data_all_users['devise'];?> </td>
                                                <td> <?php echo $ttfrais;?></td>
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=frais&return=ecole_frais_liste_cycle"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <td style="text-align: center;">
                                        
											<form method="POST" action="ecole_frais_edit.php">
													<input type="hidden" name="cycle" value="<?php echo $cycle;?>">
										<input type="hidden" name="classe" value="<?php echo $data_all_users['classe'];?>">
										<input type="hidden" name="section" value="<?php echo $data_all_users['section'];?>">
										<input type="hidden" name="premiere" value="<?php echo $data_all_users['premiere'];?>">
										<input type="hidden" name="deuxieme" value="<?php echo $data_all_users['deuxieme'];?>">
										<input type="hidden" name="troisieme" value="<?php echo $data_all_users['troisieme'];?>">
										<input type="hidden" name="devise" value="<?php echo $data_all_users['devise'];?>">
										<input type="hidden" name="categorie" value="<?php echo $libcat;?>">
										<input type="hidden" name="option" value="<?php echo $data_all_users['options'];?>">
										
										
                                        <input type="hidden" name="id" value="<?php echo $data_all_users['id'];?>">
                                       

                                                <button class="btn btn-success" name="valider">
											<span class="btn-label">
												<i class="fas fa-check-double"></i>
											</span>
											Modifier
										</button>

												</form>		
                                               
												 </td>
	
											</tr>
                                       <?php  }?>
											
										</tbody>
									</table>
					
</div> <?php $num++; }  }?>
					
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