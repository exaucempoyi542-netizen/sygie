<div class="sidebar sidebar-style-2">			
			<div class="sidebar-wrapper scrollbar scrollbar-inner">
				<div class="sidebar-content">
					<div class="user">
						<div class="avatar-sm float-left mr-2">
                        <img src="logo_coord/<?php echo $coord_logo;?>" alt="..." class="avatar-img rounded-circle">
						</div>
						<div class="info">
							<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                            <span>
									<?php echo $libelle_coord_nat;?>
									<span class="user-level">Coordination Nationale </span>
									<span class="caret"></span>
								</span>
							</a>
							<div class="clearfix"></div>

							<div class="collapse in" id="collapseExample">
								<ul class="nav">
									<li>
										<a href="#profile">
											<span class="link-collapse">Mon Profil</span>
										</a>
									</li>
									<li>
										<a href="#edit">
											<span class="link-collapse">Edit Profil</span>
										</a>
									</li>
									<li>
										<a href="#settings">
											<span class="link-collapse">Paramètre</span>
										</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
                    
					<ul class="nav nav-primary">
						<li class="nav-item active">
							<a data-toggle="collapse" href="coord_nat.php" class="collapsed" aria-expanded="false">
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
							<a href="coord_nat_info.php">
								<i class="fas fa-info"></i>
								<p>Situation géographie</p>
							</a>
						</li>
						<!--<li class="nav-item">
							<a data-toggle="collapse" href="#base">
								<i class="fas fa-layer-group"></i>
								<p>Configuration</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="base">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<span class="sub-item">Annee scolaire</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item"></span>
										</a>
									</li>
								</ul>
							</div>
						</li>-->
						<li class="nav-item">
							<a data-toggle="collapse" href="#sd">
								<i class="fas fa-layer-group"></i>
								<p>Configuration</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="sd">
								<ul class="nav nav-collapse">
								<li>
										<a href="coord_nat_annee.php">
											<span class="sub-item">Année scolaire </span>
										</a>
									</li>
									<li>
										<a href="coord_nat_fonction.php">
											<span class="sub-item">fonction agent</span>
										</a>
									</li>
									<li>
										<a href="coord_nat_grade.php">
											<span class="sub-item">Grade agent</span>
										</a>
									</li>
                                    <li>
										<a href="coord_nat_service.php">
											<span class="sub-item">Service/cellule</span>
										</a>
									</li>
									<li>
										<a href="coord_nat_dossier.php">
											<span class="sub-item">Dossier agent </span>
										</a>
									</li>
									
									<li>
										<a href="coord_nat_comm.php">
											<span class="sub-item">Categorie communication</span>
										</a>
									</li>
									<li>
										<a href="coord_nat_emplac.php">
											<span class="sub-item">Emplacement document</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
                        <li class="nav-item">
							<a data-toggle="collapse" href="#prov">
								<i class="fas fa-university"></i>
								<p>Coord. provinciale</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="prov">
								<ul class="nav nav-collapse">
									<li>
										<a href="coord_nat_new_prov.php">
											<span class="sub-item">Ajouter coord provinciale</span>
										</a>
									</li>
									
									<li>
										<a href="coord_nat_menu_prov.php">
											<span class="sub-item">Effectifs global</span>
										</a>
									</li>
                                    <li>
										<a href="">
											<span class="sub-item">Listes ecole province</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rechercher province</span>
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#sprov">
								<i class="fas fa-university"></i>
								<p>S-Coord. provinciale</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="sprov">
								<ul class="nav nav-collapse">
									<li>
										<a href="coord_nat_new_sprov.php">
											<span class="sub-item">Ajouter scoord provinciale</span>
										</a>
									</li>
									
								<!--	<li>
										<a href="coord_sprov_menu_liste_ecole.php">
											<span class="sub-item">Effectifs global</span>
										</a>
									</li>
                                    <li>
										<a href="coord_sprov_ecole_menu_rech.php">
											<span class="sub-item">Listes ecole s-province</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rechercher s-province</span>
										</a>
									</li>-->
									
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#cresident">
								<i class="fas fa-university"></i>
								<p>Conseiller résident</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="cresident">
								<ul class="nav nav-collapse">
									<li>
										<a href="coord_nat_new_cresidant.php">
											<span class="sub-item">Ajouter C résidant</span>
										</a>
									</li>
								<li>
										<a href="">
											<span class="sub-item">Effectifs global</span>
										</a>
									</li>
                                    <li>
										<a href="">
											<span class="sub-item">Listes ecole C résidant</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rechercher c résidant</span>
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
										<a href="coord_nat_new_ecole.php">
											<span class="sub-item">Ajouter école</span>
										</a>
									</li>
									
								<li>
										<a href="">
											<span class="sub-item">Effectifs global</span>
										</a>
									</li>
                                    <li>
										<a href="">
											<span class="sub-item">Listes écoles</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rechercher école</span>
										</a>
									</li>
									
									 <li>
										<a href="">
											<span class="sub-item">Chef d'établissement</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						
						<li class="nav-item">
							<a data-toggle="collapse" href="#enseignant">
								<i class="fas fa-university"></i>
								<p>Gestion enseignant</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="enseignant">
								<ul class="nav nav-collapse">
									<li>
										<a href="coord_nat_new_ecole.php">
											<span class="sub-item">Ajouter un enseignant</span>
										</a>
									</li>
									
								<li>
										<a href="">
											<span class="sub-item">Effectifs global</span>
										</a>
									</li>
                                    <li>
										<a href="">
											<span class="sub-item">Listes enseignants</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rechercher enseigant</span>
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>
						
                       <!-- <li class="nav-item">
							<a href="sd_smenu_comm.php">
								<i class="flaticon-chat-7"></i>
								<p>Messages & comm</p>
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
						</li>-->
						<li class="nav-item">
							<a data-toggle="collapse" href="#sidebarLayouts">
								<i class="fas fa-th-list"></i>
								<p>Gestion agent CN</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="sidebarLayouts">
								<ul class="nav nav-collapse">
									<li>
										<a href="coord_nat_new_agent.php">
											<span class="sub-item">Ajouter agent</span>
										</a>
									</li>
									<li>
										<a href="coord_nat_rech_agent.php">
											<span class="sub-item">Attribué tache</span>
										</a>
									</li>

									<li>
										<a href="coord_nat_effect.php">
											<span class="sub-item">Effectifs</span>
										</a>
									</li>
                                    <li>
										<a href="sd_agent_menu_rech.php">
											<span class="sub-item">Mise à jour agent</span>
										</a>
									</li>
									<li>
										<a href="sd_agent_rech.php">
											<span class="sub-item">Rechercher agent</span>
										</a>
									</li>
									<!--<li>
										<a href="sd_new_agent.php">
											<span class="sub-item">Rechercher un agent</span>
										</a>
									</li>
									<li>
										<a href="compact-sidebar.html">
											<span class="sub-item">Role/tâche</span>
										</a>
									</li>-->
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
							<a data-toggle="collapse" href="#affect">
								<i class="fas fa-university"></i>
								<p>Commission affectation</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="affect">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<span class="sub-item">Comm. Ecole</span>
										</a>
									</li>
									 <li>
										<a href="">
											<span class="sub-item">Comm. Coordination</span>
										</a>
									</li>
							    	<li>
										<a href="">
											<span class="sub-item">Changement affectation</span>
										</a>
									</li>
                                    <li>
										<a href="">
											<span class="sub-item">Gestion commission</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Vérifier une commision</span>
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#affect">
								<i class="fas fa-university"></i>
								<p>Gestion mutation</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="affect">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<span class="sub-item">Coordination</span>
										</a>
									</li>
									 <li>
										<a href="">
											<span class="sub-item">Ecoles</span>
										</a>
									</li>
							    	<li>
										<a href="">
											<span class="sub-item">Historique Mutation</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Vérifier une mutation</span>
										</a>
									</li>
									
									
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
										<a href="">
											<span class="sub-item">New communication</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Rechercher</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste communication</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						
                       <li class="nav-item">
							<a data-toggle="collapse" href="#presence">
								<i class="far fa-calendar-alt"></i>
								<p>Gestion présence CN</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="presence">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<span class="sub-item">Signer présence</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste présence mensuel</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste présence annuel</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste présence périodique</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Liste Présence par agent</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#dime">
								<i class="fas fa-envelope-open"></i>
								<p>Gestion Dime école</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="dime">
								<ul class="nav nav-collapse">


								    <li>
										<a href="">
											<span class="sub-item">Dime école</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Dime administratif</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Dim enseignant</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Gestion dime</span>
										</a>
									</li>
									
									<li>
										<a href="overlay-sidebar.html">
											<span class="sub-item">Rapport dime</span>
										</a>
									</li>
									<li>
										<a href="compact-sidebar.html">
											<span class="sub-item">Liste dime</span>
										</a>
									</li>

									
								</ul>
							</div>
						</li>
 <!--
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
										<a href="overlay-sidebar.html">
											<span class="sub-item">Archivage courriers</span>
										</a>
									</li>
									<li>
										<a href="compact-sidebar.html">
											<span class="sub-item">Liste courriers</span>
										</a>
									</li>

									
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
										<a href="sidebar-style-1.html">
											<span class="sub-item">Archiver document</span>
										</a>
									</li>
									<li>
										<a href="overlay-sidebar.html">
											<span class="sub-item">Rechercher un doc</span>
										</a>
									</li>
									<li>
										<a href="compact-sidebar.html">
											<span class="sub-item">Liste doc</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
                        <li class="nav-item">
							<a data-toggle="collapse" href="#doss">
								<i class="fas fa-briefcase"></i>
								<p>Contôle dossier</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="doss">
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
								<i class="fas fa-map-marker-alt"></i>
								<p>Nos écoles</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="ecole">
								<ul class="nav nav-collapse">
									<li>
										<a href="sidebar-style-1.html">
											<span class="sub-item">Kinshasa</span>
										</a>
									</li>
									<li>
										<a href="overlay-sidebar.html">
											<span class="sub-item">Kongo central</span>
										</a>
									</li>
									<li>
										<a href="compact-sidebar.html">
											<span class="sub-item">Kwilu</span>
										</a>
									</li>
									
								</ul>
							</div>
						</li>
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
						</li>-->
						
						
						
						
						<li class="mx-4 mt-2">
							<a href="deconnexion.php" class="btn btn-primary btn-block"><span class="btn-label mr-2"> <i class="fa fa-heart"></i> </span>Deconnexion</a> 
						</li>
					</ul>
                    </div>
			</div>
		</div>