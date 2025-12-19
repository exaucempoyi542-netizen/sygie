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
require("variable_agent.php");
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


						

<?php require("sd_raccourci_agent.php"); ?>
					
					



						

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

<?php require("menu_agent_sd.php"); ?>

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
						<h4 class="page-title">Présence</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="agent.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="sd_smenu_list_pres_anuel.php">Menu liste annuel</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Liste présence annuel par service</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
						</ul>
					</div>
				  
                    <?php $annee=$_POST['annee_serv'];
                            $service=$_POST['service'];
							
						?>
                                 							         
<br>
<h4 class="page-title">Rapport présence <span style="color:blue;"><?php echo $service;?></span> de l'année :<?php echo $annee;?></h4>
                                                      
                                                        <div class="card">
                                                        <div class="card-header">
									<div class="card-head-row">
                                   <!-- <div class="card-title">TOTAL:<b><span style="color: green;"> 
                                                
                                                <?php $req_all_users=$con->query("SELECT * FROM communication  WHERE id_ets='$libelle_sd' ORDER BY id DESC");
                                             $nbr=0;
                                             while ($data_all_users=$req_all_users->fetch_assoc()) {
												$req_ecole=$data_all_users['id'];
                                                         $nbr++;
                                                        
 
                                                         }
                                                         echo $nbr;

                                                         ?></span> </b>

														 
														</div>-->
										<div class="card-tools">
                                        
											<a href="#" class="btn btn-info btn-border btn-round btn-sm mr-2">
												<span class="btn-label">
													<i class="fa fa-pencil"></i>
												</span>
												Exporter
											</a>
											<a href="" class="btn btn-info btn-border btn-round btn-sm">
												<span class="btn-label">
													<i class="fa fa-print"></i>
												</span>
												Imprimer
											</a>
										</div>
									</div>
								</div>

				
