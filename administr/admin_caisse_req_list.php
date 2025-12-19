<?php require("administr_head.php");?>

<body>
	

<?php require("nav_admin.php"); ?>
	<div class="left-side-bar">
	<?php require('logo_menu.php');?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			


			<?php require("menu_admin.php");
			 ?>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20">
        <div class="min-height-200px">
		<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
                        <div class="title">
								<h4>Caisse & comptabilité</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="../administratif.php">Accueil</a></li>
									<li class="breadcrumb-item"><a href="caisse_rapport.php">Gestion caisse</a></li>
									<li class="breadcrumb-item active" aria-current="page">Journal des réquisitions</li>
								</ol>
							</nav>
						</div>

						<?php require("caisse_menu.php");
                        
                      
                $check_REQUI=$con->query("CREATE TABLE IF NOT EXISTS requisition(id VARCHAR(255) PRIMARY KEY, benef VARCHAR(255), motif VARCHAR(255), devise VARCHAR(255), det VARCHAR(255) ,mont VARCHAR(255),mont_pay VARCHAR(255), rest_pay VARCHAR(255),dat_req VARCHAR(255), heure VARCHAR(255),ecole VARCHAR(255), dat_pay VARCHAR(255),mois VARCHAR(255), annee VARCHAR(255),statut VARCHAR(255), caisse VARCHAR(255)) ENGINE=INNODB DEFAULT CHARSET=utf8");
	

                        
                        ?>

					</div>
				</div>
                <div class="card-box mb-30">
                    
					<center><div class="pd-20">
						<h4 class="text-blue h4">Journal des réquisitions</h4>
                        <p class="mb-0"><a class="btn btn-primary dropdown-toggle" href="" role="button" >
                              
								</a></p>
				
					</div></center>
                    
					<div class="pb-20">
						<!--<table class="table hover multiple-select-row data-table-export nowrap">-->
                        <div style="overflow-x:auto;">
                          <table class="data-table table stripe hover nowrap">
                        
							<thead>
								<tr>
                                    
									<th class="table-plus datatable-nosort">#</th>
									
									
									
									<th >Réf</th>
      
      <th >Benef</th>
      <th >Motif</th>
      
	  <th >Détail</th>
      <th >Montant</th>
      <th >Date req</th>
      <th >Mt. payé/Reste</th>
      <th >Date payé</th>
      <th >Ordonancié</th>
	  <th >Actions</th>
     
                                   
								</tr>
							</thead>
							<tbody>
							<?php  
							$req=$con->query("SELECT * FROM requisition WHERE ecole='$id_ecole'  ORDER BY dat_req DESC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
                                $rest=$data['rest_pay'];
                                if ($rest>0) {
                                    
                             
							?>
                            
							<tr>
								<td class="table-plus"><?php echo $n; ?> </td>
							
								<td><?php echo $data['id']; ?> </td>
								<td><?php echo $data['benef']; ?> </td>
								<td><?php echo $data['motif']; ?> </td>
								<td><?php echo $data['det']; ?> </td>
								<td><?php echo round($data['mont'], 2); ?> <?php echo $data['devise']; ?> </th>
                                <td><?php echo $data['dat_req']; ?><br>/<?php echo $data['heure']; ?> </td>
							
                                <td><?php echo round($data['mont_pay'], 2); ?> <?php echo $data['devise']; ?> <br>/<?php echo round($data['rest_pay'], 2); ?> <?php echo $data['devise']; ?></th>
								
								<td><?php echo $data['dat_pay']; ?> </td>
								<td><?php
                                        $id_caisse=$data['caisse'];
                                    $req_user=$con->query("SELECT * FROM administratif WHERE id='$id_caisse'");
                                    $data_user=$req_user->fetch_assoc();
                                
                                
                                echo $data_user['nom']??"Admin"; ?> </td>

								<td>
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="icon-copy fi-clipboard-pencil"></i></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<!--<a class="dropdown-item" href="abon_profil.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Profil</a>
												<a class="dropdown-item" href="abon_edit_abon.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Edit</a>
												<a class="dropdown-item" href="reservation_select_espace.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Reservation</a>
												<a class="dropdown-item" href="Client_historique.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Historique</a>-->
												<a class="dropdown-item" href="caisse_sortie.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Payer</a>
											<!--	
                                              <a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=caisse&return=ecole_caisse_sortie_list"><i class="dw dw-delete-3"></i>Delete</a>
                            -->
											</div>
										</div>
									</td>
							<!--<td><a href="delete_categorie.php?id=<?php echo $data['id']; ?>"><button type="button" class="btn" data-bgcolor="red" data-color="white"><i class="fa fa-trash"></i> Supprimer</button></a></td>
							--></tr>
                            <?php    }else {
                                
                            }

?>

							<?php
                               
                            
                            $n++; } ?>
							</tbody>
						</table>
                            </div>
					</div>
				</div>

			
			</div>




			<?php require("footer.php"); ?>
		</div>
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script>
</body>
</html>