
<div class="user">
						<div class="avatar-sm float-left mr-2">
							<img src="photo_eleve/<?php echo $eleve_logo;?>" alt="..." class="avatar-img rounded-circle">
						</div>
						<div class="info">
							<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
								<span>
									<?php echo $nom_eleve;?>
									<span class="user-level"><?php echo utf8_decode($classe_eleve." ".$cycle_eleve);?>  </span>
									<span class="caret"></span>
								</span>
							</a>
							<div class="clearfix"></div>

							<div class="collapse in" id="collapseExample">
								<ul class="nav">
									<li>
										<a href="eleve_profil.php">
											<span class="link-collapse">Profil</span>
										</a>
									</li>
									<li>
										<a href="eleve_profil_edit.php">
											<span class="link-collapse">Editer Profil</span>
										</a>
									</li>
									<li>
										<a href="eleve_profil_edit.php">
											<span class="link-collapse">Paramètres compte</span>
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
							<a href="eleve.php">
								<i class="fas fa-home"></i>
								<p>Accueil</p>
							</a>
						</li>


						<?php if ($statut=="off") {
								echo '<li class="nav-item">
								<a href="eleve_profil_edit.php">
									completer les informations
									<p>Menu Non disponible </p><br>
									<p>Contacter l ecole </p>
								</a>
							</li>';
								
						 		
							}else{
								if ($cycle_eleve=="HUMANITE") {
									# code...
								
								?>
								
						<li class="nav-item">
							<a href="eleve_exetat_E02.php">
								<i class="flaticon-clock-1"></i>
								<p>EXETAT</p>
							</a>
						</li>
<?php }else {
	# code...
} ?>
						
						<li class="nav-item">
							<a href="eleve_presence.php">
								<i class="flaticon-clock-1"></i>
								<p>Mes présences</p>
							</a>
						</li>

						<!--<li class="nav-item">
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
						-->
						<!--<li class="nav-item">
							<a href="rapport/eleve_prebulletin.php?eleve=<?php echo $id_eleve;?>">
								<i class="flaticon-agenda-1"></i>
								<p>Pré-bulletin</p>
								
							</a>
						</li>-->
						<li class="nav-item">
							<a href="eleve_smenu_paiement.php">
								<i class="icon-folder-alt"></i>
								<p>Mes paiements</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="eleve_smenu_resultat.php">
								<i class="icon-folder-alt"></i>
								<p>Résultats</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="">
								<i class="flaticon-chat-7"></i>
								<p>Messages & comm</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="eleve_note.php">
								<i class="flaticon-web"></i>
								<p>Note de cours</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="eleve_devoir.php">
								<i class="flaticon-presentation"></i>
								<p>TP & Devoirs</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="eleve_interro.php">
								<i class="flaticon-presentation"></i>
								<p>Interrogations</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="eleve_examen.php">
								<i class="flaticon-presentation"></i>
								<p>Examens</p>
							</a>
						</li>
						
						
					<li class="nav-item">
							<a href="#">
								<i class="flaticon-chat-4"></i>
								<p>Messagerie</p>
							</a>
						</li>
						<?php 

						}?>
						<li class="mx-4 mt-2">
							<a href="deconnexion.php" class="btn btn-primary btn-block"><span class="btn-label mr-2"> <i class="fa fa-heart"></i> </span>Deconnexion</a> 
						</li>


							
					
							
						
							
					</ul>
