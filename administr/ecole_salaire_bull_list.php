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
									<li class="breadcrumb-item"><a href="ecole_salaire.php">Gestion salaire</a></li>
									<li class="breadcrumb-item active" aria-current="page">Bulletin de paie</li>
								</ol>
							</nav>
						</div>

						<?php require("ecole_caisse_menu.php");
                        
                      
                $check_REQUI=$con->query("CREATE TABLE IF NOT EXISTS requisition(id VARCHAR(255) PRIMARY KEY, benef VARCHAR(255), motif VARCHAR(255), devise VARCHAR(255), det VARCHAR(255) ,mont VARCHAR(255),mont_pay VARCHAR(255), rest_pay VARCHAR(255),dat_req VARCHAR(255), heure VARCHAR(255),ecole VARCHAR(255), dat_pay VARCHAR(255),mois VARCHAR(255), annee VARCHAR(255),statut VARCHAR(255), caisse VARCHAR(255)) ENGINE=INNODB DEFAULT CHARSET=utf8");
	

                        
                        ?>

					</div>
				</div>
                <div class="card-box mb-30">
                    <?php 
					$annee=addslashes($_GET['annee']);
					//$=addslashes($_GET['classe']);					
					//$section=addslashes($_GET['section']);
					
					$mois=$_GET['mois'];
                       // $id=$_POST['id'];
							$mois_converti="";
							if($mois=="05"){
								$mois_converti="MAI";
							}else if($mois=="01"){
									$mois_converti="JANVIER";
							}else if(	$mois=="02"){
									$mois_converti="FEVRIER";
								}else if($mois=="O3"){
										$mois_converti="MARS";
								}else if($mois=="04"){
										$mois_converti="AVRIL";
								}else if($mois=="06"){
									$mois_converti="JUIN";
								}else if($mois=="07"){
									$mois_converti="JUILLET";
								}else if($mois=="08"){
									$mois_converti="AOUT";
								}else if($mois=="09"){
									$mois_converti="SEPTEMBRE";
								}else if($mois=="10"){
									$mois_converti="OCTOBRE";
								}else if($mois=="11"){
									$mois_converti="NOVEMBRE";
								}else if($mois=="12"){
									$mois_converti="DECEMBRE";
								}

                              
						?>



					<center><div class="pd-20">
						<h4 class="text-blue h4">BULLETIN DE PAIE MOIS DE <?php echo $mois_converti;?> <br> ANNEE SCOLAIRE :<?php echo $annee;?></h4>
                        <p class="mb-0"><a class="btn btn-primary dropdown-toggle" href="ecole_caisse_req_new.php" role="button" >
                              GENERER TOUS  LES BULLETINS
								</a></p>
				
					</div></center>
                    
					<div class="pb-20">
						<!--<table class="table hover multiple-select-row data-table-export nowrap">-->
                        <div style="overflow-x:auto;">
                          <table class="data-table table stripe hover nowrap">
                        
							<thead>
								<tr>
                                    
									<th class="table-plus datatable-nosort">#</th>
									
									
									
									<th >Agent</th>
      
      <th >Brut</th>
      <th >Transport</th>
      
	  <th >Alloc. Famill</th>
      <th >Prime</th>
      <th >Avance salaire</th>
      <th >CNSS</th>
      <th >Ret. absence</th>
      <th >Ret. scol</th>
	   <th >Autres retenu</th>
	    <th >Total</th>
		 <th >Total Retenu</th>
		  <th >Net à payé</th>
		   <th >Mont payé</th>
		    <th >Rest à paye</th>
	  <th >Actions</th>
     
                                   
								</tr>
							</thead>
							<tbody>
							<?php  
							$req=$con->query("SELECT * FROM fiche_paie WHERE ecole='$id_ecole' AND mois='$mois' AND annee='$annee'  ORDER BY id DESC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								$fonction=$data['fonction'];
								$id_agent=$data['agent'];


												
								
								// code...
							?>
							<tr>
								<td class="table-plus"><?php echo $n; ?> </td>
								 
								
									
							
								
									
								
							
									
								
								<td><?php
								
								if ($fonction=="Enseignant") {
    $req=$con->query("SELECT * FROM enseignant   WHERE id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
								// code...
								
								//$mtr_ense=$data_agent['id']??"";
								$noms=utf8_decode($data_agent['nom']??"");
								$post=utf8_decode($data_agent['post']??"");
                                $prenom=utf8_decode($data_agent['prenom']??"");
                                $noms=utf8_decode($noms." ".$post." ".$prenom);
                                $fonction_paie="Enseignant";

                                 $req=$con->query("SELECT * FROM Administratif   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
									$data_agent=$req->fetch_assoc();
		
}else {
     $req=$con->query("SELECT * FROM Administratif   WHERE ecole='$id_ecole'  AND id='$id_agent' ORDER BY nom ASC");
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

								
								
								echo $noms; ?> </td>
							
								<td><?php echo $data['brut']; ?> </td>
								<td><?php echo $data['trans']; ?> </td>
								<td><?php echo $data['famille']; ?> </td>
								<td><?php echo round($data['prime'], 2); ?>  </th>
                                <td><?php echo $data['avs']; ?> </td>
							
                                <td><?php echo round($data['cnss'], 2); ?>  </th>
								
								<td><?php echo $data['ret_abs']; ?> </td>
								<td><?php echo $data['ret_scol']; ?> </td>
								<td><?php echo $data['autr_ret']; ?> </td>
								<td><?php echo $data['total']; ?> </td>
								<td><?php echo $data['total_ret']; ?> </td>
								<td><?php echo $data['net']; ?> </td>
								<td><?php echo $data['mont_pay']; ?> </td>
								<td><?php echo $data['rest']; ?> <?php echo $data['devise']; ?></td>
								<!--<td><?php /*
                                        $id_caisse=$data['caisse'];
                                    $req_user=$con->query("SELECT * FROM administratif WHERE id='$id_caisse'");
                                    $data_user=$req_user->fetch_assoc();
                                
                                
                                echo $data_user['nom']??"Admin"; */
								
								?> </td>
									-->
								<td>
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="icon-copy fi-clipboard-pencil"></i></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<!--<a class="dropdown-item" href="abon_profil.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Profil</a>
												<a class="dropdown-item" href="abon_edit_abon.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Edit</a>
												<a class="dropdown-item" href="reservation_select_espace.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Reservation</a>-->
												<a class="dropdown-item" href="pdf/ecole_pdf_fiche_paie.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Fiche de paie</a>
												<a class="dropdown-item" href="ecole_salaire_fiche_edit.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Editer</a>
												
                                               <a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=requisition&return=ecole_caisse_req_list"><i class="dw dw-delete-3"></i>Delete</a>
							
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