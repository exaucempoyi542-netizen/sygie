<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	
require("base.php");
require("variable.php");
require("variable_ecole.php");
require("head_ecole.php");

	?>
<body>
	<?php
		/*$req_tr=$con->query("SELECT * info_agent WHERE id='$id_agent'");
							$data_sel=$req_tr->fetch_assoc();
							$pere=$data_sel['nom_pere']??"";
							$mere=$data_sel['nom_mere']??"";
							$prov=$data_sel['prov_origine']??"";
							$territoire=$data_sel	*/

if (isset($_POST['btn_famille'])) {
	
	    $conjoint=addslashes($_POST["conjoint"]);
		
		$ets=addslashes($_POST["type_ets"]);
		$id_ets=addslashes($_POST["id_sd"]);

        $photo=$_FILES['photo'];
        $nomOrigine=$_FILES['photo']['name'];
        $nomDestination=date("Ydmhs").$nomOrigine;
        $repertoireDestination=dirname(__FILE__)."/photo_conjoint/";
        $result=move_uploaded_file($_FILES["photo"]["tmp_name"],$repertoireDestination.$nomDestination);

        $acte=$_FILES['acte'];
        $nomOrigineacte=$_FILES['acte']['name'];
        $nomDestinationacte=date("Ydmhs").$nomOrigineacte;
        $repertoireDestinationacte=dirname(__FILE__)."/acte_conjoint/";
        $resultacte=move_uploaded_file($_FILES["acte"]["tmp_name"],$repertoireDestinationacte.$nomDestinationacte);


		$reqtr=$con->query("TRUNCATE TABLE agent_conjoint WHERE id='$id_agent'");
		//$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
		$req_insert=$con->query("INSERT INTO agent_conjoint  VALUES ('$id_agent', '$conjoint','$nomDestination','$nomDestinationacte', '$ets', '$id_ets')");
    
	//$req_insert=$con->query("INSERT INTO info_agent (nom_pere, nom_mere, prov_origine, territoire_origine, secteur, adresse, tel, mail, situation_paie, ets, id_ets)  VALUES ('$id_agent', '$pere','$mere','$prov', '$territoire', '$secteur', '$adresse', '$tel', '$mail', '$paie', '$ets', '$id_ets')");
      
      //$req_insert=$con->query("UPDATE info_agent  SET nom_pere='$pere', nom_mere='$mere', prov_origine='$prov', territoire_origine='$territoire', secteur='$secteur', adresse='$adresse', tel='$tel', mail='$mail', situation_paie='$paie', ets='$ets', id_ets='$id_ets' WHERE id='$id_agent'");
      //header("location: sd_agent_info.php");
   
echo "<script type='text/javascript'>
	swal(' conjoint modifié !', {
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

					<div class="page-header">
						<h4 class="page-title">Ecole</h4>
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
								<a href="ecole_smenu_config.php">Config</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Elements dossier</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
                    <br>
                    <?php
                   /* $req=$con->query("SELECT * FROM agent WHERE id='$id_agent'");
						$data_famille=$req->fetch_assoc();*/
						//if(isset($data_famille['etatcivil'])){
							?>


<?php //if($data_famille['etatcivil']=="Marie(e)" || $data_famille['etatcivil']=="Vaif(veuve)" || $data_famille['etatcivil']=="Divorce"){



?>
                    <h4 class="page-title">1. Elements du dossier eleve</h4>
					<?php $req_element=$con->query("SELECT * FROM element_scolaire WHERE id_ets='$id_ecole' ");
					$data_element=$req_element->fetch_assoc(); 
					
                    if (isset($_POST['btn_element_eleve'])) {
                        $lib=addslashes($_POST["element_eleve"]);
                        $ets=addslashes($_POST["type_ets"]);
                        $id_ets=addslashes($_POST["id_sd"]);
                       
						$req_v=$con->query("SELECT * FROM element_scolaire WHERE lib='$lib' AND ets='eleve' AND id_ets='$id_ecole' ");
						$data_admin=$req_v->fetch_assoc(); 
			
						
						 
					   
						if (isset($data_admin['lib'])) {
						  echo "<script type='text/javascript'>
					swal(' cet element existe déjà!', {
										icon : 'success',
										buttons: {        			
											confirm: {
												className : 'btn btn-success'
											}
										},
									});
				
				</script>"; 
						}else{ 
                            $req_insert=$con->query("INSERT INTO element_scolaire (lib, ets, id_ets)  VALUES ('$lib', '$ets','$id_ets')");
                            //header("location: ../ecole_info.php");
                            echo "<script type='text/javascript'>
                            swal(' Element scolaire ajouté !', {
                                                icon : 'success',
                                                buttons: {        			
                                                    confirm: {
                                                        className : 'btn btn-success'
                                                    }
                                                },
                                            });
                        
                        </script>";    
                            
                        
                         }
						} 
                  
					
					
					?>	


						<form method="POST" action="" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"> </div>
								</div>
								<div class="card-body">
									<div class="row">
										
										
										<div class="col-12 col-md-8">
											<input type="hidden" name="type_ets" value="eleve" ?>
											<input type="hidden" name="id_sd" value="<?php echo $id_ecole;?>" ?>
											<!--<input type="hidden" name="id" value="<?php echo $id_agent;?>" ?>-->
										
											<div class="form-group">
												<label for="email2">Libelle (ex. bulletin 1ere, certificat, etc..)</label>
												<input type="text"  class="form-control" name="element_eleve" required>
												
											</div>
											
												
										</div>

										</div>
								</div>
								<div class="card-action">
									
										<button  class="btn btn-success" name="btn_element_eleve">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Ajouter
										</button>
										<!--<button class="btn btn-danger" onclick="javascript:window.location.href='sd_delete_info_agent.php?id=<?php echo $id_agent;?>'">Supprimer</button>
-->
								</div>
							</div>
						</div>
					</div>
</form>

<div class="col-12 col-md-8">
		<h4 class="page-title">Liste element dossier eleve</h4>
			<div style="overflow-x:auto;">
				<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">LibElle </th>
                                                <th scope="col">Etablissement </th>
                                                <th scope="col">Id etablissement </th>
												<th scope="col" colspan="2">Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM element_scolaire WHERE  id_ets='$id_ecole' AND ets='eleve'  ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
                                                $req_rol=$data_all_users['id'];
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
                                               <td> 
                                               <?php echo $data_all_users['lib'];?>
                                                    </td>
												<td><?php echo $data_all_users['ets'];?> </td>
							
												 </td>
                                                 <td><?php echo $data_all_users['id_ets'];?> </td>
							
												 </td>
											
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=element_scolaire&return=ecole_element_doss"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												<!-- <td>
													
														<a href=""><i class="fas fa-edit"></i></a>

														
													
												 </td>-->
											</tr>
											<?php $num++; }  ?>
										</tbody>
									</table> </div> 
									</div> 

<br><br>
<hr>
<h4 class="page-title"> 2. Dossier enseignant </h4>
<?php $req_element=$con->query("SELECT * FROM element_scolaire WHERE id_ets='$id_ecole' ");
					$data_element_scolaire=$req_element->fetch_assoc(); 
					
                    if (isset($_POST['btn_element_scolaire'])) {
                        $lib_sc=addslashes($_POST["element_scolaire"]);
                        $ets_sc=addslashes($_POST["type_ets"]);
                        $id_ets=addslashes($_POST["id_sd"]);
                       
						$req_v=$con->query("SELECT * FROM element_scolaire WHERE lib='$lib_sc' AND ets='enseignant' AND id_ets='$id_ecole' ");
						$data_v=$req_v->fetch_assoc(); 
			
						
						 
					   
						if (isset($data_v['lib'])) {
						  echo "<script type='text/javascript'>
					swal(' cet element existe déjà!', {
										icon : 'success',
										buttons: {        			
											confirm: {
												className : 'btn btn-success'
											}
										},
									});
				
				</script>"; 
						}else{
                            
                         
                            $req_insert=$con->query("INSERT INTO element_scolaire (lib, ets, id_ets)  VALUES ('$lib_sc', '$ets_sc','$id_ets')");
                            //header("location: ../ecole_info.php");
                            echo "<script type='text/javascript'>
                            swal(' Element dossier enseignant ajouté !', {
                                                icon : 'success',
                                                buttons: {        			
                                                    confirm: {
                                                        className : 'btn btn-success'
                                                    }
                                                },
                                            });
                        
                        </script>";    
                            
                        
                          }
						} 
                  
					
					
					?>	

<form method="POST" action="" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"> </div>
								</div>
								<div class="card-body">
									<div class="row">
										
                                    <div class="col-12 col-md-8">
										<input type="hidden" name="type_ets" value="enseignant" ?>
										<input type="hidden" name="id_sd" value="<?php echo $id_ecole;?>" ?>
										<!--<input type="hidden" name="id" value="<?php echo $id_agent;?>" ?>-->
										
											<div class="form-group">
												<label for="email2">Libelle (ex. diplome D6, Diplôme G3, etc..)</label>
												<input type="text"  class="form-control" name="element_scolaire" required>
												
											</div>
									</div>
										
										
								</div>
								<div class="card-action">
									
									<button  class="btn btn-success" name="btn_element_scolaire">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Ajouter
										</button>
										<!--<button class="btn btn-danger" onclick="javascript:window.location.href='sd_delete_photo_agent.php?id=<?php echo $id_agent;?>'">Supprimer</button>
                -->
								</div>
							</div>
						</div>
					</div>
</form>

<br><br>
<div class="col-12 col-md-8">
							
<h4 class="page-title">Liste element dossier enseignant</h4>
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">LibElle </th>
                                                <th scope="col">Etablissement </th>
                                                <th scope="col">Id etablissement </th>
												<th scope="col" colspan="2">Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM element_scolaire WHERE  id_ets='$id_ecole' AND ets='enseignant'  ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
                                                $req_rol=$data_all_users['id'];
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
                                               <td> 
                                               <?php echo $data_all_users['lib'];?>
                                                    </td>
												<td><?php echo $data_all_users['ets'];?> </td>
							
												 </td>
                                                 <td><?php echo $data_all_users['id_ets'];?> </td>
							
												 </td>
											
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=element_scolaire&return=ecole_element_doss"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												<!-- <td>
													
														<a href=""><i class="fas fa-edit"></i></a>

														
													
												 </td>-->
											</tr>
											<?php $num++; }  ?>
										</tbody>
									</table></div>
						
									</div> 

                        <br><br>
						<hr>
<h4 class="page-title"> 3. Elements du dossier administratif </h4>
<?php $req_element=$con->query("SELECT * FROM element_admin WHERE id_ets='$id_ecole' AND ets='admin' ");
					$data_element_scolaire=$req_element->fetch_assoc(); 
					
                    if (isset($_POST['btn_element_admin'])) {
                        $lib_sc=addslashes($_POST["element_admin"]);
                        $ets_sc=addslashes($_POST["type_ets"]);
                        $id_ets=addslashes($_POST["id_sd"]);
                       
						$req_v=$con->query("SELECT * FROM element_admin WHERE lib='$lib_sc' AND ets='admin' AND id_ets='$id_ecole' ");
						$data_v=$req_v->fetch_assoc(); 
			
						
						 
					   
						if (isset($data_v['lib'])) {
						  echo "<script type='text/javascript'>
					swal(' cet element existe déjà!', {
										icon : 'success',
										buttons: {        			
											confirm: {
												className : 'btn btn-success'
											}
										},
									});
				
				</script>"; 
						}else{
                            
                         
                            $req_insert=$con->query("INSERT INTO element_admin (lib, ets, id_ets)  VALUES ('$lib_sc', '$ets_sc','$id_ets')");
                            //header("location: ../ecole_info.php");
                            echo "<script type='text/javascript'>
                            swal(' Element dossier administratif ajouté !', {
                                                icon : 'success',
                                                buttons: {        			
                                                    confirm: {
                                                        className : 'btn btn-success'
                                                    }
                                                },
                                            });
                        
                        </script>";    
                            
                        
                          }
						} 
                  
					
					
					?>	

<form method="POST" action="" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"> </div>
								</div>
							<div class="card-body">
									<div class="row">
										
                                    <div class="col-12 col-md-8">
										<input type="hidden" name="type_ets" value="admin" ?>
										<input type="hidden" name="id_sd" value="<?php echo $id_ecole;?>" ?>
										<!--<input type="hidden" name="id" value="<?php echo $id_agent;?>" ?>-->
										
											<div class="form-group">
												<label for="email2">Libelle (ex. diplome D6, Diplôme G3, notification, decision, affectation, etc..)</label>
												<input type="text"  class="form-control" name="element_admin" required>
												
											</div>
									</div>
										
										
								</div>
								<div class="card-action">
									
									<button  class="btn btn-success" name="btn_element_admin">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Ajouter
										</button>
										<!--<button class="btn btn-danger" onclick="javascript:window.location.href='sd_delete_photo_agent.php?id=<?php echo $id_agent;?>'">Supprimer</button>
                -->
								</div>
							</div>
						</div>
					</div>
</form>



<div class="col-12 col-md-8">						
<h4 class="page-title">Liste element dossier administratif</h4>
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">LibElle </th>
                                                <th scope="col">Etablissement </th>
                                                <th scope="col">Id etablissement </th>
												<th scope="col" colspan="2">Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM element_admin WHERE  id_ets='$id_ecole' AND ets='admin'  ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
                                                $req_rol=$data_all_users['id'];
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
                                               <td> 
                                               <?php echo $data_all_users['lib'];?>
                                                    </td>
												<td><?php echo $data_all_users['ets'];?> </td>
							
												 </td>
                                                 <td><?php echo $data_all_users['id_ets'];?> </td>
							
												 </td>
											
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=element_admin&return=ecole_element_doss"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												<!-- <td>
													
														<a href=""><i class="fas fa-edit"></i></a>

														
													
												 </td>-->
											</tr>
											<?php $num++; }  ?>
										</tbody>
									</table></div>
						
									</div>
                               
                               
                              
                            
                          
                           
                           
                           
					
					
					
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