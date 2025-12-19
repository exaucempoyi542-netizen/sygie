<div class="sidebar sidebar-style-2">			
			<div class="sidebar-wrapper scrollbar scrollbar-inner">
				<div class="sidebar-content">
					<div class="user">
						<div class="avatar-sm float-left mr-2">
							<img src="photo_agent/<?php echo $pic;?>" alt="..." class="avatar-img rounded-circle">
						</div>
						<div class="info">
							<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
								<span>
									<?php echo $nom_agent;?>
									<span class="user-level"><?php echo $fonction_agent;?> </span>
									<span class="caret"></span>
								</span>
							</a>
							<div class="clearfix"></div>

							<div class="collapse in" id="collapseExample">
								<ul class="nav">
									<li>
										<a href="agent_profil.php">
											<span class="link-collapse">Mon Profil</span>
										</a>
									</li>
									<li>
										<a href="sd_agent_info.php">
											<span class="link-collapse">Edit Profil</span>
										</a>
									</li>
									<li>
										<a href="agent_parametre.php">
											<span class="link-collapse">Paramètres</span>
										</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
					<ul class="nav nav-primary">
						<li class="nav-item active">
							<a data-toggle="collapse" href="agent.php" class="collapsed" aria-expanded="false">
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

						<li class="nav-item">
							<a href="sd_smenu_comm.php">
								<i class="flaticon-chat-7"></i>
								<p>Messages & comm</p>
								
								<?php $req_comm=$con->query("SELECT * FROM communication WHERE destination='agent_tous' AND id_ets='$libelle_sd' AND statut='valide' AND lecture='non lu' ORDER BY id DESC LIMIT 6");
                           $nbr_comtous=0;
						   while ($data_comm=$req_comm->fetch_assoc()) {
                            $users=$data_comm['users']??"";
							$nbr_comtous++;



}
$req_affect=$con->query("SELECT * FROM affect_agent WHERE id='$id_agent' ");
                        $data_affect=$req_affect->fetch_assoc();
                                $lib=$data_affect['lib']??"";


								$req_com=$con->query("SELECT * FROM communication WHERE destination='$lib' AND lecture='non lu' AND id_ets='$libelle_sd' AND statut='valide' ORDER BY id DESC LIMIT 6");
								$nbrserv=0;
								while ($data_comm=$req_com->fetch_assoc()) {
								 $users=$data_comm['users']??"";
						 
						 $nbrserv++;


							   


}

       $totacomm=$nbr_comtous+$nbrserv;                     
                           