<table border="2" >
										<thead>
										<tr>
      <th rowspan="2" scope="col">N°</th>
      <th rowspan="2"  scope="col">Matricule</th>
	  <th rowspan="2"   scope="col">Noms</th>
      <th  rowspan="2"   scope="col">Sexe</th>
      <th rowspan="2"   scope="col">Grade</th>
      <th  rowspan="2" scope="col">Fonction</th>
      
      <th  scope="col">Janvier</th>
      <th   scope="col">Février</th>
      <th    scope="col">Mars</th>
      <th   scope="col">Avril</th>
      <th   scope="col">Mai</th>
      <th    scope="col">Juin</th>
      <th  scope="col">Juillet</th>
      <th   scope="col">Aout</th>
      <th    scope="col">Septembre</th>
      <th   scope="col">Octobre</th>
      <th  scope="col">Novembre</th>
      <th   scope="col">Decembre</th>
    </tr>
    <!--<tr> 
    			<th  scope="col">Présence</th>
      <th   scope="col">Absence</th>
	  <th    scope="col">Présence</th>
      <th    scope="col">Absence</th>
      <th    scope="col">Présence</th>
      <th  scope="col">Absence</th>
      <th  scope="col">Présence</th>
      <th   scope="col">Absence</th>
	  <th    scope="col">Présence</th>
      <th    scope="col">Absence</th>
      <th    scope="col">Présence</th>
      <th  scope="col">Absence</th>
      <th  scope="col">Présence</th>
      <th   scope="col">Absence</th>
	  <th    scope="col">Présence</th>
      <th    scope="col">Absence</th>
      <th    scope="col">Présence</th>
      <th  scope="col">Absence</th>
      <th  scope="col">Présence</th>
      <th   scope="col">Absence</th>
	  <th    scope="col">Présence</th>
      <th    scope="col">Absence</th>
      <th    scope="col">Présence</th>
      <th  scope="col">Absence</th>
      
    </tr>-->
  </thead>
  <tbody>
  	<?php
  	

      $num=1;
      $agent_tous=$con->query("SELECT * FROM affect_agent WHERE lib='$service' AND id_ets='$libelle_sd' ");
      while ($data_affect=$agent_tous->fetch_assoc()){
    
                            $id=$data_affect['id'];
                            $req_agent=$con->query("SELECT * FROM agent WHERE id='$id' AND id_ets='$libelle_sd' ORDER BY nom ASC ");
                            $data_agent=$req_agent->fetch_assoc();
                          $matri_agent=$data_agent['id'];
                          /*$pres_menseul=$con->query("SELECT * FROM presence WHERE matricule='$agent' AND mois='$mois' ");
                          $n_jours_mois=0;
                          $nombrejour="26";
                      $pres_ordr=$pres_menseul->fetch_assoc();
                          $n_jours_mois++;*/
    
      
  	  ?> 
    <tr>
      <td><?php echo $num;?></td>
	   <td><?php echo $data_agent['matricule']??"Vide!";?></td>
      <td><?php echo $data_agent['nom']??"Vide!";?> <?php echo $data_agent['post_nom']??"Vide!";?>  <?php echo $data_agent['prenom']??"Vide!";?></td>
      <!--<td></td>
	  <td></td>-->
	  <td><?php echo $data_agent['sexe']??"Vide!";?></td>
	  <td><?php echo $data_agent['grade']??"Vide!";?></td>
	  <td><?php echo
	  $data_agent['fonction']??"Vide!";?></td>

    			<td>
						<?php $reqpres=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent' AND id_ets ='$libelle_sd' AND mois='01' ");
									$n1=0;
									while($reqtotal=$reqpres->fetch_assoc()){

										$n1++;
									}
									echo $n1;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence1=$absence_mois-$n1;
										echo $total_absence1;
									?>


							</td>-->
							<td>
						<?php $reqpres2=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent' AND annee='$annee' AND id_ets ='$libelle_sd' AND mois='02' ");
									$n2=0;
									while($reqtotal=$reqpres2->fetch_assoc()){

										$n2++;
									}
									echo $n2;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence2=$absence_mois-$n2;
										echo $total_absence2;
									?>


							</td>-->
							<td>
							<?php $reqpres3=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent' AND annee='$annee' AND id_ets ='$libelle_sd' AND mois='03' ");
									$n3=0;
									while($reqtotal=$reqpres3->fetch_assoc()){

										$n3++;
									}
									echo $n3;
								?>

							</td>
						<!--	<td>  <?php $absence_mois="26";
										$total_absence3=$absence_mois-$n3;
										echo $total_absence3;
									?>


							</td>-->
							<td>
							<?php $reqpres4=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent'  AND annee='$annee' AND id_ets ='$libelle_sd' AND mois='04' ");
									$n4=0;
									while($reqtotal=$reqpres4->fetch_assoc()){

										$n4++;
									}
									echo $n4;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence4=$absence_mois-$n4;
										echo $total_absence4;
									?>


							</td>-->
							<td>
							<?php $reqpres5=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent'  AND annee='$annee' AND id_ets ='$libelle_sd' AND mois='05' ");
									$n5=0;
									while($reqtotal=$reqpres5->fetch_assoc()){

										$n5++;
									}
									echo $n5;
								?>

							</td>
							<td>  <?php $absence_mois="26";
										$total_absence5=$absence_mois-$n5;
										echo $total_absence5;
									?>


							</td>
							<td>
							<?php $reqpres6=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent' AND annee='$annee'  AND id_ets ='$libelle_sd' AND mois='06' ");
									$n6=0;
									while($reqtotal=$reqpres6->fetch_assoc()){

										$n6++;
									}
									echo $n6;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence6=$absence_mois-$n6;
										echo $total_absence6;
									?>


							</td>-->
							<td>
							<?php $reqpres7=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent' AND annee='$annee'  AND id_ets ='$libelle_sd' AND mois='07' ");
									$n7=0;
									while($reqtotal=$reqpres7->fetch_assoc()){

										$n7++;
									}
									echo $n7;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence7=$absence_mois-$n7;
										echo $total_absence7;
									?>


							</td>-->
							<td>
							<?php $reqpres8=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent' AND annee='$annee'  AND id_ets ='$libelle_sd' AND mois='08' ");
									$n8=0;
									while($reqtotal=$reqpres8->fetch_assoc()){

										$n8++;
									}
									echo $n8;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence8=$absence_mois-$n8;
										echo $total_absence8;
									?>


							</td>-->
							<td>
							<?php $reqpres8=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent' AND annee='$annee'  AND id_ets ='$libelle_sd' AND mois='08' ");
									$n8=0;
									while($reqtotal=$reqpres8->fetch_assoc()){

										$n8++;
									}
									echo $n8;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence8=$absence_mois-$n8;
										echo $total_absence8;
									?>


							</td>-->
							<td>
							<?php $reqpres9=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent' AND annee='$annee' AND id_ets ='$libelle_sd' AND mois='09' ");
									$n9=0;
									while($reqtotal=$reqpres9->fetch_assoc()){

										$n9++;
									}
									echo $n9;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence9=$absence_mois-$n9;
										echo $total_absence9;
									?>
							</td>-->
							<td>
							<?php $reqpres10=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent'  AND annee='$annee' AND id_ets ='$libelle_sd' AND mois='10' ");
									$n10=0;
									while($reqtotal=$reqpres10->fetch_assoc()){

										$n10++;
									}
									echo $n10;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence10=$absence_mois-$n10;
										echo $total_absence10;
									?>


							</td>-->
							<td>
							<?php $reqpres11=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent' AND annee='$annee'  AND annee='$annee' AND id_ets ='$libelle_sd' AND mois='11' ");
									$n11=0;
									while($reqtotal=$reqpres11->fetch_assoc()){

										$n11++;
									}
									echo $n11;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence11=$absence_mois-$n11;
										echo $total_absence11;
									?>
							</td>-->
							<td>
							<?php $reqpres12=$con->query("SELECT * FROM presence_agent WHERE id_agent='$matri_agent'  AND annee='$annee' AND id_ets ='$libelle_sd' AND mois='12' ");
									$n12=0;
									while($reqtotal=$reqpres12->fetch_assoc()){

										$n12++;
									}
									echo $n12;
								?>

							</td>
							<!--<td>  <?php $absence_mois="26";
										$total_absence12=$absence_mois-$n12;
										echo $total_absence12;
									?>


							</td>-->
    </tr>
   <?php $num++; } ?>
										</tbody>
									</table>


					
					
					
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