<div class="user">
						<div class="avatar-sm float-left mr-2">
							<img src="logo_ecole/<?php echo $ecole_logo;?>" alt="..." class="avatar-img rounded-circle">
						</div>
						<div class="info">
							<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
								<span>
									<?php echo $nom_ecole;?>
									<span class="user-level"><?php echo $regime;?> </span>
									<span class="caret"></span>
								</span>
							</a>
							<div class="clearfix"></div>

							<div class="collapse in" id="collapseExample">
								<ul class="nav">
									<li>
										<a href="ecole_profil.php">
											<span class="link-collapse">Profil école</span>
										</a>
									</li>
									<li>
										<a href="ecole_update.php">
											<span class="link-collapse">Edit Profil</span>
										</a>
									</li>
									<li>
										<a href="ecole_parametre.php">
											<span class="link-collapse">Paramètres</span>
										</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
<ul class="nav nav-primary">
					<li class="nav-item active">
							<a href="ecole.php">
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

						<!--<li class="nav-item">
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
						</li>-->
						
						<li class="nav-item">
							<a href="">
								<i class="fas fa-briefcase"></i>
								<p>Patrimoine Ecole</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_acquisition.php">
								<i class="fas fa-briefcase"></i>
								<p>Paiement Acquisition</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_data_abonnement.php">
								<i class="fas fa-calendar"></i>
								<p>Abonnement </p>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_info.php">
								<i class="fas fa-info"></i>
								<p>Situation géographie</p>
		 					</a>
						</li>
						<li class="nav-item">
							<a href="ecole_smenu_config.php">
								<i class="fas fa-cogs"></i>
								<p>Configuration</p>
							</a>
						</li>
						
						<li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="flaticon-settings"></i>
							</span>
							<h4 class="text-section">Mes gestions</h4>
						</li>
						
						<li class="nav-item">
							<a href="ecole_smenu_comm.php">
								<i class="flaticon-chat-7"></i>
								<p>Messages & comm</p>
								<?php $req_comm=$con->query("SELECT * FROM communication WHERE destination='ecole_tous'  AND id_ets='$id_sous_prov_ecole' AND statut='valide' AND lecture='non lu' ORDER BY id DESC LIMIT 6");
                           $nbr_comtous=0;
						   while ($data_comm=$req_comm->fetch_assoc()) {
                            $users=$data_comm['users']??"";
							$nbr_comtous++;



}



								$req_comser=$con->query("SELECT * FROM communication WHERE destination='$nom_ecole' AND lecture='non lu' AND id_ets='$id_sous_prov_ecole' AND statut='valide' ORDER BY id DESC LIMIT 6");
								$nbrserv=0;
								while ($data_commser=$req_comser->fetch_assoc()) {
								 $users=$data_commser['users']??"";
						 
						 $nbrserv++;


							   


}

       $totacomm=$nbr_comtous+$nbrserv;                     
                           
