<?php 

require("header_agent_ig.php");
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
	
	$id=addslashes($_POST["id"]);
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


		$reqtr=$con->query("TRUNCATE TABLE agent_conjoint WHERE id='$id'");
		//$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
		$req_insert=$con->query("INSERT INTO agent_conjoint  VALUES ('$id', '$conjoint','$nomDestination','$nomDestinationacte', '$ets', '$id_ets')");
    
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
	
<?php 
require("ig_agt_logo.php");

require("raccourci_agent_ig.php"); ?>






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

<?php require("menu_agent_ig.php"); ?>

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
						<h4 class="page-title">Communication</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="ig_agent.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="ig_agt_menu_new_comm.php">Menu destination</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">New communication</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
			
						</ul>
					</div>
                          <br><br>
					

						
<h4 class="page-title"> Nouvelle communication aux agents de : <?php echo $lib_ets;?></h4>
<?php  
					
                    if (isset($_POST['btn_comm'])) {
	
                        $cat=addslashes($_POST["cat_comm"]);
                        $theme=addslashes($_POST["theme"]);
						$descr=addslashes($_POST["descr"]);
						$dat=date("Y-m-d");
						$ets=addslashes($_POST["type_ets"]);
						$id_ets=addslashes($_POST["id_sd"]);
						$dest=addslashes($_POST["destination"]);
						
                        $fichier=$_FILES['fichier'];
                        $nomOrigine=$_FILES['fichier']['name'];
                        $nomDestination=date("Ydmhs").$nomOrigine;
                        $repertoireDestination=dirname(__FILE__)."/doc_comm/";
                        $result_acte=move_uploaded_file($_FILES["fichier"]["tmp_name"],$repertoireDestination.$nomDestination);
                       // $reqtr=$con->query("TRUNCATE TABLE photo_agent WHERE id='$id_agent'");
                          //$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
						  $req_v=$con->query("SELECT * FROM communication WHERE descr='$descr' AND dat='$dat' AND theme='$theme' AND id_ets='$lib_ets' ");
						  $data_v=$req_v->fetch_assoc(); 
			  
						  if (isset($data_v['descr'])) {
                            echo "<script type='text/javascript'>
					  swal(' ce communique existe déjà!', {
										  icon : 'success',
										  buttons: {        			
											  confirm: {
												  className : 'btn btn-success'
											  }
										  },
									  });
				  
				  </script>"; 
                          }else{
                          $req_insert=$con->query("INSERT INTO communication (categorie, theme, descr, fichier, destination, dat, users, ets, id_ets, statut,lecture)  VALUES ('$cat', '$theme','$descr', '$nomDestination','$dest', '$dat', '$id_agent', '$ets', '$lib_ets', 'valide','non lu')");
                      //header("location: ../ecole_info.php");
					  echo "<script type='text/javascript'>
					  swal(' Communication ajoutée !', {
										  icon : 'success',
										  buttons: {        			
											  confirm: {
												  className : 'btn btn-success'
											  }
										  },
									  });
				  
				  </script>";
                  
				} 
				$req_sel=$con->query("SELECT * FROM communication WHERE descr='$descr' AND dat='$dat' AND theme='$theme'  AND 	categorie='$cat' AND ets='$ets' AND id_ets='$lib_ets' ");
					$data_comm=$req_sel->fetch_assoc();	
				$id_comm=$data_comm['id'];
				$req_insert=$con->query("INSERT INTO lecteur_comm VALUES ('$id_comm','','$dest','non lu','$ets', 'valide','','','','')");
                 
				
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
										<input type="hidden" name="type_ets" value="<?php echo $type_ets;?>" ?>
										<input type="hidden" name="id_sd" value="<?php echo $lib_ets;?>" ?>
										<input type="hidden" name="id" value="<?php echo $id_agent;?>" ?>
										<!--<input type="hidden" name="destination" value="agent_tous" ?>-->
										

											<div class="form-group">
												<label for="email2">Catégorie communication</label>
												<select class="form-control" name="cat_comm">
													
													<?php $req=$con->query("SELECT * FROM cat_comm	 WHERE id_ets='$lib_ets'");
                                                   while ($data_element_scol=$req->fetch_assoc()){

                                                    ?>
                                                  

													<option value="<?php echo $data_element_scol['lib'];?>">
                                                    <?php echo $data_element_scol['lib'];?>
													</option>
                                                <?php } ?>
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Choisir la destination/service</label>
												<select class="form-control" name="destination">
													<option value="agent_tous">Pour tous les agents</option>
													<?php $req=$con->query("SELECT * FROM servic	 WHERE ets='$lib_ets'");
                                                   while ($data_element_scol=$req->fetch_assoc()){

                                                    ?>
                                                  

													<option value="<?php echo $data_element_scol['lib'];?>">
                                                   Pour agents service:  <?php echo $data_element_scol['lib'];?>
													</option>
                                                <?php } ?>
												</select>
												
												
											</div>

											<div class="form-group">
												<label for="email2">Thème</label>
												<input type="text"   class="form-control" name="theme" required>
												
											</div>

											<div class="form-group">
												<label for="password">Description</label>
												<textarea     class="form-control" name="descr"  required></textarea>
												
											</div>

											
											
											<div class="col-12 col-md-8">

                                            	<div class="form-group">
													<label for="exampleFormControlFile1">Joindre un fichier (facultatif)</label>
													<input type="file" class="form-control-file" id="fichier"    name="fichier">
												</div>
											</div>
										
										
								
								<div class="card-action">
									
									<button  class="btn btn-success" name="btn_comm">
											<span class="btn-label">
												<i class="fa fa-check"></i>
											</span>
											Ajouter
										</button>
										<!--<button class="btn btn-danger" onclick="javascript:window.location.href='delete_agent_enfant.php?id=<?php echo $id;?>'">Supprimer et créer</button>
												   -->
								</div>
							</div>
						</div>
					</div>
				</div>
</form>



<h4 class="page-title">Liste communications pour les agents <?php echo $lib_ets;?></h4>
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Catégorie </th>
                                                <th scope="col">Thème </th>
												<th scope="col">Description </th>
												<th scope="col">Fichier </th>
												<th scope="col">Destination </th>
												<th scope="col">Date </th>
												<th scope="col">Expéditeur </th>
                                                <th scope="col">Fonction </th>
												<th scope="col">Statut </th>
												<th scope="col">Lecture </th>
												<th scope="col" >Action</th>
											</tr>
										</thead>
										<tbody>
											<?php  
															$req_serv=$con->query("SELECT * FROM servic WHERE ets='$lib_ets'");
																$data_serv=$req_serv->fetch_assoc();
																$lib_serv=$data_serv['lib']??"";
											$req_all_comm=$con->query("SELECT * FROM communication WHERE  id_ets='$lib_ets' AND destination='agent_tous' OR destination='$lib_serv'  ORDER BY id DESC");
											$num=1;
											while ($data_all_comm=$req_all_comm->fetch_assoc()) {
                                                $id_comm=$data_all_comm['users'];
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_comm['categorie']??"";?> </td>
												<td><?php echo $data_all_comm['theme']??"";?> </td>
												<td><?php echo $data_all_comm['descr']??"";?> </td>
							
												<td><a href="doc_comm/<?php echo $data_all_comm['fichier']??"";?>">Voir le fichier </a> </td>
												<td><?php echo $data_all_comm['destination']??"";?> </td>
												<td><?php echo $data_all_comm['dat'];?> </td>
															<?php $req=$con->query("SELECT * FROM agent WHERE id='$id_comm'");
																$data_comm=$req->fetch_assoc();
																$nom=$data_comm['nom']??"";
																$post=$data_comm['post_nom']??"";
																$prenom=$data_comm['prenom']??"";
												?>
                                                 <td><?php echo $nom." ".$post." ".$prenom;?> </td>
												<td><?php echo $data_comm['fonction'];?> </td>
												  <!--<td><?php echo $data_all_comm['id_ets'];?> </td>-->
							
												 <td><?php echo $data_all_comm['statut'];?> </td>
												 <td><?php echo $data_all_comm['lecture'];?> </td>
											
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_comm['id'];?>&table=communication&return=ig_agt_new_comm"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												<!-- <td>
													
														<a href=""><i class="fas fa-edit"></i></a>

														
													
												 </td>-->
											</tr>
											<?php $num++; }  ?>
										</tbody>
									</table>  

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
</body>
</html>