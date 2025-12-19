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
							<a data-toggle="collapse" href="ig_agent.php" class="collapsed" aria-expanded="false">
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
							</a>
						</li>
						<li class="nav-item">
							<a href="sd_smenu_pres_agent.php">
								<i class="flaticon-clock-1"></i>
								<p>Mes présences</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="tel://<?php echo $contact_tel;?>">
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
						$req_role=$con->query("SELECT * FROM role_agent WHERE id_ets='$libelle_national'AND id='$id_agent'");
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
										<a href="nat_agent_new_fonction.php">
											<span class="sub-item">Ajouter Fonction</span>
										</a>
									</li>
									<li>
										<a href="nat_agent_new_grade.php">
											<span class="sub-item">Ajouter Grade</span>
										</a>
									</li>
									<li>
										<a href="nat_agent_new_service.php">
											<span class="sub-item">Service/cellule</span>
										</a>
									</li>
									<li>
										<a href="nat_agent_new_element_doss.php">
											<span class="sub-item">Element Dossier agent </span>
										</a>
									</li>
									<li>
										<a href="nat_agent_annee.php">
											<span class="sub-item">Année de service </span>
										</a>
									</li>
									<li>
										<a href="nat_new_cat_comm.php">
											<span class="sub-item">Categorie communication</span>
										</a>
									</li>
									<li>
										<a href="nat_agent_new_emplac.php">
											<span class="sub-item">Emplacement document</span>
										</a>
									</li>
								</ul>
							</div>
						</li>

						<li class="nav-item">
							<a data-toggle="collapse" href="#sidebarLayouts">
								<i class="fas fa-user-friends"></i>
								<p>Gestion Agent ministère</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="sidebarLayouts">
								<ul class="nav nav-collapse">
									<li>
										<a href="nat_new_agent_user.php">
											<span class="sub-item">Ajouter agent</span>
										</a>
									</li>
									<li>
										<a href="nat_agent_menu_rech.php">
											<span class="sub-item">Mise à jour agent</span>
										</a>
									</li>
									<li>
										<a href="sd_agent_rech.php">
											<span class="sub-item">Rechercher agent</span>
										</a>
									</li>
									<li>
										<a href="nat_smenu_agent_liste.php">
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
										<a href="nat_new_cat_comm.php">
											<span class="sub-item">Categorie communication</span>
										</a>
									</li>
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
										<a href="overlay-sidebar.html">
											<span class="sub-item">Archivage courriers</span>
										</a>
									</li>
									<li>
										<a href="compact-sidebar.html">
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
								<p>Gestion provinces Ed.</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="ecole">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<span class="sub-item">Ajouter province</span>
										</a>
									</li>
									<li>
										<a href="">
											<!-- mettre le rapport avec la possibilité d'imprimer au dessus-->
											<!-- il affiche une liste avec sous liste province ex. province kongo centrale il affiche ex: province kongo centrale/boma/ il affiche les prov ed. avec leur détail provinces/territoire ou ville avec un sous-total y compris les détails de chaque proved., sur chaque sous province ou à la fin mettre un sous total de chaque province ex kongo centraral , à la fin effectifs global de toute les provinces rdc, sa province ,ville/territoire,secteur/commune, adresse, telepone,nbr agent, nbr sp (possibilite de voir les détail de ses sp avec leur adresse et autre voir rapport rechercher province ), nbr ecole, nombre eleve, nombre enseignant,nbr administratif -->
										
											<span class="sub-item">Liste détailé</span>
										</a>
									</li>
									<li>
										<a href="">
											<!-- au dessu il affiche statistique voir rapport, effectifs global de toute province,province origine p, territoire origine p, nbr agent, nbr sp, nbr ecole, nombre eleve, nombre enseignant,nbr administratif -->
										
											<span class="sub-item">Liste global</span>
										</a>
									</li>
									<li>
										<a href="">
											<!-- voir rapport sp , sa province ex kinshasa ,ville/territoire,secteur/commune, adresse, telepone, liste sp voir détail, nbr ecole par sp, nombre eleve, nombre enseignant sp ,nbr administratif sp vr detail-->
										
											<span class="sub-item">Rechercher province Ed.</span>
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#pool">
								<i class="fas fa-th-list"></i>
								<p>Gestion S-province Ed.</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="pool">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<!-- choisir sa province ed.-->
										
											<span class="sub-item">Ajouter s-province</span>
										</a>
									</li>
									<li><!-- il affiche laliste détaillé de chaque sp selon prov ed. et prov , donc deux menu panel: mettre le liste global par prov ed., et par province du pays il affiche les sous total de province ex. prov kongocentrarle/ville boma/ il affiche les sp ex:kinshasa/commune masina/  par ville, ou par commune ou territoire ville,commune, et nombre ecole(voir détail école avec leur adresse et coordone), nombre eleve, nombre enseignant,nbr administratif-->
										<!-- et aussi par liste-->
									<a href="">
											<span class="sub-item">Liste s-province</span>
										</a>
									</li>
									<li><!-- effectifs global de toute sp, il prend sa province ed., sa province ,ville,commune, et nombre ecole, nombre eleve, nombre enseignant,nbr administratif -->
										
										<a href="">
											<span class="sub-item">Effectifs global</span>
										</a>
									</li>
									
									<li>
										<a href="">

										<!-- voir rapport sp , saprovince ed., sa province ex kinshasa ,ville/territoire,secteur/commune, adresse, telepone, liste de ecole, nombre eleve sp vr detail, nombre enseignant sp vr detail,nbr administratif sp vr detail-->
										
											<span class="sub-item">Rechercher s-province </span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#sernie">
								<i class="fas fa-vector-square"></i>
								<p>Gestion écoles rdc</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="sernie">
								<ul class="nav nav-collapse">
									<li>
										<a href="">
											<span class="sub-item">Ajouter école</span>
										</a>
									</li>
									<li>
										<a href="">
											<!-- ajouter un menu toujours ecole public et toutes les écoles-->
											<!--menu panel qu'il affiche liste detaillé selon province, province ed., selon les sd : dans chaque rapport il y detail nbr eleve(detail),ens ,administr et il affiche pour la liste par province/territoire ou ville/secteur chefferie ou commune/ensuite il affiche le s-total province, s-total chaque ville, s-total secteur ou commune  nb: le s-total y compris eleve, ense et admin-->    
											<!--menu panel qu'il affiche liste detaillé selon province.ed, province ed., selon les sd : dans chaque rapport il y detail nbr eleve(detail),ens ,administr et il affiche pour la liste par province.ed/s_province  il affiche le s-total province ed., s-total s_province, et total global    nb: le s-total y compris eleve, ense et admin-->
											<span class="sub-item">Liste détail</span>
										</a>
									</li>
									<li>
										<a href="">
											<!-- effectif global selon province ex: kongo centrale/boma/commune ou cheferie/10 ecoles, 30 eleves, 40 enseignant, 50 admini  et sous-total chaque province et province educationnelle àla fin pour RDC TOTAL ecole, eleves, enseignant, administratif et aussi ecole public-->
											<span class="sub-item">Liste global</span>
										</a>

									</li>
									<li>
										<a href="">
											<span class="sub-item">Rechercher école</span>
											<!-- rechercher une école et affiché ses informations eleves,ens,admin et different rapports-->
										</a>
									</li>
									
									
								</ul>
							</div>
						</li>
						<!--<li class="nav-item">
							<a data-toggle="collapse" href="#conseil">
								<i class="fas fa-layer-group"></i>
								<p>Conseiller orientation</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="conseil">
								<ul class="nav nav-collapse">
									<li>
										<a href="sd_new_ecole_user.php">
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
						


					<?php } ?>

					<?php if($data_role['lib']=="ministre"){

?>
<li class="nav-item">
							<a data-toggle="collapse" href="#ecole">
								<i class="fas fa-layer-group"></i>
								<p>Gestion école</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="ecole">
								<ul class="nav nav-collapse">
									<li>
										<a href="sd_rech_ecole.php">
											<span class="sub-item">Rechercher école</span>
										</a>
									</li>
									<li>
										<a href="sd_menu_liste_ecole.php">
											<span class="sub-item">Listes écoles</span>
										</a>
									</li>
									<li>
										<a href="">
											<span class="sub-item">Effectifs écoles</span>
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
										<a href="overlay-sidebar.html">
											<span class="sub-item">Listes agents</span>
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
								<p>A propos Dev</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="forms">
								<ul class="nav nav-collapse">
									<li>
										<a href="forms/forms.html">
											<span class="sub-item">SYGIE</span>
										</a>
									</li>
									<li>
										<a href="forms/forms.html">
											<span class="sub-item">CDIR</span>
										</a>
									</li>
									<li>
										<a href="forms/forms.html">
											<span class="sub-item">Boite à suggestion</span>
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

						<li class="nav-item">
							<a data-toggle="collapse" href="#tables">
								<i class="fas fa-table"></i>
								<p>Rapports ministère </p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="tables">
								<ul class="nav nav-collapse">
									<li>
										<a href="tables/tables.html">
											<span class="sub-item">Basic Table</span>
										</a>
									</li>
									<li>
										<a href="tables/datatables.html">
											<span class="sub-item">Datatables</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#tables">
								<i class="fas fa-table"></i>
								<p>Rapports provinces Ed. </p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="tables">
								<ul class="nav nav-collapse">
									<li>
										<a href="tables/tables.html">
											<span class="sub-item">Basic Table</span>
										</a>
									</li>
									<li>
										<a href="tables/datatables.html">
											<span class="sub-item">Datatables</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#maps">
								<i class="fas fa-map-marker-alt"></i>
								<p>Maps</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="maps">
								<ul class="nav nav-collapse">
									<li>
										<a href="maps/jqvmap.html">
											<span class="sub-item">JQVMap</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a data-toggle="collapse" href="#charts">
								<i class="far fa-chart-bar"></i>
								<p>Statistique</p>
								<span class="caret"></span>
							</a>
							<div class="collapse" id="charts">
								<ul class="nav nav-collapse">
									<li>
										<!--<a href="charts/charts.html">-->
											<span class="sub-item">Chart Js</span>
										</a>
									</li>
									<li>
										<!--<a href="charts/sparkline.html">-->
											<span class="sub-item">Sparkline</span>
										</a>
									</li>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a href="widgets.html">
								<i class="fas fa-desktop"></i>
								<p>Notification</p>
								<span class="badge badge-success">4</span>
							</a>
						</li>
						<li class="mx-4 mt-2">
							<a href="deconnexion.php" class="btn btn-primary btn-block"><span class="btn-label mr-2"> <i class="fa fa-heart"></i> </span>Deconnexion</a> 
						</li>
					</ul>
                    </div>
			</div>
		</div>