<?php require("ecole_head.php");?>
<body>
<?php
if (isset($_POST['btn'])) {
   // code...
  $lib=addslashes($_POST['lib']);
  $operation=addslashes($_POST['operation']);
  //$entreprise=addslashes($session['contact']);
  $req_eleve=$con->query("SELECT * FROM motif WHERE lib='$lib' AND operation='$operation' AND ecole='$id_ecole' ");
$data_eleve=$req_eleve->fetch_assoc();
if (isset($data_eleve['lib'])) {
	echo '<script type="text/javascript">
	window.alert("Moif existe déjà!");
  </script>';
}
else{
  $req_insert=$con->query("INSERT INTO motif (lib, operation,ecole) VALUES ('$lib','$operation' ,'$id_ecole')");

  // code...
 

  echo '<script type="text/javascript">
  window.alert("Ajouté!");
</script>';
}
 } 

 require("ecole_nav.php");
 ?>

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
									
									<li class="breadcrumb-item active" aria-current="page">Motifs caisse</li>
								</ol>
							</nav>
						</div>

						<?php require("ecole_caisse_menu.php");?>
					</div>
				</div>


		

				<div class="pd-20 card-box mb-30">
<h3 align="center">Nouvel motif caisse</h3><br/>
<form method="POST" enctype="multipart/form-data" action="">
<label>Libelle motif </label>
	<div class="form-group row">
		<div class="col-sm-12 col-md-10">
			<input name="lib" class="form-control" type="text"  required>
		</div>
	</div>
	<label>Type Opération </label>
		
	<div class="form-group row">
		<div class="col-sm-12 col-md-10">
		<select name="operation" class="form-control">
				
				 	<option value="Entre"> Entrée</option>
				 	<option value="Sortie"> Sortie</option>
				 	
				
			</select>
		</div>
	</div>
	
	
	<div class="form-group row">
			<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn" value="Enregistrer">
										
										
									</div>
									
									
								</div>
			</div>
	
</form>
							
</div>
				





			</div>


	<!-- Bordered table  start -->
				<div class="pd-20 card-box mb-30">
					<div class="clearfix mb-20">
						<div class="pull-left">
							<h4 class="text-blue h4">LISTE DES MOTIFS</h4>
							
						</div>
						
					</div>
					<table class="table table-bordered">
						<thead>
							<tr>
								<th scope="col">N*</th>
								<th scope="col">Libéllé</th>
								<th scope="col">Type opération</th>
								<th scope="col">Action</th>
								
							</tr>
						</thead>
						<tbody>
							<?php  
							$req=$con->query("SELECT * FROM motif WHERE ecole='$id_ecole' ORDER BY id DESC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								<th><?php echo $data['lib']; ?> </th>
								<th><?php echo $data['operation']; ?> </th>
							<td>
								
							
							
							<a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=motif&return=caisse_motif"><i class="dw dw-delete-3"></i></a>
                                                
						</tr>
							<?php $n++; } ?>
						</tbody>
					</table>
					
				</div>
				<!-- Bordered table End -->






			<?php require("footer.php"); ?>
		</div>
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/apexcharts/apexcharts.min.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<script src="vendors/scripts/dashboard.js"></script>
</body>
</html>