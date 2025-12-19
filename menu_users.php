
<div class="user">
						<div class="avatar-sm float-left mr-2">
							<img src="profil/photo/<?php echo $profil_photo;?>" alt="..." class="avatar-img rounded-circle">
						</div>
						<div class="info">
							<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
								<span>
									<?php echo $nom_user;?>
									<span class="user-level">  </span>
									<span class="caret"></span>
								</span>
							</a>
							<div class="clearfix"></div>

							<div class="collapse in" id="collapseExample">
								<ul class="nav">
									<li>
										<a href="users_profil.php">
											<span class="link-collapse">Profil</span>
										</a>
									</li>
									<li>
										<a href="users_profil_edit.php">
											<span class="link-collapse">Editer Profil</span>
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
							<a href="users_session.php">
								<i class="fas fa-home"></i>
								<p>Accueil</p>
							</a>
						</li>
						
						
						<li class="nav-item">
							<a href="users_projet.php">
								<i class="flaticon-agenda-1"></i>
								<p>Projets</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="users_article.php">
								<i class="flaticon-interface-6"></i>
								<p>Articles</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="users_host.php">
								<i class="flaticon-technology-1"></i>
								<p>Hébérgement projet</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="users_transaction.php">
								<i class="flaticon-analytics"></i>
								<p>Transactions</p>
							</a>
						</li>
					<li class="nav-item">
							<a href="users_transaction.php">
								<i class="flaticon-chat-4"></i>
								<p>Messagerie</p>
							</a>
						</li>


							
					
							<li class="nav-item">
							<a href="users_follower.php">
								<i class="flaticon-user"></i>
								<p>Follower</p>
								<span class="badge badge-success"><?php echo $nombre_followers;?></span>
							</a>
						</li>
						<li class="nav-item">
							<a href="users_following.php">
								<i class="flaticon-add-user"></i>
								<p>Following</p>
								<span class="badge badge-success"><?php echo $nombre_following;?></span>
							</a>
						</li>
						
							
					</ul>
