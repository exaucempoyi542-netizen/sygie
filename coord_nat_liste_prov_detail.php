<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
require("variable_coordination.php");
require('head_ecole.php');
	?>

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
					<img src="logo_coord/<?php echo $coord_logo;?>" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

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


						

<?php require("racourci_coord_nat.php"); ?>
					
					



						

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

<?php require("menu_coord_nat.php"); ?>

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
$annee=addslashes($_POST['annee']);
?>
<div class="page-header">
						<h4 class="page-title"><?php echo $annee;?></h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="coord_nat.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							<li class="nav-item">
								<a href="coord_nat_menu_prov.php">Effectifs</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
							<li class="nav-item">
								<a href="">Coordination provinciale
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                   <center> <h4     class="page-title">EFFECTIFS COORDINATION PROVINCIALE  </h4>  </center>


                  <!-- <div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title">Total Elève ---GF:<b><span style="color: red;"> 
                                                
                                               							
                                                                <?php $req_all_elev=$con->query("SELECT * FROM eleve  WHERE  ecole='$id_ecole'  AND annee='$annee'");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>		 <span>---G:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE sexe='M'  AND ecole='$id_ecole' AND annee='$annee'  ");
                                             $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
                                                         echo $nbr_elev_M;

                                                         ?> </span></b>

														<span>---F:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM eleve  WHERE sexe='F'  AND ecole='$id_ecole' AND annee='$annee' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b>
														 
														
														
														</div>
										<div class="card-tools">
                                        
										<form method="POST" action="rapport/rap_eff_eleve_tous.php">
					
						
					<input name="annee" value="<?php echo $annee;?>" type="hidden">
					
					
						
						
							
							<button style="margin-right: 20px;"  name="btn" type="submit" id="submit" class="btn btn-info btn-border btn-round btn-sms"><span class="btn-label">
										<i class="fa fa-print"></i>
									</span> Imprimer</button>
							
		</form>
										</div>
									</div>
								</div>
								</div>-->
	
                                <!--humanite-->
                     <?php $req_sect=$con->query("SELECT * FROM coord_prov WHERE coord_nat='$identifiant'");
                  $nbr_prov=0;
                  while ($data_section=$req_sect->fetch_assoc()) {
                    $lib_sect=addslashes($data_section['lib'])??"";
                    $id_prov=addslashes($data_section['id'])??"";
                  $nbr_prov++;
                     ?>   
                        <h4  style="color: blue;"   class="page-title"> <?php echo $nbr_prov;?>. Coordination provinciale: <span style="color: red;"><?php echo $lib_sect;?> </span>  </h4> 
                   <?php $req_option=$con->query("SELECT * FROM coord_sprov WHERE prov='$id_prov'");
                   $nbropt=0;
                   while ($data_option=$req_option->fetch_assoc()) {

                    $lib_opt=$data_option['lib']??"";
              $nbropt++;
                     ?>
            <center><h4  style="color: black;"   class="page-title">Sous-coordination: <?php echo $nbropt.".".$lib_opt;?> </h4> </center>
                              
                                
                                
		
					<div style="overflow-x:auto;">
					<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
                                            <th scope="col"></th>
							 <th scope="col">ID Ecole </th>
							 <th scope="col">Ecole   </th>
							 <th scope="col">  </th>
												
											</tr>
										</thead>
                                        <?php   $req_classedbase=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle_hum'");
                                $nbrh=0;
                                while($data_classedbase=$req_classedbase->fetch_assoc()){
                                    $classhum=$data_classedbase['lib']??"";
                                    $nbrh++;
                               
                             ?>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classhum'  AND options='$lib_opt' AND cycle='$cycle_hum' AND annee='$annee' AND ecole='$id_ecole' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>

											
											<?php $num++; }  ?>

                                            
                                            <tr>

                                            <td>  <h6     class="page-title"><span style="color:red;"><?php echo $classhum;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_G=$con->query("SELECT * FROM eleve  WHERE classe='$classhum' AND sexe='M' AND cycle='$cycle_hum' AND section='$lib_opt'AND annee='$annee' AND ecole='$id_ecole'");
											$Gpri=0;
											while ($datag=$req_G->fetch_assoc()) {

												$Gpri++;
                                                

                                                }
											?>
                                            <td > <h6   class="page-title"> <span style="color:blue;"><?php echo $Gpri;?></span></h6>    
                                            </td>
                                            <?php
                                            $req_F=$con->query("SELECT * FROM eleve  WHERE classe='$classhum' AND sexe='F' AND cycle='$cycle_hum' AND annee='$annee' AND ecole='$id_ecole' ");
											$Fpri=0;
											while ($datag=$req_F->fetch_assoc()) {

												$Fpri++;
                                                

                                                }
											?>
                                            <td ><h6  class="page-title"> <span style="color:blue;"><?php echo $Fpri;?></span></h6>    
                                           </td>
                                           <?php $GFpri=$Gpri+$Fpri; ?>
                                           <td ><h6    class="page-title"><span style="color:blue;"><?php echo $GFpri;?></span></h6>    
                                           </td>
                                           
                                            </tr>

										</tbody>
                                        <?php    } ?>
									</table></div>

                                    
									<!--total option-->
                                    <div style="overflow-x:auto;">
                               <table class="table table-head-bg-primary mt-4">
                                
                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h6     class="page-title">  Total <span style="color:blue;"><?php echo $lib_opt;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_Gedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum' AND options='$lib_opt' AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGopt=0;
											while ($dataopt=$req_Gedbase->fetch_assoc()) {

												$TGopt++;
                                                

                                                }
											?>
                                            <td > <h4   class="page-title">G: <span style="color:blue;"><?php echo $TGopt;?></span></h4>    
                                            </td>
                                            <?php
                                            $req_Fedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum' AND options='$lib_opt'AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFopt=0;
											while ($dataopt=$req_Fedbase->fetch_assoc()) {

												$TFopt++;
                                                

                                                }
											?>
                                            <td ><h4  class="page-title">F:  <span style="color:blue;"><?php echo $TFopt;?></span></h4>    
                                           </td>
                                           <?php $TGFopt=$TGopt+$TFopt; ?>
                                           <td ><h4     class="page-title">GF:  <span style="color:blue;"><?php echo $TGFopt;?></span></h4>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table></div>
                               <?php    }?>
							        <!--total section-->
                             <div style="overflow-x:auto;">
                               <table class="table table-head-bg-primary mt-4">
                           
                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h6     class="page-title">  Total Coordination provinciale: <span style="color:red;"><?php echo $lib_sect;?></span></h6> 

                                            </td>
                                            <?php
											
                                            $req_Gedbsec=$con->query("SELECT * FROM eleve  WHERE  section='$lib_sect' AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGsec=0;
											while ($dataopt=$req_Gedbsec->fetch_assoc()) {

												$TGsec++;
                                                

                                                }
											?>
                                            <td > <h4   class="page-title">G: <span style="color:blue;"><?php echo $TGsec;?></span></h4>    
                                            </td>
                                            <?php
                                            $req_Fedsect=$con->query("SELECT * FROM eleve  WHERE  section='$lib_sect'AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFsect=0;
											while ($datasect=$req_Fedsect->fetch_assoc()) {

												$TFsect++;
                                                

                                                }
											?>
                                            <td ><h4  class="page-title">F:  <span style="color:blue;"><?php echo $TFsect;?></span></h4>    
                                           </td>
                                           <?php $TGFsect=$TGsec+$TFsect; ?>
                                           <td ><h4     class="page-title">GF:  <span style="color:blue;"><?php echo $TGFsect;?></span></h4>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table></div>
							   <?php    }?>
                               <!--fin section-->
							   <!--DEBUT TOTAL CYCLE HUMANITE-->
                               <div style="overflow-x:auto;">
                               <table class="table table-head-bg-primary mt-4">

                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h6     class="page-title">  Total <span style="color:red;"><?php echo $cycle_hum;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_hum=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum'  AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGhum=0;
											while ($datahum=$req_hum->fetch_assoc()) {

												$TGhum++;
                                                

                                                }
											?>
                                            <td > <h4   class="page-title">G: <span style="color:blue;"><?php echo $TGhum;?></span></h4>    
                                            </td>
                                            <?php
                                            $req_Fhum=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum' AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFhum=0;
											while ($datahumf=$req_Fhum->fetch_assoc()) {

												$TFhum++;
                                                

                                                }
											?>
                                            <td ><h4  class="page-title">F:  <span style="color:blue;"><?php echo $TFhum;?></span></h4>    
                                           </td>
                                           <?php $TGFhum=$TGhum+$TFhum; ?>
                                           <td ><h4     class="page-title">GF:  <span style="color:blue;"><?php echo $TGFhum;?></span></h4>    
                                           </td>
                                           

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