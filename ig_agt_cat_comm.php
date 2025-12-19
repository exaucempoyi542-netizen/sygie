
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
								<a href="ig_agt_menu_new_comm.php">Menu</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
                            <li class="nav-item">
								<a href="">Catégorie communication</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
                    <br>

<br><br>
<h4 class="page-title"> Catégorie communication </h4>
<?php $req_element=$con->query("SELECT * FROM cat_comm WHERE id_ets='$lib_ets' ");
					$data_element_scolaire=$req_element->fetch_assoc(); 
					
                    if (isset($_POST['btn_element_scolaire'])) {
                        $lib_sc=addslashes($_POST["element_scolaire"]);
                        $ets_sc=addslashes($_POST["type_ets"]);
                        $id_ets=addslashes($_POST["id_sd"]);
                       
						$req_v=$con->query("SELECT * FROM cat_comm WHERE lib='$lib_sc' AND id_ets='$lib_ets' ");
						$data_v=$req_v->fetch_assoc(); 
			
						
						 
					   
						if (isset($data_v['lib'])) {
						  echo "<script type='text/javascript'>
					swal(' Catégorie ".$lib_sc." existe déjà!', {
										icon : 'success',
										buttons: {        			
											confirm: {
												className : 'btn btn-success'
											}
										},
									});
				
				</script>"; 
						}else{
                            
                         
                            $req_insert=$con->query("INSERT INTO cat_comm (lib, ets, id_ets)  VALUES ('$lib_sc', '$ets_sc','$id_ets')");
                            //header("location: ../ecole_info.php");
                            echo "<script type='text/javascript'>
                            swal(' Catégorie ".$lib_sc." ajoutée !', {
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
										<input type="hidden" name="type_ets" value="<?php echo $type_ets;?>" ?>
										<input type="hidden" name="id_sd" value="<?php echo $lib_ets;?>" ?>
										<!--<input type="hidden" name="id" value="<?php echo $id_agent;?>" ?>-->
										
											<div class="form-group">
												<label for="email2">Libelle (ex. note de service, communique necrologie, communique de service...)</label>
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



							
<h4 class="page-title">Liste catégorie communication <?php echo $lib_ets;?></h4>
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
											$req_all_users=$con->query("SELECT * FROM cat_comm WHERE  id_ets='$lib_ets'  ORDER BY lib ASC");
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
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=cat_comm&return=ig_agt_cat_comm"><i class="fas fa-trash"></i></a>

														
													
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
</html> ²