<?php require("ecole_head.php");?>

<body>
	

<?php require("ecole_nav.php"); ?>
	<div class="left-side-bar">
	<?php require('logo_menu.php');?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			


			<?php require("menu_ecole.php");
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
								<li class="breadcrumb-item"><a href="../ecole.php">Accueil</a></li>
									<li class="breadcrumb-item"><a href="ecole_accueil.php">Gestion caisse</a></li>
									<li class="breadcrumb-item active" aria-current="page">Journal des dépenses</li>
								</ol>
							</nav>
						</div>

						<?php require("ecole_caisse_menu.php");?>

					</div>
				</div>
                <div class="card-box mb-30">
                    
					<center><div class="pd-20">
						<h4 class="text-blue h4">Journal des dépenses</h4>
                        <p class="mb-0"><a class="btn btn-primary dropdown-toggle" href="ecole_caisse_sortie.php" role="button" >
                               Ajouter une dépense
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
      <th >Date</th>
      <th >Caissier</th>
	  <th >Actions</th>
     
                                   
								</tr>
							</thead>
							<tbody>
							<?php  
							$req=$con->query("SELECT * FROM caisse WHERE operation='Sortie' AND ecole='$id_ecole'AND annee='$annee_encours'  ORDER BY dat DESC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
							?>
							
							<tr>
								<td class="table-plus"><?php echo $n; ?> </td>
							
								<td><?php echo $data['id']; ?> </td>
								<td><?php echo $data['nom']; ?> </td>
								<td><?php echo $data['motif']; ?> </td>
								<td><?php echo $data['detail']; ?> </td>
								<td><?php echo round($data['montant'], 2); ?> <?php echo $data['devise']; ?> </th>
								<td><?php echo $data['dat']; ?><br>/<?php echo $data['heure']; ?> </td>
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
												<a class="dropdown-item" href="ecole_caisse_sortie_edit.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Editer</a>
												
                                               <a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=caisse&return=ecole_caisse_sortie_list"><i class="dw dw-delete-3"></i>Delete</a>
							
											</div>
										</div>
									</td>
							<!--<td><a href="delete_categorie.php?id=<?php echo $data['id']; ?>"><button type="button" class="btn" data-bgcolor="red" data-color="white"><i class="fa fa-trash"></i> Supprimer</button></a></td>
							--></tr>
							<?php $n++; } ?>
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