<?php require("ecole_head.php");?>
<body>
<?php require("ecole_nav.php");?>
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
									<li class="breadcrumb-item active" aria-current="page">Gestion caisse</li>
								</ol>
							</nav>
						</div>

						<?php require("ecole_caisse_menu.php");?>

					</div>
				</div>

			<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 mb-30">
						<div class="card-box height-100-p overflow-hidden">
							<div class="profile-tab height-100-p">
								<div class="tab height-100-p">
									<ul class="nav nav-tabs customtab" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" data-toggle="tab" href="#timeline" role="tab">Journal des recettes</a>
										</li>

										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#primaire" role="tab">Journal des dépenses</a>
										</li>

										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#requisition" role="tab">Journal des requisitions</a>
										</li>
										
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#edbase" role="tab">Rapport caisse</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#comp" role="tab">Rapport comptabilite</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" data-toggle="tab" href="#human" role="tab">Journal d'opérations</a>
										</li>
										
										<!--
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
												<form method="POST" action="ecole_caisse_entre_list.php">
							
							
								<br>
									

							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input  class="btn btn-primary btn-lg btn-block" type="submit" name="btn_mat" value="Voir journal des recettes">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>
										<!-- Timeline Tab End -->
										<!-- Tasks Tab start -->





											<div class="tab-pane fade" id="comp" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="ecole_compt_accueil.php">
							<br/><br/>
							
						
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir le rapport">
										
										<!--<a class="btn btn-primary btn-lg btn-block" href="index.html">Sign In</a> -->
									</div>
								
								</div>
							</div>
						</form>
											</div>
										</div>




								<div class="tab-pane fade" id="requisition" role="tabpanel">
											<div class="pd-20 profile-task-wrap">
												<form method="POST" action="ecole_caisse_req_list.php">
						<br>
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										
											
											<input class="btn btn-primary btn-lg btn-block" type="submit" name="btn_pri" value="Voir journal des requisitions">
										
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
															<form method="POST" action="ecole_liste_op.php">
							
							
							<!--	<label>Début</label>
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
									
-->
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
															<form method="POST" action="ecole_caisse_rapport.php">
							
							
								<br>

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