<?php

	/* require("base.php");
			$req=$con->query("SELECT * FROM organisation");
			$data=$req->fetch_assoc();
			$nom=$data['nom']??"";
			$description=$data['description']??"";
			$logo=$data['logo']??"";
			$adr=$data['adr']??"";
			$tel=$data['tel']??"";
			*/
		
?>

						<div class="pd-20 card-box height-100-p">
							<center><h4 class="mb-15 text-blue h4">Nos réseaux sociaux</h4></center>
							<div class="btn-list">
								<a href=""><button type="button" class="btn" data-bgcolor="#3b5998" data-color="#ffffff"><i class="fa fa-facebook"></i> facebook</button></a>
								<a href=""><button type="button" class="btn" data-bgcolor="#bd081c" data-color="#ffffff"><i class="fa fa-pinterest-p"></i> YouTube</button></a>
								<a href=""><button type="button" class="btn" data-bgcolor="#3d464d" data-color="#ffffff"><i class="fa fa-dropbox"></i> TikTok</button></a>
								<a href=""><button type="button" class="btn" data-bgcolor="#f46f30" data-color="#ffffff"><i class="fa fa-instagram"></i> instagram</button></a>
								<a href=""><button type="button" class="btn" data-bgcolor="#1da1f2" data-color="#ffffff"><i class="fa fa-twitter"></i> twitter</button></a>
								<a href=""><button type="button" class="btn" data-bgcolor="#00aff0" data-color="#ffffff"><i class="fa fa-skype"></i> skype</button></a>
								<button type="button" class="btn" data-bgcolor="#00b489" data-color="#ffffff"><i class="fa fa-vine"></i> Télegram</button>
								

								</div>
							
						</div> <br>



						<div class="pd-20 card-box height-100-p">
								<center><h4 class="mb-15 text-blue h4">Adresse</h4></center>
							

								<div class="cpy-right text-center pb-sm-0 pb-5"> 
									<p><b>Sise:</b> <?php echo $ecole_adresse; ?> <br/><b> Contact:</b><?php echo $ecole_tel; ?>
                    
               						 </p>
               
            					</div>
						</div><br><br>
							
						





			<div class="cpy-right text-center pb-sm-0 pb-5">
		
                <p>Copyright &copy; <?php echo date("Y");?> <?php echo $nom_ecole; ?> All rights reserved | Réalisé par:
                    <a href="https://www.ffkofficiel.org">CDIR Info</a>  <a rel="nofollow noopener" href="https://wa.me/243828632699" target="_blank">+243828632699</a>
                </p><br/><br/>
            </div>



