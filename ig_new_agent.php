
	
<?php 

require("header_ig.php");
?>
<body>
<?php
if (isset($_POST['btn'])) {
	// code...
	$matricule=addslashes($_POST['matr']);
	$nom=addslashes($_POST['nom']);
	$post_nom=addslashes($_POST['pst']);
	$prenom=addslashes($_POST['prenom']);
	$sexe=addslashes($_POST['sexe']);
	$lieunaiss=addslashes($_POST['lieu']);
	$datenaiss=addslashes($_POST['datenaiss']);
	$dateng=addslashes($_POST['dateng']);
	$etatcivi=addslashes($_POST['etatcivil']);
	$etude=addslashes($_POST['etude']);
	$grade=addslashes($_POST['grade']);
	$fonction=addslashes($_POST['fonction']);
	$type_ets=addslashes($_POST['type_ets']);
	$id_ets=addslashes($_POST['id_sd']);
    $dat=date("Y-m-d");
	$pswrd="1234";
	$id=substr($nom, 0,3).date("is");
    $id_majuscule=strtoupper($id);
	$req_all_fonc=$con->query("SELECT * FROM agent WHERE matricule='$matricule' AND nom='$nom' AND post_nom='$post_nom' AND prenom='$prenom' AND sexe='$sexe' AND datenaiss='$datenaiss' AND dat_eng='$dateng' AND id_ets='$libelle_ig'");
											
											$data_all_fonct=$req_all_fonc->fetch_assoc();

                                            if (isset($data_all_fonct['matricule'])) {
                                                echo "<script type='text/javascript'>
												swal('Agent ".$nom." ".$post_nom." Existe déjà !', {
																	icon : 'success',
																	buttons: {        			
																		confirm: {
																			className : 'btn btn-success'
																		}
																	},
																});
											
											</script>";
                                               
                                            }else{

                                           

												
	
    $req_insert_user=$con->query("INSERT INTO users VALUES ('$id_majuscule', '$pswrd', 'ig_agent')");
    $req_insert_provlnce=$con->query("INSERT INTO agent VALUES ('$id_majuscule','$matricule', '$nom','$post_nom','$prenom','$sexe', '$lieunaiss','$datenaiss','$dateng','$etatcivi','$etude','$grade','$fonction','$type_ets','$id_ets','$pswrd')");


    echo "<script type='text/javascript'>
    swal('Agent ".$nom." ".$post_nom." Ajouté !', {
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
	<div class="loader-bg">
      <div class="loader-bar">
      </div>
   </div>
	<div class="wrapper">
		<div class="main-header">
			<!-- Logo Header -->
			<div class="logo-header" data-background-color="blue">
				
				<a href="" class="logo">
					<img src="logo_coord/<?php echo $logo_ig;?>" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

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


						

<?php require("raccourci_ig.php"); ?>
					
					



						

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

<?php require("menu_ig.php"); ?>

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
						<h4 class="page-title">IG</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="inspection_generale.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="ig_smenu_agent.php">Agent</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Ajouter</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
                    <br>
                   
                    



                    <h4 style="color:blue" class="page-title"> Enregistrement Agent <?php echo $libelle_ig;?></h4>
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
										<input type="hidden" name="type_ets" value="ig" ?>
										<input type="hidden" name="id_sd" value="<?php echo $libelle_ig;?>" ?>
										
										<div class="form-group">
												<label for="email2">Matricule</label>
												<input type="text" class="form-control" id="matr" placeholder="matricule" name="matr" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Nom</label>
												<input type="text" class="form-control" id="nom" placeholder="nom " name="nom" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Post-nom</label>
												<input type="text" class="form-control" id="pst" placeholder="postnom agent" name="pst" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Prénom</label>
												<input type="text" class="form-control" id="prenom" placeholder="prenom agent" name="prenom" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Sexe </label>
												<select class="form-control" name="sexe">
													
													<option value="M">
														M
													</option>
													<option value="F">
														F
													</option>
													
													
												</select>
												
												
											</div>
											<div class="form-group">
												<label for="email2">Lieu de Naissance</label>
												<input type="text" class="form-control" id="lieu" placeholder="Lieu de naissance" name="lieu" required>
												
											</div>
											<div class="form-group">
												<label for="email2">Date de naissance</label>
												<input type="date" class="form-control" id="datenaiss"  name="datenaiss" required>
												
											</div>

											<div class="form-group">
												<label for="email2">Date d'engagement</label>
												<input type="date" class="form-control" id="dateng"  name="dateng" required>
												
											</div>
                                            <div class="form-group">
												<label for="email2">Etat-civil </label>
												<select class="form-control" name="etatcivil">
													
													<option value="Marie(e)">
														Marie(é)
													</option>
													<option value="Celibataire">
														Celibataire
													</option>
                                                    <option value="Vaif(veuve)">
                                                    Vaif(veuve)
													</option>
                                                    <option value="Divorce">
                                                    Divorcé
													</option>
													
												</select>
												
												
											</div>

                                            <div class="form-group">
												<label for="email2">Niveau  étude </label>
												<select class="form-control" name="etude">
													
													<option value="D6">
														D6
													</option>
													<option value="G3">
														G3
													</option>
                                                    <option value="L2">
                                                    L2
													</option>
                                                    <option value="L3">
                                                    L3
													</option>
                                                    <option value="M2">
                                                    M2
													</option>
													
												</select>
												
												
											</div>
												<div class="form-group">
												<label for="email2">Grade </label>
												<select class="form-control" name="grade">
													<?php $req=$con->query("SELECT * FROM grade WHERE etablissement='$libelle_ig'");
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
												<label for="email2">Fonction </label>
												<select class="form-control" name="fonction">
													<?php $req=$con->query("SELECT * FROM fonct WHERE etablissement='$libelle_ig'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?> 
												</select>
												
												
											</div>
												
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Ajouter</button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='agent.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
</form>



							
<h4 class="page-title">Liste agents <?php echo $libelle_ig;?></h4>
<div style="overflow-x:auto;">
<table class="table table-head-bg-primary mt-4">
										<thead>
											<tr>
                                            <th scope="col">#</th>
                                            <th scope="col">ID</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
                                                <th scope="col">Date engagement</th>
                                                <th scope="col">Etat civil</th>
                                                <th scope="col">Niveau etude</th>
												<th scope="col">Grade</th>
                                                <th scope="col">Fonction</th>
                                                <th colspan="3" scope="col">Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM   agent WHERE  id_ets='$libelle_ig'  ORDER BY id DESC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
                                                $req_rol=$data_all_users['id'];
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
                                                <td><?php echo $data_all_users['id'];?></td>
                                                <td><?php echo $data_all_users['nom'];?></td>
												<td><?php echo $data_all_users['post_nom'];?></td>
												<td><?php echo $data_all_users['prenom'];?></td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lieunaiss'];?> <br/>
												<?php echo $data_all_users['datenaiss'];?> </td>
                                                <td><?php echo $data_all_users['dat_eng'];?> </td>
                                                <td><?php echo $data_all_users['etatcivil'];?> </td>
                                                <td><?php echo $data_all_users['niveau_etude'];?> </td>
												<td><?php echo $data_all_users['grade'];?> </td>
                                               
                                               
                                                <td><?php echo $data_all_users['fonction'];?> </td>
											
												<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=element_scolaire&return=ig_dossier"><i class="fas fa-trash"></i></a>

														
													
												 </td>
											     <td>
													
														
														<a href="ig_dossier_update1.php?idfonction=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>
							
																			
													
												 </td>
                                                 <td>
													
														<a title="Connexion " href="admin_change_session.php?user=<?php echo $data_all_users['id'];?>&session=administratif"><i class="fas fa-user"></i></a>

														
													
												 </td>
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