?>

								<span class="badge badge-success"><?php echo $totacomm;?></span>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_smenu_eleve.php">
								<i class="fas fa-user-graduate"></i>
								<p>Gestion élève</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_smenu_enseignant.php">
								<i class="fas fa-user-tie"></i>
								<p>Gestion enseignant</p>
							</a>
						</li>

						<li class="nav-item">
							<a href="ecole_smenu_admin.php">
								<i class="fas fa-user-astronaut"></i>
								<p>Gestion Administratif</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_smenu_menu_paie.php">
								<i class="fas fa-dollar-sign"></i>
								<p>Gestion paiement</p>
							</a>
						</li>
						<li class="nav-item">
							<!--<a href="ecole_smenu_caisse.php">-->
							<a href="administr/ecole_accueil.php">
								<i class="fas fa-hand-holding-usd"></i>
								<p>Gestion Caisse</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="administr/ecole_salaire.php">
								<i class="fas fa-briefcase"></i>
								<p>Gestion salaire</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_smenu_cours.php">
								<i class="fas fa-briefcase"></i>
								<p>Gestion cours & cotation</p>
							</a>
						</li>
						
						<!--<li class="nav-item">
							<a href="ecole_smenu_deliberation.php">
								<i class="fas fa-briefcase"></i>
								<p>Deliberation & Pré-bulletin</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_smenu_palmares.php">
								<i class="fas fa-briefcase"></i>
								<p>Palmarès</p>
							</a>
						</li>-->
						<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="ecole_smenu_registre.php">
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
							<a href="ecole_smenu_corbeil.php">
								<i class="fas fa-user-graduate"></i>
								<p>Corbeil & historique</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_smenu_exetat.php">
								<i class="fas fa-user-graduate"></i>
								<p>Exetat</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_finaliste_edbase.php">
								<i class="fas fa-user-graduate"></i>
								<p>TENASSOP</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="ecole_finaliste_primaire.php">
								<i class="fas fa-user-graduate"></i>
								<p>ENAFEP</p>
							</a>
						</li>

						<!--<li class="nav-item">
							<a data-toggle="collapse" href="#hist">
								<i class="fas fa-joint"></i>
								<p>historique</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="hist">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="ecole_smenu_registre.php">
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
						</li>-->
						

						<li class="nav-item">
							<a href="">
								<i class="fas fa-user-graduate"></i>
								<p>Bibliothèque</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="">
								<i class="fas fa-user-graduate"></i>
								<p>Formation <br><i><pan style="color:red;">Non disponible</span></i></p>
							</a>
						</li>
						
						<li class="nav-item">
							<a href="ecole_smenu_comm.php">
								<i class="fas fa-phone"></i>
								<p>Gestion communication <br><pan style="color:red;">Non disponible</span></p>
							</a>
						</li>
						
							
					<!--	<li class="nav-item">
							<a data-toggle="collapse" href="#pres">
								<i class="fas fa-joint"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pres">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="ecole_smenu_registre.php">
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
							<a data-toggle="collapse" href="#sal">
								<i class="fas fa-phone"></i>
								<p>Gestion salaire</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="sal">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="">
											<span class="sub-item">Payer</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Pret</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Fiche de paie</span>
										</a>
									</li>
									<li>
										<a href="">
												<span class="sub-item">Rapport</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#courr">
								<i class="fas fa-phone"></i>
								<p>Gestion courrier</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="courr">
								<ul class="nav nav-collapse">

								
								<li>
										<a href="">
											<span class="sub-item">Indicateur courriers</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Envoi courrier</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Courrier reçu</span>
										</a>
									</li>
									
									<li>
										<a href="">
											<span class="sub-item">Archivage courriers</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste courriers</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#archiv">
								<i class="fas fa-briefcase"></i>
								<p>Archivage en ligne</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="archiv">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<span class="sub-item">Archiver document</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rechercher un doc</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste doc</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#doc">
								<i class="fas fa-phone"></i>
								<p>Gestion documents</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="doc">
								<ul class="nav nav-collapse">

								
								<li>
										<a href="">
											<span class="sub-item">Doc élève</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Doc Ens.</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Doc Admin</span>
										</a>
									</li>
									
									<li>
										<a href="">
											<span class="sub-item">Archivage courriers</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste courriers</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#ev">
								<i class="fas fa-phone"></i>
								<p>Gestion evenement</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="ev">
								<ul class="nav nav-collapse">

								
								<li>
										<a href="">
											<span class="sub-item">Nouvel</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste evenement</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rapport évenèment</span>
										</a>
									</li>
									
									<li>
										<a href="">
											<span class="sub-item">Archivage courriers</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste courriers</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#media">
								<i class="fas fa-phone"></i>
								<p>Gestion Multimédia</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="media">
								<ul class="nav nav-collapse">

								
								<li>
										<a href="">
											<span class="sub-item">Galerie photo</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Galerie Vidéo</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rapport évenèment</span>
										</a>
									</li>
									
									<li>
										<a href="">
											<span class="sub-item">Archivage courriers</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste courriers</span>
										</a>
									</li>
								</ul>
							</div>
						</li>-->
						
						
						

						<li class="nav-item">
							<a data-toggle="collapse" href="#submenu">
								<i class="fas fa-bars"></i>
								<p style="color:blue;">Bur. Gestionnaire</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="submenu">
								<ul class="nav nav-collapse">
									<li>
										<a data-toggle="collapse" href="#subnav1">
											<span class="sub-item">Pools</span>
											<span class="caret"></span>
										</a>
										<div class="collapse" id="subnav1">
											<ul class="nav nav-collapse subnav">
												<li>
													<a href="#">
														<span class="sub-item">Pool Primaire</span>
													</a>
												</li>
												<li>
													<a href="#">
														<span class="sub-item">Pool Secondaire</span>
													</a>
												</li>
											</ul>
										</div>
									</li>
									<!--<li>
										<a data-toggle="collapse" href="#subnav2">
											<span class="sub-item">Antennes</span>
											<span class="caret"></span>
										</a>
										<div class="collapse" id="subnav2">
											<ul class="nav nav-collapse subnav">
												<li>
													<a href="#">
														<span class="sub-item">Ant. SEr</span>
													</a>
												</li>
											</ul>
										</div>
									</li>-->
									<li>
										<a href="#">
											<span class="sub-item">Sous-division</span>
											<span class="badge badge-success">1</span>
										</a>
									</li>
									<li>
										<a href="#">
											<span class="sub-item">SERNIE</span>
										</a>
									</li>
									<li>
										<a href="#">
											<span class="sub-item">SECOPE</span>
										</a>
									</li>
								</ul>
							</div>
						</li>

						<li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
							<h4 class="text-section">Contacts SYGIE</h4>
						</li>
							<li class="nav-item">
							<a href="https://wa.me/<?php echo $contact_whatsapp;?>">
								<i class="flaticon-whatsapp"></i>
								<p>WhatsApp</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="tel://<?php echo $contact_tel;?>">
								<i class="flaticon-chat-7"></i>
								<p>SMS & Appel vocal</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="<?php echo $contact_facebook;?>">
								<i class="flaticon-facebook"></i>
								<p>Facebook</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="mailto:<?php echo $contact_email;?>">
							<i class="flaticon-envelope"></i>
								<p>E-mail</p>
							</a>
						</li>
							
						
							
						<li class="mx-4 mt-2">
							<a href="deconnexion.php" class="btn btn-primary btn-block"><span class="btn-label mr-2"> <i class="fa fa-heart"></i> </span>Deconnexion</a> 
						</li>
						
							
					</ul>
