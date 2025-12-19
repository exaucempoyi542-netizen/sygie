	<div class="page-inner mt--5">
					<br><br>

<div class="page-header">
						<h4 class="page-title">Connexion</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="index.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Connexion</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
				
					<form method="POST" action="">
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
											<div class="form-group">
												<label for="email2">E-mail</label>
												<input type="text" class="form-control" id="nom" placeholder="user@eod.com" name="email" required>
												
											</div>
											<div class="form-group">
												<label for="password">Mot de passe</label>
												<input name="pswrd" type="text" class="form-control" id="prenom" placeholder="******" required>
											</div>
												
											
										<a href="auth_forget.php" style="text-decoration: none;"><p style="margin-left: 50%; margin-top: 20px;">Mot de passe oublié?</p></a>
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<button style="margin-right: 25px;"  name="btn_login" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Connexion</button>
									<button class="btn btn-danger" onclick="javascript:window.location.href='index.php'">Annuler</button>
								</div>
							</div>
						</div>
					</div>
</form>











					

				</div>