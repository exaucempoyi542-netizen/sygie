<?php require("administr_head.php");?>

<body>
<?php require("nav_admin.php");?>
	<div class="left-side-bar">
	<?php require('logo_menu.php');?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			

			<?php require("menu_admin.php");
			    $id=!empty($_GET['id']) ? trim($_GET['id']) : '';



				$req_req=$con->query("SELECT * FROM fiche_paie WHERE id='$id'");

				$data_req=$req_req->fetch_assoc();
                $fonction=$data_req['fonction'];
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
									<li class="breadcrumb-item"><a href="caisse_salaire.php">Gestion salaire</a></li>
									<li class="breadcrumb-item"><a href="">Paiement salaire</a></li>
								
									<li class="breadcrumb-item active" aria-current="page">Sortie caisse</li>
								</ol>
							</nav>
						</div>

						<?php require("caisse_nav_salaire.php");?>

					</div>
				</div>


				<div class="pd-20 card-box mb-30">
				<center><div class="pd-20">
						<h4 class="text-blue h4">PAIEMENT SALAIRE</h4>
                        <p class="mb-0"><a class="btn btn-primary dropdown-toggle" href="" role="button" ><!--mettre laliste avec tableau export-->
                                Voir liste
								</a></p>


								    
				
					</div>
				</center>
					
						
			<form method="POST" enctype="multipart/form-data" action="pdf_caisse/caisse_pdf_fac_paie.php">
						<input type="hidden" name="type" value="Sortie">
                        <input type="hidden" name="id_paie" value="<?php echo $data_req['id'];?>">
                <input type="hidden" name="motif" value="Paiement salaire">
                       
						<!--	<label>Motif</label>
					<div class="input-group custom">

						<select name="motif" class="form-control">
				 				<option value="<?php echo $data_req['motif'];?>"> <?php echo $data_req['motif'];?> </option>
						</select>

							<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
							</div>
					</div>-->
                    <div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">PERIODE DE PAIE</label>
		<div class="col-sm-12 col-md-10">
			<label ><?php echo $data_req['mois'];?>/ <?php echo date("Y");?></label>
		
			<input name="descr" value="<?php echo $data_req['mois'];?>/ <?php echo date("Y");?>" class="form-control" type="hidden"  required>
		</div>
	</div>
					<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">TOTAL SALAIRE</label>
		<div class="col-sm-12 col-md-10">
			<label ><?php echo $data_req['total'];?> <?php echo $data_req['devise'];?></label>
		
			<input name="total" value="<?php echo $data_req['total'];?>" class="form-control" type="hidden"  required>
		</div>
	</div>

					<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">TOTAL RETENU</label>						
	
							<div class="col-sm-12 col-md-10">
                                <label ><?php echo $data_req['total_ret'];?> <?php echo $data_req['devise'];?></label>
		
								<input name="totatl_ret" class="form-control" value="<?php echo $data_req['total_ret'];?>" type="hidden"  >
							</div>
					</div>

	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">NET A PAYER </label>
		<div class="col-sm-12 col-md-10">
			<label ><?php echo $data_req['net'];?> <?php echo $data_req['devise'];?></label>
		
			<input name="rest_pay" class="form-control" value="<?php echo $data_req['net'];?>" type="hidden"  required>
			<input name="id_req" class="form-control" value="<?php echo $data_req['id'];?>" type="hidden"  required>
			<input name="devise_req" class="form-control" value="<?php echo $data_req['devise'];?>" type="hidden"  required>
	
		
		</div>
	</div>

    <?php 
    
    $fonction=$data_req['fonction'];
    $id_agent=$data_req['agent'];
    if ($fonction=="Enseignant") {
    $req=$con->query("SELECT * FROM enseignant   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
								// code...
								
								//$mtr_ense=$data_agent['id']??"";
								$noms=utf8_decode($data_agent['nom']??"");
								$post=utf8_decode($data_agent['post']??"");
                                $prenom=utf8_decode($data_agent['prenom']??"");
                                $noms=utf8_decode($noms." ".$post." ".$prenom);
                                $fonction_paie="Enseignant";

                                 $req=$con->query("SELECT * FROM administratif   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
		
}else {
     $req=$con->query("SELECT * FROM administratif   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
								// code...
								
								//$mtr_ense=$data_agent['id']??"";
								$noms=$data_agent['nom']??"";
								$post=$data_agent['post']??"";
                                $prenom=$data_agent['prenom']??"";
                                $noms=utf8_decode($noms." ".$post." ".$prenom);
                                $fonct_admin=$data_agent['fonction']??"";
                                $fonction_paie=$fonct_admin;


                                 $req=$con->query("SELECT * FROM Administratif   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
		
}
?>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">BENEFICIAIRE :</label>
		<div class="col-sm-12 col-md-10">		
            
			<input name="nom" value="<?php echo $noms;?>"  class="form-control" type="text"  required>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">MONTANT PAYER</label>
		<div class="col-sm-12 col-md-10">

			<input name="montant" class="form-control" type="text"  required>
		</div>
	</div>

	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">DEVISE</label>
		<div class="col-sm-12 col-md-10">
			<select name="devise" class="form-control">
			<option value="CDF">CDF</option>
				<option value="USD">USD</option>
			</select>
		</div>
	</div>
	
	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">DATE </label>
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
							<h4 class="text-blue h4">LISTE DES SORTIES CAISSE</h4>
							
						</div>
						
					</div>
					<table class="table table-bordered">
						<thead>
							<tr>
								<th scope="col">N*</th>
								<th scope="col">REF</th>
								<th scope="col">BENEFICIAIRE</th>
								<th scope="col">MOTIF</th>
								<th scope="col">DETAIL</th>
								<th scope="col">MONTANT</th>
								<th scope="col">DATE</th>
								<th scope="col">HEURE</th>
								<!--<th scope="col">Action</th>-->
								
							</tr>
						</thead>
						<tbody>
							<?php  
							$req=$con->query("SELECT * FROM caisse WHERE operation='Sortie' AND ecole='$id_ecole'  ORDER BY dat DESC ");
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
								
							
							
							<a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=caisse&return=caisse_sortie"><i class="dw dw-delete-3"></i></a>
							                  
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