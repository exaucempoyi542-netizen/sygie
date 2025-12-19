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
                                    <li class="breadcrumb-item"><a href="ecole_caisse_entre_list.php">Journal des recettes</a></li>
									
									<li class="breadcrumb-item active" aria-current="page">Entrée caisse</li>
								</ol>
							</nav>
						</div>

						<?php require("ecole_caisse_menu.php");?>

					</div>
				</div>


				<div class="pd-20 card-box mb-30">
				<center><div class="pd-20">
						<h4 class="text-blue h4">Entrée Caisse</h4>
                        <p class="mb-0"><a class="btn btn-primary dropdown-toggle" href="" role="button" ><!--mettre laliste avec tableau export-->
                                Voir liste
								</a></p>


								    
				
					</div></center>
					
						
						<form method="POST" enctype="multipart/form-data" action="pdf_caisse/ecole_pdf_fac.php">
						<input type="hidden" name="type" value="Entree">

							<label>Motif</label>
								<div class="input-group custom">
				<select name="motif" class="form-control">
				<?php $m=$con->query("SELECT * FROM motif WHERE operation='Entre' AND ecole='$id_ecole'");
				while ($section=$m->fetch_assoc()) {
				 	// code...
 
				 	?>
				 	<option value="<?php echo $section['lib'];?>"> <?php echo $section['lib'];?> </option>
				 	<?php
				 } ?>
			</select>
			<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
								<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">Détail motif</label>						
	
		<div class="col-sm-12 col-md-10">
			<input name="descr" class="form-control" type="text"  >
		</div>
	</div>

	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Montant</label>
		<div class="col-sm-12 col-md-10">
			<input name="montant" class="form-control" type="text"  required>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Devise</label>
		<div class="col-sm-12 col-md-10">
			<select name="devise" class="form-control">
				<option value="CDF">CDF</option>
				<option value="USD">USD</option>
			</select>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Déposant</label>
		<div class="col-sm-12 col-md-10">
			<input name="nom" class="form-control" type="text"  required>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Date</label>
		<div class="col-sm-12 col-md-10">
			<?php $date_op=date("Y-m-d");?>
			<input name="dat" value="<?php echo $date_op;?>" class="form-control" type="date"  required>
		</div>
	</div>
						<div class="form-group row">
									<div class="col-sm-12">
											<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_caisse" value="Enregistrer">
										
										
									</div>
									
									
								</div>
			</div>
	
</form>					
</div>
				
		
<div class="pd-20 card-box mb-30">
					<div class="clearfix mb-20">
						<div class="pull-left">
							<h4 class="text-blue h4">LISTE DES ENTREES CAISSE</h4>
							
						</div>
						
					</div>
					<table class="table table-bordered">
						<thead>
							<tr>
								<th scope="col">N*</th>
								<th scope="col">REF</th>
								<th scope="col">DEPOSANT</th>
								<th scope="col">MOTIF</th>
								<th scope="col">DETAIL</th>
								<th scope="col">MONTANT</th>
								<th scope="col">DATE</th>
								<th scope="col">HEURE</th>
								<th scope="col">Action</th>
								
							</tr>
						</thead>
						<tbody>
							<?php  
							$req=$con->query("SELECT * FROM caisse WHERE operation='Entree'  AND ecole='$id_ecole' ORDER BY dat DESC ");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								<th><?php echo $data['id']; ?> </th>
								<th><?php echo $data['nom']; ?> </th>
								<th><?php echo $data['motif']; ?> </th>
								<th><?php echo $data['detail']; ?> </th>
								<th><?php echo $data['montant']; ?> <?php echo $data['devise']; ?> </th>
								<th><?php echo $data['dat']; ?> </th>
								<th><?php echo $data['heure']; ?> </th>
							<td>
								
							
							
							<a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=caisse&return=ecole_caisse_entre"><i class="dw dw-delete-3"></i></a>
                                                
						</tr>
							<?php $n++; } ?>
						</tbody>
					</table>
					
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