
	
<?php 

require("header_agent_ig.php");
?>
<body>
	


						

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
<?php $service=addslashes($_POST['service']);


?>
		<div class="main-panel">
			<div class="content">
				
				<div class="page-inner mt--5">
					<br><br>

					<div class="page-header">
						<h4 class="page-title">AGENT IG</h4>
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
								<a href="ig_agent_liste.php">Liste Agent</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="">Service : <?php echo $service;?></a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
                    <br>
                   
                    



                    



							
<center><h4 style="color:blue" class="page-title">LISTE AGENTS SERVICE <span style="color: red;"> <?php echo $service;?></span></h4></center>


<div class="card">
                                                        <div class="card-header">
															<div class="card-head-row">
                                    							<div class="card-title">Total Agent ---MF:<b><span style="color: red;"> 
                                                
                                               							
                                                                <?php
                                                                
                                                                
                                                                
                                                                
                                                                $req_all_elev=$con->query("SELECT * FROM affect_agent  WHERE  lib='$service'  ");
                                             $nbr_elev=0;
                                             while ($data_all_eleve=$req_all_elev->fetch_assoc()) {
                                                $id_agent=$data_all_eleve['id'];
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>		 <span>---M:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM agent   WHERE id='$id_agent' AND sexe='M'   ");
                                             $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                         }
                                                         echo $nbr_elev_M;

                                                         ?> </span></b>

														<span>---F:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM agent  WHERE id='$id_agent' AND sexe='F' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b>
														 
														
														
														</div>
										<div class="card-tools">
                                        
										<form method="POST" action="rapport_ig/rap_agent_tous.php">
					
						
					<input name="service" value="<?php echo $service;?>" type="hidden">
					
					
						
						
							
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
											<tr>
                                            <th scope="col">#</th>
                                            <th scope="col">ID</th>
                                            <th scope="col">Matricule</th>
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
											$req_all_users=$con->query("SELECT * FROM   agent WHERE  id='$id_agent'  ORDER BY nom ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
                                                $req_rol=$data_all_users['id'];
												// code...
											?>
											<tr>
												<td><?php echo $num;?></td>
                                                <td><?php echo $data_all_users['id'];?></td>
                                                <td><?php echo $data_all_users['matricule'];?></td>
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
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=agent&return=ig_agent_liste_agent_tous"><i class="fas fa-trash"></i></a>

														
													
												 </td>
											     <td>
													
														
														<a href="ig_dossier_update1.php?idfonction=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>
							
																			
													
												 </td>
                                                 <td>
													
														<a title="Connexion " href="admin_change_session.php?user=<?php echo $data_all_users['id'];?>&session=ig_agent"><i class="fas fa-user"></i></a>

														
													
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