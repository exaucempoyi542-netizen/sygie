<li class="nav-item dropdown hidden-caret">
							<a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="fa fa-envelope"></i>
							</a>
							<ul class="dropdown-menu messages-notif-box animated fadeIn" aria-labelledby="messageDropdown">
								<li>
									<div class="dropdown-title d-flex justify-content-between align-items-center">
										Messages 									
										<a href="#" class="small">Mark all as read</a>
									</div>
								</li>
								<li>
									<div class="message-notif-scroll scrollbar-outer">
										<div class="notif-center">
											<a href="#">
												<div class="notif-img"> 
													<img src="../assets/img/jm_denis.jpg" alt="Img Profile">
												</div>
												<div class="notif-content">
													<span class="subject">Jimmy Denis</span>
													<span class="block">
														How are you ?
													</span>
													<span class="time">5 minutes ago</span> 
												</div>
											</a>
											<a href="#">
												<div class="notif-img"> 
													<img src="../assets/img/chadengle.jpg" alt="Img Profile">
												</div>
												<div class="notif-content">
													<span class="subject">Chad</span>
													<span class="block">
														Ok, Thanks !
													</span>
													<span class="time">12 minutes ago</span> 
												</div>
											</a>
											<a href="#">
												<div class="notif-img"> 
													<img src="../assets/img/mlane.jpg" alt="Img Profile">
												</div>
												<div class="notif-content">
													<span class="subject">Jhon Doe</span>
													<span class="block">
														Ready for the meeting today...
													</span>
													<span class="time">12 minutes ago</span> 
												</div>
											</a>
											<a href="#">
												<div class="notif-img"> 
													<img src="../assets/img/talha.jpg" alt="Img Profile">
												</div>
												<div class="notif-content">
													<span class="subject">Talha</span>
													<span class="block">
														Hi, Apa Kabar ?
													</span>
													<span class="time">17 minutes ago</span> 
												</div>
											</a>
										</div>
									</div>
								</li>
								<li>
									<a class="see-all" href="javascript:void(0);">See all messages<i class="fa fa-angle-right"></i> </a>
								</li>
							</ul>
						</li>
						
						<li class="nav-item dropdown hidden-caret">
							<a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="fa fa-bell"></i>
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
								<span class="notification"><?php echo $totacomm;?></span>
							</a>
							<ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
								<li>
									<div class="dropdown-title">Tu as  <?php echo $totacomm;?> notifications</div>
								</li>
								<li>
									<div class="notif-center">
									<?php $req_comm=$con->query("SELECT * FROM communication WHERE destination='agent_tous' AND lecture='non lu' AND id_ets='$libelle_sd' AND statut='valide' ORDER BY id DESC LIMIT 2");
                           while ($data_comm=$req_comm->fetch_assoc()) {
                            $users=$data_comm['users']??"";


                            
                           
?>
										<!--<a href="#">
											<div class="notif-icon notif-primary"> <i class="fa fa-user-plus"></i> </div>
											<div class="notif-content">
												<span class="block">
													New user registered
												</span>
												<span class="time">5 minutes ago</span> 
											</div>
										</a>

										<a href="#">
											<div class="notif-icon notif-success"> <i class="fa fa-comment"></i> </div>
											<div class="notif-content">
												<span class="block">
													Rahmad commented on Admin
												</span>
												<span class="time">12 minutes ago</span> 
											</div>
										</a>-->

										<a href="sd_smenu_rac_det.php?id=<?php echo $data_comm['id'];?> ">
											<div class="notif-img"> 
											<?php $req_photo=$con->query("SELECT * FROM photo_agent WHERE id='$users'");
                                                    $data_photo=$req_photo->fetch_assoc();
                                                    ?>
												<img src="photo_agent/<?php echo $data_photo['fichier']??"";?>" alt="Img Profile">
											</div>
											<div class="notif-content">
												<span class="block">
												<span><?php  echo $data_comm['categorie']??"";?></span> </b><span>n° 0<?php  echo $data_comm['id']??"";?></span>
												</span>

												<?php $req_enf=$con->query("SELECT * FROM agent WHERE id='$users'");
                                $data_enf=$req_enf->fetch_assoc();
                                $nom=$data_enf['nom']??"";
                                $post=$data_enf['post_nom']??"";
                                $prenom=$data_enf['prenom']??"";
                                ?>
												<span class="time">Par: <?php echo $nom." ".$post." ".$prenom;?></span> 
											</div>
										</a> <?php 

										}?>

							<?php 
                
                $req_affect=$con->query("SELECT * FROM affect_agent WHERE id='$id_agent' ");
                        $data_affect=$req_affect->fetch_assoc();
                                $lib=$data_affect['lib']??"";
                        ?>

										<!--<a href="#">
											<div class="notif-icon notif-danger"> <i class="fa fa-heart"></i> </div>
											<div class="notif-content">
												<span class="block">
													Farrah liked Admin
												</span>
												<span class="time">17 minutes ago</span> 
											</div>
										</a>-->
										<?php $req_com=$con->query("SELECT * FROM communication WHERE destination='$lib' AND lecture='non lu' AND id_ets='$libelle_sd' AND statut='valide' ORDER BY id DESC LIMIT 6");
       while ($data_comm=$req_com->fetch_assoc()) {
        $users=$data_comm['users']??"";


        
       
							?>
										<a href="sd_smenu_rac_det_serv.php?id=<?php echo $data_comm['id'];?> ">
											<div class="notif-img"> 
											<?php $req_photo=$con->query("SELECT * FROM photo_agent WHERE id='$users'");
                                                    $data_photo=$req_photo->fetch_assoc();
                                                    ?>
												<img src="photo_agent/<?php echo $data_photo['fichier']??"";?>" alt="Img Profile">
											</div>
											<div class="notif-content">
												<span class="block">
												<span><?php  echo $data_comm['categorie']??"";?></span> </b><span><?php echo $lib;?></span>
												</span>

												<?php $req_enf=$con->query("SELECT * FROM agent WHERE id='$users'");
                                $data_enf=$req_enf->fetch_assoc();
                                $nom=$data_enf['nom']??"";
                                $post=$data_enf['post_nom']??"";
                                $prenom=$data_enf['prenom']??"";
                                ?>
												<span class="time">Par: <?php echo $nom." ".$post." ".$prenom;?></span> 
											</div>
										</a> <?php 

										}?>

									</div>
								</li>
								<li>
									<a class="see-all" href="sd_smenu_comm.php">Voir tous les notifications<i class="fa fa-angle-right"></i> </a>
								</li>
							</ul>
						</li>
						<li class="nav-item dropdown hidden-caret">
							<a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false">
								<i class="fas fa-layer-group"></i>
							</a>
							<div class="dropdown-menu quick-actions quick-actions-info animated fadeIn">
								<div class="quick-actions-header">
									<span class="title mb-1">Action rapide</span>
									<span class="subtitle op-8">Raccourcis</span>
								</div>
								<div class="quick-actions-scroll scrollbar-outer">
									<div class="quick-actions-items">
										<div class="row m-0">
											<a class="col-6 col-md-4 p-0" href="#">
												<div class="quick-actions-item">
													<i class="flaticon-file-1"></i>
													<span class="text">Rapports</span>
												</div>
											</a>
											<a class="col-6 col-md-4 p-0" href="#">
												<div class="quick-actions-item">
													<i class="flaticon-database"></i>
													<span class="text">Create New Database</span>
												</div>
											</a>
											<a class="col-6 col-md-4 p-0" href="sd_menu_comm.php">
												<div class="quick-actions-item">
													<i class="flaticon-pen"></i>
													<span class="text">Ecrire un message</span>
												</div>
											</a>
											<a class="col-6 col-md-4 p-0" href="#">
												<div class="quick-actions-item">
													<i class="flaticon-interface-1"></i>
													<span class="text">Mes courriers</span>
												</div>
											</a>
											<a class="col-6 col-md-4 p-0" href="#">
												<div class="quick-actions-item">
													<i class="flaticon-list"></i>
													<span class="text">Completed Tasks</span>
												</div>
											</a>
											<a class="col-6 col-md-4 p-0" href="#">
												<div class="quick-actions-item">
													<i class="flaticon-file"></i>
													<span class="text">Envoi courrier</span>
												</div>
											</a>
										</div>
									</div>
								</div>
							</div>
						</li>
						<li class="nav-item dropdown hidden-caret">
							<a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
								<div class="avatar-sm">
									<img src="photo_agent/<?php echo $pic;?>" alt="..." class="avatar-img rounded-circle">
								</div>
							</a>
							<ul class="dropdown-menu dropdown-user animated fadeIn">
								<div class="dropdown-user-scroll scrollbar-outer">
									<li>
										<div class="user-box">
											<div class="avatar-lg"><img src="photo_agent/<?php echo $pic;?>" alt="image profile" class="avatar-img rounded"></div>
											<div class="u-text">
												<h4><?php echo $nom_agent;?></h4>
												<p class="text-muted"><?php echo $contact_email;?></p>
												<a href="profil_agent.php" class="btn btn-xs btn-secondary btn-sm">Voir profil</a>
											</div>
										</div>
									</li>
									<li>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item" href="agent_profil.php">Mon Profil</a>
										<a class="dropdown-item" href="sd_agent_info_famille.php">Ma famille</a>
										<a class="dropdown-item" href="sd_agent_info_dossier.php">Mon dossier</a>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item" href="agent_archivage_document.php">Archivage en ligne</a>
										<div class="dropdown-divider"></div>
										<a class="dropdown-item" href="deconnexion.php">Deconnexion</a>
									</li>
								</div>
							</ul>
						</li>