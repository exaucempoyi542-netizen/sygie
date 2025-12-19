<?php require("ecole_head.php");?>
<body>
<?php require("ecole_nav.php");?>


	<div class="left-side-bar">

		<?php require('logo_menu.php');?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			

			<?php require("menu_ecole.php");


                $check_table=$con->query("CREATE TABLE IF NOT EXISTS salaire(id VARCHAR(255) PRIMARY KEY, brut VARCHAR(255), trans VARCHAR(255),famille VARCHAR(255), prime VARCHAR(255), avs VARCHAR(255), ret_abs VARCHAR(255),ret_scol VARCHAR(255), cnss VARCHAR(255),autr_ret VARCHAR(255), dat VARCHAR(255), fonction VARCHAR(255),  annee VARCHAR(255), ecole VARCHAR(255), devise VARCHAR(255)) ENGINE=INNODB DEFAULT CHARSET=utf8");

				$check_table_fiche=$con->query("CREATE TABLE IF NOT EXISTS fiche_paie(id int(11) AUTO_INCREMENT PRIMARY KEY, agent VARCHAR(255),brut VARCHAR(255), trans VARCHAR(255),famille VARCHAR(255), prime VARCHAR(255), avs VARCHAR(255), ret_abs VARCHAR(255),ret_scol VARCHAR(255), cnss VARCHAR(255),autr_ret VARCHAR(255), dat VARCHAR(255), fonction VARCHAR(255),  annee VARCHAR(255), ecole VARCHAR(255), devise VARCHAR(255), mois VARCHAR(255), total VARCHAR(255), total_ret VARCHAR(255), net VARCHAR(255), etat VARCHAR(255)) ENGINE=INNODB DEFAULT CHARSET=utf8");
				$check_table_fiche=$con->query("CREATE TABLE IF NOT EXISTS fiche_paie(id int(11) AUTO_INCREMENT PRIMARY KEY, agent VARCHAR(255),brut VARCHAR(255), trans VARCHAR(255),famille VARCHAR(255), prime VARCHAR(255), avs VARCHAR(255), ret_abs VARCHAR(255),ret_scol VARCHAR(255), cnss VARCHAR(255),autr_ret VARCHAR(255), dat VARCHAR(255), fonction VARCHAR(255),  annee VARCHAR(255), ecole VARCHAR(255), devise VARCHAR(255), mois VARCHAR(255), total VARCHAR(255), total_ret VARCHAR(255), net VARCHAR(255), etat VARCHAR(255)) ENGINE=INNODB DEFAULT CHARSET=utf8");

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
								<h4>Gestion salaire</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="../ecole.php">Accueil</a></li>
									<li class="breadcrumb-item active" aria-current="page">Gestion salaire</li>
								</ol>
							</nav>
						</div>

						<?php require("ecole_salaire_menu.php");?>

					</div>
				</div>

			<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 mb-30">
						<div class="card-box height-100-p overflow-hidden">
							<div class="profile-tab height-100-p">
								<div class="tab height-100-p">
									<ul class="nav nav-tabs customtab" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" data-toggle="tab" href="#timeline" role="tab">Salaire de base</a>
										</li>

										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#etat" role="tab">Etablir un bulletin de paie</a>
										</li>

										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#requisition" role="tab">Bulletin de paie</a>
										</li>
										
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#edbase" role="tab">Rapport paie</a>
										</li>
									<!--	
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#human" role="tab">Journal d'opérations</a>
										</li>
