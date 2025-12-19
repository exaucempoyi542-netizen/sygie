
<div class="user">
						<div class="avatar-sm float-left mr-2">
							<img src="photo_enseignant/<?php echo $enseignant_logo;?>" alt="..." class="avatar-img rounded-circle">
						</div>
						<div class="info">
							<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
								<span>
									<?php echo $nom_enseignant;?>
									<span class="user-level"><?php echo  $librole??"Aucune";?> </span>
									<span class="caret"></span>
								</span>
							</a>
							<div class="clearfix"></div>

							<div class="collapse in" id="collapseExample">
								<ul class="nav">
									<li>
										<a href="administr_profil.php">
											<span class="link-collapse">Profil</span>
										</a>
									</li>
									<li>
										<a href="administr_edit_profil.php">
											<span class="link-collapse">Editer Profil</span>
										</a>
									</li>
									<li>
										<a href="administr_parametre.php">
											<span class="link-collapse">Paramètres</span>
										</a>
									</li>
									<li>
										<a href="deconnexion.php">
											<span class="link-collapse">Deconnexion</span>
										</a>
									</li>
								</ul>
							</div>
						</div>
					</div>

			<ul class="nav nav-primary">
					<li class="nav-item active">
							<a href="administratif.php">
								<i class="fas fa-home"></i>
								<p>Accueil</p>
							</a>
						</li>
						<li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
							<h4 class="text-section">Menu</h4>
						</li>
						<?php if ($statut=="off") {
								echo '<li class="nav-item">
								<a href="">
									
									<p>Non disponible </p>
									<p>Contacter l ecole </p>
								</a>
							</li>';
								
								
							}else{
								
							
							?>
						<li class="nav-item">
							<a href="">
								<i class="flaticon-chat-7"></i>
								<p>Messages & comm</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="">
								<i class="flaticon-clock-1"></i>
								<p>Mes présences</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="">
								<i class="flaticon-envelope-1"></i>
								<p>Mes courriers</p>
							</a>
						</li>
						
						<li class="nav-item">
							<a href="">
								<i class="icon-folder-alt"></i>
								<p>Mes archivages</p>
							</a>
						</li>

						<li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
							<h4 class="text-section">Mes tâches</h4>
						</li>
						<?php //$id_agent=addslashes($_SESSION["username"]);
						$req_role=$con->query("SELECT * FROM role_agent WHERE id='$id_admin'");
						$data_role=$req_role->fetch_assoc();
						if(isset($data_role['lib'])){
							?>
<?php if($data_role['lib']=="Caissier(e)"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_paiement.php">
								<i class="fas fa-dollar-sign"></i>
								<p>Gestion paiement</p>
							</a>
						</li>
						<li class="nav-item">
							<!--<a href="administr_smenu_caisse.php">-->
							<a href="administr/caisse_rapport.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Caisse</p>
							</a>
						</li>
						
						<?php 

}?>

<?php if($data_role['lib']=="Intendant"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						
						<?php 

}?>
<?php if($data_role['lib']=="Percepteur"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_paiement.php">
								<i class="fas fa-dollar-sign"></i>
								<p>Gestion paiement</p>
							</a>
						</li>
						<?php 

}?>
<?php if($data_role['lib']=="Controleur"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_paiement.php">
								<i class="fas fa-dollar-sign"></i>
								<p>Gestion paiement</p>
							</a>
						</li>
						<?php 

}?>
<?php if($data_role['lib']=="Tresorier(e)"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_paiement.php">
								<i class="fas fa-dollar-sign"></i>
								<p>Gestion paiement</p>
							</a>
						</li>
						<li class="nav-item">
							<!--<a href="administr_smenu_caisse.php">-->
							<a href="administr/caisse_rapport.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Caisse</p>
							</a>
						</li>
						<?php 

}?>



<?php if($data_role['lib']=="Comptable"){

?>
						<li class="nav-item">
							<!--<a href="administr_smenu_caisse.php">-->
							<a href="administr/caisse_rapport.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Caisse</p>
							</a>
						</li>
						
						<?php 

}?>

<?php if($data_role['lib']=="Administrateur(ce)"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="ecole_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									<li>
										<a href="ecole_smenu_pres_admin.php">
											<span class="sub-item">Présence Administratif</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_paiement.php">
								<i class="fas fa-dollar-sign"></i>
								<p>Gestion paiement</p>
							</a>
						</li>
						<li class="nav-item">
							<!--<a href="administr_smenu_caisse.php">-->
							<a href="administr/caisse_rapport.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Caisse</p>
							</a>
						</li>
						<li class="nav-item">
							<!--<a href="administr_smenu_caisse.php">-->
							<a href="administr/caisse_salaire.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Salaire</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="administr_smenu_cours.php">
								<i class="fas fa-briefcase"></i>
								<p>Gestion cours & cotation</p>
							</a>
						</li>
						<?php 

}?>

<?php if($data_role['lib']=="Promoteur"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_admin.php">
											<span class="sub-item">Présence Administratif</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_paiement.php">
								<i class="fas fa-dollar-sign"></i>
								<p>Gestion paiement</p>
							</a>
						</li>
						<li class="nav-item">
							<!--<a href="administr_smenu_caisse.php">-->
							<a href="administr/caisse_rapport.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Caisse</p>
							</a>
						</li>
						<li class="nav-item">
							<!--<a href="administr_smenu_caisse.php">-->
							<a href="administr/caisse_salaire.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Salaire</p>
							</a>
						</li>
						<?php 

}?>

<?php if($data_role['lib']=="Coordinnateur"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="ecole_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									<li>
										<a href="ecole_smenu_pres_admin.php">
											<span class="sub-item">Présence Administratif</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_paiement.php">
								<i class="fas fa-dollar-sign"></i>
								<p>Gestion paiement</p>
							</a>
						</li>
						
						<li class="nav-item">
							<!--<a href="administr_smenu_caisse.php">-->
							<a href="administr/caisse_salaire.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Salaire</p>
							</a>
						</li>
						<?php 

}?>
<?php if($data_role['lib']=="Conseiller(e) Pédagogie"){

?>
						<li class="nav-item">
							<a href="">
								<i class="fas fa-user-tie"></i>
								<p>Gestion enseignant</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="">
								<i class="fas fa-briefcase"></i>
								<p>Gestion cours & cotation</p>
							</a>
						</li>

						<?php 

}?>
<?php if($data_role['lib']=="Directeur de Discipline"){

?>
						

						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_admin.php">
											<span class="sub-item">Présence Administratif</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						
						<?php 

}?>


<?php if($data_role['lib']=="Secrétaire"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_cours.php">
								<i class="fas fa-briefcase"></i>
								<p>Gestion cours & cotation</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_admin.php">
											<span class="sub-item">Présence Administratif</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						
						<?php 

}?>

<?php if($data_role['lib']=="Prefet"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_enseignant.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion enseignant</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_admin.php">
											<span class="sub-item">Présence Administratif</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>


						
						<li class="nav-item">
							<a href="administr_smenu_cours.php">
								<i class="fas fa-briefcase"></i>
								<p>Gestion cours & cotation</p>
							</a>
						</li>
						<?php  
								if ($regime=="PRIVEE AGREEE") {

									

									}else {
										# code...
									
									?>

									
						<li class="nav-item">
							<a href="administr_smenu_paiement.php">
								<i class="fas fa-dollar-sign"></i>
								<p>Gestion paiement</p>
							</a>
						</li>
									<li class="nav-item">
							<!--<a href="administr_smenu_caisse.php">-->
							<a href="administr/caisse_rapport.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Caisse</p>
							</a>
						</li>
						<li class="nav-item">
							<!--<a href="administr_smenu_caisse.php">-->
							<a href="administr/caisse_salaire.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Salaire</p>
							</a>
						</li>
						<?php
								}
						?>


						<?php 

}?>

<?php if($data_role['lib']=="Directeur des Etudes"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_enseignant.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion enseignant</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_admin.php">
											<span class="sub-item">Présence Administratif</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_cours.php">
								<i class="fas fa-briefcase"></i>
								<p>Gestion cours & cotation</p>
							</a>
						</li>
						<?php 

}?>
<?php if($data_role['lib']=="info"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_enseignant.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion enseignant</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_admin.php">
											<span class="sub-item">Présence Administratif</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_cours.php">
								<i class="fas fa-briefcase"></i>
								<p>Gestion cours & cotation</p>
							</a>
						</li>
						<?php 

}?>

<?php if($data_role['lib']=="Directeur Primaire"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_enseignant.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion enseignant</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_admin.php">
											<span class="sub-item">Présence Administratif</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						
												
						<li class="nav-item">
							<a href="administr_smenu_cours.php">
								<i class="fas fa-briefcase"></i>
								<p>Gestion cours & cotation</p>
							</a>
						</li>
						
						<?php 

}?>

<?php if($data_role['lib']=="Directrice Maternelle"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_enseignant.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion enseignant</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_admin.php">
											<span class="sub-item">Présence Administratif</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a href="administr_smenu_cours.php">
								<i class="fas fa-briefcase"></i>
								<p>Gestion cours & cotation</p>
							</a>
						</li>
						

						

													
						
						
						<?php 

}?>
<?php if($data_role['lib']=="Sirmeraire"){

?>
						<li class="nav-item">
							<a href="administr_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="administr_smenu_registre.php">
											<span class="sub-item">Registre Elève</span>
										</a>
									</li>
									<li>
										<a href="administr_smenu_pres_ens.php">
											<span class="sub-item">Préstation enseignant</span>
										</a>
									</li>
									
								
									
								</ul>
							</div>
						</li>
						
						

<?php 

}
}

?>

					<!--	<li class="nav-item">
							<a href="enseignant_cours_affectes.php">
								<i class="flaticon-agenda-1"></i>
								<p>Fiche de cotation</p>
								<span class="badge badge-success"><?php echo $nombre_cours;?></span>
							</a>
						</li>
						<li class="nav-item">
							<a href="enseignant_paiement.php">
								<i class="flaticon-interface-6"></i>
								<p>Fiche de paie</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="enseignant_note.php">
								<i class="flaticon-web"></i>
								<p>Note de cours</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="enseignant_devoir.php">
								<i class="flaticon-presentation"></i>
								<p>TP & Devoirs</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="enseignant_interro.php">
								<i class="flaticon-presentation"></i>
								<p>Interrogations</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="enseignant_examen.php">
								<i class="flaticon-presentation"></i>
								<p>Examens</p>
							</a>
						</li>
						
						
					<li class="nav-item">
							<a href="enseignant_message.php">
								<i class="flaticon-chat-4"></i>
								<p>Messagerie</p>
							</a>
						</li>-->


						

					<?php	}	?>
							
						<li class="mx-4 mt-2">
							<a href="deconnexion.php" class="btn btn-primary btn-block"><span class="btn-label mr-2"> <i class="fa fa-heart"></i> </span>Deconnexion</a> 
						</li>
							
						
							
					</ul>
