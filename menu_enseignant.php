
<div class="user">
						<div class="avatar-sm float-left mr-2">
							<img src="photo_enseignant/<?php echo $enseignant_logo;?>" alt="..." class="avatar-img rounded-circle">
						</div>
						<div class="info">
							<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
								<span>
									<?php echo $nom_enseignant;?>
									<span class="user-level">Enseignant</span>
									<span class="caret"></span>
								</span>
							</a>
							<div class="clearfix"></div>

							<div class="collapse in" id="collapseExample">
								<ul class="nav">
									<li>
										<a href="enseignant_profil.php">
											<span class="link-collapse">Profil</span>
										</a>
									</li>
									<li>
										<a href="enseignant_edit_profil.php">
											<span class="link-collapse">Editer Profil</span>
										</a>
									</li>
									<li>
										<a href="enseignant_parametre.php">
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
							<a href="enseignant.php">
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
							<a href="enseignant_prestation.php">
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
							<a href="enseignant_archivage_document.php">
								<i class="icon-folder-alt"></i>
								<p>Mes archivages</p>
							</a>
						</li>
						<?php
							if ($aff_cycle=="PRIMAIRE" OR $aff_cycle=="MATERNELLE") {?>
						
							<li class="nav-item">  
						
							<a href="enseignant_registre.php">
								<i class="flaticon-interface-6"></i>
								
						
								<p>Registre d'appel</p>
								
							</a>
							
							
							
							
						</li>
						<?php }
								
								?>
						
						
						
						
						
					
						<li class="nav-item">
							<a href="enseignant_cours_affectes.php">
								<i class="flaticon-agenda-1"></i>
								<p>Fiche de cotation</p>
								<span class="badge badge-success"><?php echo $nombre_cours;?></span>
							</a>
						</li>
						<li class="nav-item">
							<a href="">
								<i class="flaticon-interface-6"></i>
								<p>Journal de classe</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="">
								<i class="flaticon-interface-6"></i>
								<p>Cahier de préparation</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="">
								<i class="flaticon-interface-6"></i>
								<p>Cahier de questionnaire</p>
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
						</li>


						

					<?php	}	?>
							
						<li class="mx-4 mt-2">
							<a href="deconnexion.php" class="btn btn-primary btn-block"><span class="btn-label mr-2"> <i class="fa fa-heart"></i> </span>Deconnexion</a> 
						</li>
							
						
							
					</ul>