<br></br><br>
										
										
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#eg" role="tab">Actifs</a>
										</li>
										<b><span align="center" style="color:blue"> Rapport Comptabilité </span></b>
										
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#sg" role="tab">Passifs</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#etatmensuel" role="tab">Etat financier mensuel</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#etat" role="tab">Etat financier annuel</a>
										</li>
										
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#detail" role="tab">Actif Détaillé</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#detail" role="tab">Passif Détaillé</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#detail" role="tab">Bilan</a>
										</li>-->
										
										
									</ul>
									<div class="tab-content">
										<!-- Timeline Tab start -->
										<div class="tab-pane fade show active" id="timeline" role="tabpanel">
											<div class="pd-20">
												<form method="POST" action="ecole_salaire_base.php">
							
							
								<br>
									

							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input  class="btn btn-primary btn-lg btn-block" type="submit" name="btn_mat" value="Elaborer un salaire de base">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>
										<!-- Timeline Tab End -->
										<!-- Tasks Tab start -->





											<div class="tab-pane fade" id="etat" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="ecole_salaire_fiche_paie.php">
							
							
						
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Etablir une fiche de paie">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>




								<div class="tab-pane fade" id="requisition" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="GET" action="ecole_salaire_bull_list1.php">
						<br>

						<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Selectionner le Mois</label>
		<div class="col-sm-12 col-md-10">
			<select name="mois" class="form-control">
				
				<option value="09">Septembre</option>
				<option value="10">Octobre</option>
				<option value="11">Novembre</option>
				<option value="12">Décembre</option>
                <option value="01">Janvier</option>
				<option value="02">Février</option>
				<option value="03">Mars</option>
				<option value="04">Avril</option>
				<option value="05">Mai</option>
				<option value="06">Juin</option>
				<option value="07">Juillet</option>
				<option value="08">Aoùt</option>
			</select>
		</div>
	</div>

			<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Année Scolaire</label>
		<div class="col-sm-12 col-md-10">
			
				
				<select class="form-control" name="annee">
                                               
													<?php $req=$con->query("SELECT * FROM annee WHERE  ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
			</select>
		</div>
	</div>
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir le bulletin de paie">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>
	


 

										<div class="tab-pane fade" id="sg" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="rapport_sortie_globale.php">
							
							
									
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir la liste">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>





										<div class="tab-pane fade" id="eg" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="rapport_entre_globale.php">
							
							
									<label>Début</label>
							<div class="input-group custom">
								
								<input type="date" name="datdeb" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
													


								<label>Fin</label>
							<div class="input-group custom">
								
								<input type="date" name="datfin" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
						
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir la liste">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>






										<div class="tab-pane fade" id="primaire" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="ecole_caisse_sortie_list.php">
						<br>
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir journal des dépenses">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>




	<div class="tab-pane fade" id="human" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
															<form method="POST" action="rapport_caisse_no_repport.php">
							
							
								<label>Début</label>
							<div class="input-group custom">
								
								<input type="date" name="datdeb" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
													


								<label>Fin</label>
							<div class="input-group custom">
								
								<input type="date" name="datfin" class="form-control form-control-lg" required>
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-book"></i></span>
								</div>
							</div>
									

							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input  class="btn btn-primary btn-lg btn-block" type="submit" name="btn_mat" value="Voir le rapport">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>

							<div class="tab-pane fade" id="administratif" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="rapport_effectif_global.php">
							
							
								
						
						
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir la liste">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>



	<div class="tab-pane fade" id="edbase" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
															<form method="GET" action="pdf/ecole_rap_paie.php">
						<br>

	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Selectionner le Mois</label>
		<div class="col-sm-12 col-md-10">
			<select name="mois" class="form-control">
				
				<option value="09">Septembre</option>
				<option value="10">Octobre</option>
				<option value="11">Novembre</option>
				<option value="12">Décembre</option>
                <option value="01">Janvier</option>
				<option value="02">Février</option>
				<option value="03">Mars</option>
				<option value="04">Avril</option>
				<option value="05">Mai</option>
				<option value="06">Juin</option>
				<option value="07">Juillet</option>
				<option value="08">Aoùt</option>
			</select>
		</div>
	</div>

	<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">Année Scolaire</label>
		<div class="col-sm-12 col-md-10">
			
				
				<select class="form-control" name="annee">
                                               
													<?php $req=$con->query("SELECT * FROM annee WHERE  ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } ?>
												</select>
			</select>
		</div>
	</div>

<div class="form-group row">
		<label class="col-sm-12 col-md-2 col-form-label">STATUT PAIE</label>
		<div class="col-sm-12 col-md-10">
			<select name="statut" class="form-control">
				
				<option value="tous">Tous</option>
				<option value="payé">Payer</option>
				<option value="Non payé">Non Payer</option>
							</select>
		</div>
	</div>

							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir le bulletin de paie">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>


									</div>
								</div>
							</div>
						</div>
					</div>




			<?php require("../footer.php"); ?>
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