?>

								<span class="badge badge-success"><?php echo $totacomm;?></span>
							</a>
						</li>
						<li class="nav-item">
							<a href="sd_smenu_pres_agent.php">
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
							<a href="agent_archivage_document.php">
								<i class="icon-folder-alt"></i>
								<p>Mes archivages</p>
							</a>
						</li>

						<?php $id_agent=addslashes($_SESSION["username"]);
						$req_role=$con->query("SELECT * FROM role_agent WHERE id='$id_agent'");
						$data_role=$req_role->fetch_assoc();
						if(isset($data_role['lib'])){
							?>


<?php if($data_role['lib']=="administrateur"){

?>
						<li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
							<h4 class="text-section">Vos tâches</h4>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#base">
								<i class="fas fa-cogs"></i>
								<p>Configuration</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="base">
								<ul class="nav nav-collapse">
									<li>
										<a href="sd_agent_new_fonction.php">
											<span class="sub-item">Ajouter Fonction</span>
										</a>
									</li>
									<li>
										<a href="sd_agent_new_grade.php">
											<span class="sub-item">Ajouter Grade</span>
										</a>
									</li>
									<li>
										<a href="sd_agent_new_service.php">
											<span class="sub-item">Service/cellule</span>
										</a>
									</li>
									<li>
										<a href="sd_agent_new_element_doss.php">
											<span class="sub-item">Element Dossier agent </span>
										</a>
									</li>
									<li>
										<a href="sd_agent_annee.php">
											<span class="sub-item">Année de service </span>
										</a>
									</li>
									<li>
										<a href="sd_new_cat_comm.php">
											<span class="sub-item">Categorie communication</span>
										</a>
									</li>
									<li>
										<a href="sd_agent_new_emplac.php">
											<span class="sub-item">Emplacement document</span>
										</a>
									</li>
								</ul>
							</div>
						</li>

						<li class="nav-item">
							<a data-toggle="collapse" href="#sidebarLayouts">
								<i class="fas fa-user-friends"></i>
								<p>Gestion agent SD</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="sidebarLayouts">
								<ul class="nav nav-collapse">
									<li>
										<a href="sd_new_agent_user.php">
											<span class="sub-item">Ajouter agent</span>
										</a>
									</li>
									<li>
										<a href="sd_agent_mj.php">
											<span class="sub-item">Mise à jour agent</span>
										</a>
									</li>
									
									<li>
										<a href="sd_agent_rech.php">
											<span class="sub-item">Profil agent</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste agent</span>
										</a>
									</li>
									
									
									<!--<li>
										<a href="static-sidebar.html">
											<span class="sub-item">Static Sidebar</span>
										</a>
									</li>
									<li>
										<a href="icon-menu.html">
											<span class="sub-item">Icon Menu</span>
										</a>
									</li>-->
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#comm">
								<i class="fas fa-phone"></i>
								<p>Gestion communication</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="comm">
								<ul class="nav nav-collapse">

								
									<li>
										<a href="sd_menu_comm.php">
											<span class="sub-item">New communication</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rechercher</span>
										</a>
									</li>
									<li>
										<a href="sd_liste_comm.php">
											<span class="sub-item">Liste communication</span>
										</a>
									</li>
									<!--<li>
										<a href="static-sidebar.html">
											<span class="sub-item">Static Sidebar</span>
										</a>
									</li>
									<li>
										<a href="icon-menu.html">
											<span class="sub-item">Icon Menu</span>
										</a>
									</li>-->
								</ul>
							</div>
						</li>

						<li class="nav-item">
							<a data-toggle="collapse" href="#presence">
								<i class="far fa-calendar-alt"></i>
								<p>Gestion présence</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="presence">
								<ul class="nav nav-collapse">
									<li>
										<a href="sd_agent_rech_presence.php">
											<span class="sub-item">Signer présence</span>
										</a>
									</li>
									<li>
										<a href="sd_smenu_list_pres_mens.php">
											<span class="sub-item">Liste présence mensuel</span>
										</a>
									</li>
									<li>
										<a href="sd_smenu_list_pres_anuel.php">
											<span class="sub-item">Liste présence annuel</span>
										</a>
									</li>
									<li>
										<a href="sd_smenu_list_pres_per.php">
											<span class="sub-item">Liste présence périodique</span>
										</a>
									</li>
									<li>
										<a href="sd_rech_agent_pres.php">
											<span class="sub-item">Liste Présence par agent</span>
										</a>
									</li>
									<!--<li>
										<a href="static-sidebar.html">
											<span class="sub-item">Static Sidebar</span>
										</a>
									</li>
									<li>
										<a href="icon-menu.html">
											<span class="sub-item">Icon Menu</span>
										</a>
									</li>-->
								</ul>
							</div>
						</li>

						<li class="nav-item">
							<a data-toggle="collapse" href="#courrier">
								<i class="fas fa-envelope-open"></i>
								<p>Gestion courrier</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="courrier">
								<ul class="nav nav-collapse">


									<li>
										<a href="sd_menu_ind_courrier.php">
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
										<a href="o">
											<span class="sub-item">Archivage courriers</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste courriers</span>
										</a>
									</li>

									<!--<li>
										<a href="static-sidebar.html">
											<span class="sub-item">Static Sidebar</span>
										</a>
									</li>
									<li>
										<a href="icon-menu.html">
											<span class="sub-item">Icon Menu</span>
										</a>
									</li>-->
								</ul>
							</div>
						</li>
						
						<li class="nav-item">
							<a data-toggle="collapse" href="#archiv">
								<i class="fas fa-briefcase"></i>
								<p>Archivage documents</p>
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
									<!--<li>
										<a href="static-sidebar.html">
											<span class="sub-item">Static Sidebar</span>
										</a>
									</li>
									<li>
										<a href="icon-menu.html">
											<span class="sub-item">Icon Menu</span>
										</a>
									</li>-->
								</ul>
							</div>
						</li>

						<li class="nav-item">
							<a data-toggle="collapse" href="#archiv">
								<i class="fas fa-briefcase"></i>
								<p>Contôle dossier</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="archiv">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<span class="sub-item">Tous les agents</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Par service</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Par agent</span>
										</a>
									</li>
									</ul>
							</div>
						</li>



						<li class="nav-item">
							<a data-toggle="collapse" href="#ecole">
								<i class="fas fa-university"></i>
								<p>Gestion école</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="ecole">
								<ul class="nav nav-collapse">
									<li>
										<a href="sd_new_ecole_user.php">
											<span class="sub-item">Ajouter école</span>
										</a>
									</li>
									<li>
										<a href="sd_ecole_menu_rech.php">
											<span class="sub-item">Listes écoles</span>
										</a>
									</li>
									<li>
										<a href="sd_menu_liste_ecole.php">
											<span class="sub-item">Effectifs global</span>
										</a>
									</li>
									<li>
										<a href="sd_rech_ecole.php">
											<span class="sub-item">Rechercher école</span>
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>
					<!--	<li class="nav-item">
							<a data-toggle="collapse" href="#pool">
								<i class="fas fa-th-list"></i>
								<p>POOL</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pool">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<span class="sub-item">Ajouter pool</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rapports pool</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste agents pool</span>
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#sernie">
								<i class="fas fa-vector-square"></i>
								<p>Antenne SERNIE</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="sernie">
								<ul class="nav nav-collapse">
									<li>
										<a href="sd_new_ecole_user.php">
											<span class="sub-item">Ajouter sernie</span>
										</a>
									</li>
									<li>
										<a href="sd_ecole_menu_rech.php">
											<span class="sub-item">Rapports sernie</span>
										</a>
									</li>
									<li>
										<a href="sd_menu_liste_ecole.php">
											<span class="sub-item">Liste agents sernie</span>
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#conseil">
								<i class="fas fa-layer-group"></i>
								<p>Conseiller orientation</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="conseil">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<span class="sub-item">Ajouter conseil</span>
										</a>
									</li>
									<li>
										<a href="sd_ecole_menu_rech.php">
											<span class="sub-item">Rapports sernie</span>
										</a>
									</li>
									<li>
										<a href="sd_menu_liste_ecole.php">
											<span class="sub-item">Liste agents sernie</span>
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>-->
						
						<li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
							<h4 class="text-section">Monitoring</h4>
						</li>

						
						
						
						<!--<li class="nav-item">
							<a href="widgets.html">
								<i class="fas fa-desktop"></i>
								<p>Rapports</p>
								<span class="badge badge-success">4</span>
							</a>
						</li>-->
						<li class="nav-item">
							<a data-toggle="collapse" href="#submenu">
								<i class="fas fa-bars"></i>
								<p>Rapports ecole</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="submenu">
								<ul class="nav nav-collapse">
									<li>
										<a data-toggle="collapse" href="#subnav1">
											<span class="sub-item">Statistiques</span>
											<span class="caret"></span>
										</a>
										<div class="collapse" id="subnav1">
											<ul class="nav nav-collapse subnav">
												<li>
													<a href="#">
														<span class="sub-item">ST1</span>
													</a>
												</li>
												<li>
													<a href="#">
														<span class="sub-item">ST2</span>
													</a>
												</li>
												<li>
													<a href="#">
														<span class="sub-item">ST3</span>
													</a>
												</li>
											</ul>
										</div>
									</li>
									<!--<li>
										<a data-toggle="collapse" href="#subnav2">
											<span class="sub-item">L</span>
											<span class="caret"></span>
										</a>
										<div class="collapse" id="subnav2">
											<ul class="nav nav-collapse subnav">
												<li>
													<a href="#">
														<span class="sub-item">Level 2</span>
													</a>
												</li>
											</ul>
										</div>
									</li>-->
									<li>
										<a href="#">
											<span class="sub-item">Tableau SYNOPTIQUE</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
					<?php } ?>

					<?php if($data_role['lib']=="sproved"){

?>
						<li class="nav-item">
							<a data-toggle="collapse" href="#ecole">
								<i class="fas fa-university"></i>
								<p>Gestion école</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="ecole">
								<ul class="nav nav-collapse">
									<li>
										<a href="sd_new_ecole_user.php">
											<span class="sub-item">Ajouter école</span>
										</a>
									</li>
									<li>
										<a href="sd_ecole_menu_rech.php">
											<span class="sub-item">Listes écoles</span>
										</a>
									</li>
									<li>
										<a href="sd_menu_liste_ecole.php">
											<span class="sub-item">Effectifs global</span>
										</a>
									</li>
									<li>
										<a href="sd_rech_ecole.php">
											<span class="sub-item">Rechercher école</span>
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#sidebarLayouts">
								<i class="fas fa-th-list"></i>
								<p>Gestion agent</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="sidebarLayouts">
								<ul class="nav nav-collapse">
									<!--<li>
										<a href="sd_new_agent_user.php">
											<span class="sub-item">Mise à jour</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Affectation</span>
										</a>
									</li>-->
									<li>
										<a href="sd_rech_agent_user.php">
											<span class="sub-item">Rechercher agent</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Listes agents</span>
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>

						<li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
							<h4 class="text-section">Monitoring</h4>
						</li>

						
						
						
						<!--<li class="nav-item">
							<a href="widgets.html">
								<i class="fas fa-desktop"></i>
								<p>Rapports</p>
								<span class="badge badge-success">4</span>
							</a>
						</li>-->
						<li class="nav-item">
							<a data-toggle="collapse" href="#submenu">
								<i class="fas fa-bars"></i>
								<p>Rapports ecole</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="submenu">
								<ul class="nav nav-collapse">
									<li>
										<a data-toggle="collapse" href="#subnav1">
											<span class="sub-item">Statistiques</span>
											<span class="caret"></span>
										</a>
										<div class="collapse" id="subnav1">
											<ul class="nav nav-collapse subnav">
												<li>
													<a href="#">
														<span class="sub-item">ST1</span>
													</a>
												</li>
												<li>
													<a href="#">
														<span class="sub-item">ST2</span>
													</a>
												</li>
												<li>
													<a href="#">
														<span class="sub-item">ST3</span>
													</a>
												</li>
											</ul>
										</div>
									</li>
									<!--<li>
										<a data-toggle="collapse" href="#subnav2">
											<span class="sub-item">L</span>
											<span class="caret"></span>
										</a>
										<div class="collapse" id="subnav2">
											<ul class="nav nav-collapse subnav">
												<li>
													<a href="#">
														<span class="sub-item">Level 2</span>
													</a>
												</li>
											</ul>
										</div>
									</li>-->
									<li>
										<a href="#">
											<span class="sub-item">Tableau SYNOPTIQUE</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
					
					<?php } ?>

<?php } ?>
						<li class="nav-item">
							<a data-toggle="collapse" href="#forms">
								<i class="fas fa-pen-square"></i>
								<p>A propos</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="forms">
								<ul class="nav nav-collapse">
									<li>
										<a href="forms/forms.html">
											<span class="sub-item">CDIR</span>
										</a>
									</li>
									<li>
										<a href="forms/forms.html">
											<span class="sub-item">SYGIE</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						
						<li class="mx-4 mt-2">
							<a href="deconnexion.php" class="btn btn-primary btn-block"><span class="btn-label mr-2"> <i class="fa fa-heart"></i> </span>Deconnexion</a> 
						</li>
					</ul>
                    </div>
			</div>
		</div>