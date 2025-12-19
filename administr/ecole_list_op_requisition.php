<?php require("ecole_head.php");?>
<body>
<?php require("ecole_nav.php"); ?>
	<div class="left-side-bar">
	<?php require('logo_menu.php');?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			

			<?php require("menu_ecole.php");


$datdeb=$_GET['datdeb'];
$datfin=$_GET['datfin'];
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
                                    <li class="breadcrumb-item"><a href="ecole_liste_op.php">Liste des operations caisse</a></li>
									
									<li class="breadcrumb-item active" aria-current="page">Entrée et sortie</li>
								</ol>
							</nav>
						</div>

						<?php require("ecole_caisse_menu.php");?>

					</div>
				</div>

<?php  
if (isset($_GET['delete'])) {
	// code...
$ref=addslashes($_GET['id']);


	// code...
	$insert=$con->query("DELETE FROM  requisition WHERE id='$ref'");
$dete_caisse=$con->query("DELETE FROM  caisse WHERE id='$ref'");

   
echo "<script type='text/javascript'>
	swal($ref.' Supprimer !', {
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
				
		
<div class="pd-20 card-box mb-30">
					<div class="clearfix mb-20">
						<div class="pull-left">
							<h4 class="text-blue h4">LISTE DES OPERATIONS CAISSE</h4>
							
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
							$req=$con->query("SELECT * FROM requisition WHERE dat_req BETWEEN '$datdeb' AND '$datfin'   AND ecole='$id_ecole' ORDER BY dat_req DESC ");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
							?>
							<tr>
								<th><?php echo $n; ?> </th>
								<th><?php echo $data['id']; ?> </th>
								<th><?php echo $data['benef']; ?> </th>
								<th><?php echo $data['motif']; ?> </th>
								<th><?php echo $data['det']; ?> </th>
								<th><?php echo $data['mont']; ?> <?php echo $data['devise']; ?> </th>
								<th><?php echo $data['dat_req']; ?> </th>
								<th><?php echo $data['heure']; ?> </th>
							<td>
								<form method="GET" enctype="multipart/form-data" action="">
						        <input name="id" class="form-control" type="hidden" value="<?php echo $data['id']; ?>"  required>
	
							<div class="form-group row">
								                    <div class="col-sm-12">
									                    <div class="input-group mb-0">
										
											
											                <input class="btn btn-primary btn-lg btn-block" type="submit" name="delete" value="Supprimer">
										
										
									                    </div>
									
									
								                    </div>
							                    </div>
                            </form>
							<!--<a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=caisse&return=ecole_list_op_caisse"><i class="dw dw-delete-3"></i></a>
                            -->                   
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