<ul id="accordion-menu">
					

						<li>
						<a href="../administratif.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-home"></span><span class="mtext">Accueil</span>
						</a>
					</li>
					
					<li>
						<a href="profil.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-user1"></span><span class="mtext">Profil</span>
						</a>
					</li>

					<li>
						<a href="" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-edit2"></span><span class="mtext">Mes communiqués</span>
						</a>
					</li>
					<li>
						<a href="" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-apartment"></span><span class="mtext">Mes courriers</span>
						</a>
					</li>
					<li>
						<a href="" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-group"></span><span class="mtext">Mes présences</span>
						</a>
					</li>
					<li>
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-lock"></span><span class="mtext">Mon compte</span>
						</a>
						<ul class="submenu">
						
							<!--<li><a href="compte.php">Paramètres Compte</a></li>
							<li><a href="config.php">Agent</a></li>
						-->
							<li><a href="parametre_users.php">Paramètres Compte</a></li>
							
							<li><a href="">Conjoint(e)</a></li>
							<li><a href="">Dossiers scolaires</a></li>
							<li><a href="">Documents administratifs</a></li>
							
						</ul>
					</li>


					









					<?php 
$req_role=$con->query("SELECT * FROM role_agent WHERE id='$id_admin'");
$data_role=$req_role->fetch_assoc();
if(isset($data_role['lib'])){
	

?>
 <li>
						<div class="dropdown-divider"></div>
					</li>
 					<li>
						<div class="sidebar-small-cap">Gestions du site</div>
					</li>
<?php if ($data_role['lib']=="Caissier(e)") {
	 // code... 
  ?>
				<!--	<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-sheet"></span><span class="mtext">Cotisations</span>
						</a>
						<ul class="submenu">
							<li><a href="new_cotisation.php">Nouvelle</a></li>
							<li><a href="liste_cotisation.php">Liste</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-exchange"></span><span class="mtext">Catégorie membre</span>
						</a>
						<ul class="submenu">
							<li><a href="new_categorie.php">Nouvelle</a></li>
							<li><a href="liste_categorie.php">Liste</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-deal"></span><span class="mtext">Membres</span>
						</a>
						<ul class="submenu">
							<li><a href="new_membre.php">Nouvel</a></li>
							<li><a href="liste_membre.php">Liste</a></li>
							<li><a href="liste_attente.php">Validation</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-id-card2"></span><span class="mtext">Facturation</span>
						</a>
						<ul class="submenu">
							<li><a href="new_facturation.php">Nouvelle</a></li>
							<li><a href="liste_facturation.php">Liste</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-id-card2"></span><span class="mtext">Facture</span>
						</a>
						<ul class="submenu">
							<li><a href="new_facture.php">Nouvelle</a></li>
							<li><a href="liste_facture.php">Liste</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-sheet"></span><span class="mtext">Formation </span>
						</a>
						<ul class="submenu">
							<li><a href="new_formation.php">Nouvelle</a></li>
							<li><a href="liste_formation.php">Liste</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-diamond"></span><span class="mtext">Paiements</span>
						</a>
						<ul class="submenu">
							<li><a href="new_paiement.php">Nouvel</a></li>
							<li><a href="liste_paiemenet.php">Liste</a></li>
						</ul>
					</li>

					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-snowflake"></span><span class="mtext">Paramètres</span>
						</a>
						<ul class="submenu">
							<li><a href="organisation_update.php">Entreprise</a></li>
							<li><a href="page.php">Page d'accueil</a></li>
							<li><a href="taux.php">Taux</a></li>
							<li><a href="add_annee.php">Année de service</a></li>
							<li><a href="new_apropos.php">Statut juridique</a></li>
							<li><a href="new_apropos.php">Réseaux sociaux</a></li>
							<li><a href="new_cle.php">Clé easyPay</a></li>

							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-sheet"></span><span class="mtext">Année service</span>
								</a>
								<ul class="submenu child">
									<li><a href="config_annee.php">Mise à jour</a></li>
									<li><a href="liste_branche.php">Liste</a></li>
									<li><a href="liste_branche.php">Année actuelle</a></li>
								</ul>
							</li>

							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-sheet"></span><span class="mtext">Departement</span>
								</a>
								<ul class="submenu child">
									<li><a href="new_branche.php">Ajouter</a></li>
									<li><a href="liste_branche.php">Liste</a></li>
								</ul>
							</li>
							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-analytics-19"></span><span class="mtext">Services</span>
								</a>
								<ul class="submenu child">
									<li><a href="new_services.php">Ajouter</a></li>
									<li><a href="liste_services.php">Liste</a></li>
								</ul>
							</li>
							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-analytics-4"></span><span class="mtext">Produits & offres S.</span>
								</a>
								<ul class="submenu child">
								<li><a href="categorie_service.php">Catégorie</a></li>
							<li><a href="new_service.php">Nouvel</a></li>
							<li><a href="liste_service.php">Liste</a></li>
								</ul>
							</li>

							<li><a href="javascript:;">Level 1</a></li>
							<li><a href="javascript:;">Level 1</a></li>
							<li><a href="javascript:;">Level 1</a></li>
						</ul>
					</li>


					
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-user"></span><span class="mtext">Employés</span>
						</a>
						<ul class="submenu">

						<li><a href="emp_liste_fonc.php">Fonction</a></li>
						<li><a href="emp_liste_grade.php">Grade</a></li>
							<li><a href="emp_list_elt_doss.php">Element dossier</a></li>
							<li><a href="emp_list_grade.php">Grade</a></li>
							<li><a href="emp_list_fonct.php">Fonction</a></li>
							<li><a href="taux.php">Année de service</a></li>
							<li><a href="new_apropos.php">Statut juridique</a></li>
							<li><a href="new_apropos.php">Réseaux sociaux</a></li>
							<li><a href="new_cle.php">Clé easyPay</a></li>

							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-sheet"></span><span class="mtext">Configuration</span>
								</a>
								<ul class="submenu child">
									<li><a href="emp_liste_fonc.php">Fonction</a></li>
									<li><a href="liste_branche.php">Grade</a></li>
								</ul>
							</li>

							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-sheet"></span><span class="mtext">Agent</span>
								</a>
								<ul class="submenu child">
									<li><a href="emp_liste_agent.php">Mise à jour</a></li>
									<li><a href="role_membre.php">Attribution taches</a></li>
									
									<li><a href="">Rapports</a></li>
								</ul>
							</li>
							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-analytics-19"></span><span class="mtext">Présence</span>
								</a>
								<ul class="submenu child">
									<li><a href="emp_pres_list.php">Mise à jour</a></li>
									<li><a href="">Liste</a></li>
									<li><a href="">Rapport</a></li>
								</ul>
							</li>
							<li class="dropdown">
									<a href="javascript:;" class="dropdown-toggle">
										<span class="micon dw dw-calculator"></span><span class="mtext">Salaire</span>
									</a>
								<ul class="submenu">
						    		<li><a href="emp_sal_base.php">Salaire Base</a></li>
									<li><a href="emp_sal_listing.php">Listing</a></li>
						
									<li><a href="emp_sal_new_salaire.php">Payer</a></li>
									<li><a href="emp_sal_paie.php">Paiement</a></li
									<li><a href="pret_salaire.php">Pret</a></li>
									<li><a href="rapport_fiche_paie.php">Fiche de paie</a></li>
									<li><a href="rapport_salaire.php">Rapport</a></li>
								</ul
							</li>
							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-sheet"></span><span class="mtext">Congé</span>
								</a>
								<ul class="submenu child">
									<li><a href="">Mise à jour</a></li>
									<li><a href="">Liste</a></li>
									
									<li><a href="">Rapports</a></li>
								</ul>
							</li>-->
							<!--<li><a href="javascript:;">Level 1</a></li>
							<li><a href="javascript:;">Level 1</a></li>
							<li><a href="javascript:;">Level 1</a></li>
						</ul>
					</li>
					<li>
						<a href="organisation_update.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-snowflake"></span><span class="mtext">Paramètres</span>
						</a>
					</li>
					<li>
						<a href="page.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-edit-file"></span><span class="mtext">Page d'accueil</span>
						</a>
					</li>-->
					
					<!--<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-sheet"></span><span class="mtext">Département </span>
						</a>
						<ul class="submenu">
							<li><a href="new_branche.php">Nouveau</a></li>
							<li><a href="liste_branche.php">Liste</a></li>

						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-analytics-19"></span><span class="mtext">Services</span>
						</a>
						<ul class="submenu">
						    
							<li><a href="new_services.php">Nouvel</a></li>
							<li><a href="liste_services.php">Liste</a></li>
								</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-analytics-19"></span><span class="mtext">Produits & services</span>
						</a>
						<ul class="submenu">
						    <li><a href="categorie_service.php">Catégorie</a></li>
							<li><a href="new_service.php">Nouvel</a></li>
							<li><a href="liste_service.php">Liste</a></li>
								</ul>
					</li>

					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-analytics-19"></span><span class="mtext">Immobilier</span>
						</a>
						<ul class="submenu">
						    <li><a href="immo_valide.php">Valider offre</a></li>
						    	<li><a href="new_immo.php">Nouvel offre</a></li>
							<li><a href="liste_immo.php">Liste offre</a></li>
								</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-user"></span><span class="mtext">Abonnés</span>
						</a>
						<ul class="submenu">
						<li><a href="abon_list_nat.php">Nationalite</a></li>
						<li><a href="abon_list_cat.php">Categorie</a></li>
						<li><a href="abon_list.php">Mise à jour</a></li>
						<li><a href="">Abonnement</a></li>
							<li><a href="emp_list_elt_doss.php">Rapports</a></li>
							<li><a href="emp_list_grade.php">Grade</a></li>
							<li><a href="emp_list_fonct.php">Fonction</a></li>
							<li><a href="taux.php">Année de service</a></li>
							<li><a href="new_apropos.php">Statut juridique</a></li>
							<li><a href="new_apropos.php">Réseaux sociaux</a></li>
							<li><a href="new_cle.php">Clé easyPay</a></li>

							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-sheet"></span><span class="mtext">Configuration</span>
								</a>
								<ul class="submenu child">
									<li><a href="abon_list_nat.php">Nationalite</a></li>
									<li><a href="abon_list_cat.php">Categorie</a></li>
								</ul>
							</li>

							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-sheet"></span><span class="mtext">Abonnés</span>
								</a>
								<ul class="submenu child">
									<li><a href="abon_list.php">Mise à jour</a></li>
									<li><a href="">Liste</a></li>
				
									<li><a href="">Rapports</a></li>
								</ul>
							</li>
							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-analytics-19"></span><span class="mtext">Abonnement</span>
								</a>
								<ul class="submenu child">
									<li><a href="abon_list_type.php">Montant & type</a></li>
									<li><a href="abon_list_abonement.php">Reabonnement</a></li>
									<li><a href="">Rapports</a></li>
								</ul>
							</li>
							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-analytics-4"></span><span class="mtext">Salaire</span>
								</a>
								<ul class="submenu child">
								<li><a href="">Base</a></li>
							<li><a href="">Pret</a></li>
							<li><a href="">Listing</a></li>
								</ul>
							</li>

							
						</ul>
					</li>-->
					
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-folder-40"></span><span class="mtext">Caisse & Comptabilite</span>
						</a>
						<ul class="submenu">
							<!--
						<li><a href="caisse_motif.php">Motifs</a></li>
-->
							<li><a href="caisse_entre_list.php">Entrée</a></li>
							<li><a href="caisse_sortie_list.php">Sortie</a></li>
							<!--<li><a href="caisse_liste_op.php">Liste des opérations</a></li>
							<li><a href="motif_sortie.php">Motif sortie</a></li>
							<li><a href="motif_entre.php">Motif entré</a></li>-->
							<li><a href="caisse_rapport.php">Rapport caisse</a></li>
							<!--<li><a href="caisse_rapport_compt.php">Comptabilité</a></li>-->
						</ul>
					</li>

<!--
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-folder-40"></span><span class="mtext">Gestion des réservations</span>
						</a>
						<ul class="submenu">
							<li><a href="reservation_add.php">Ajouter une réservation</a></li>
							<li><a href="reservation_espace.php">Ajouter un espace de réservation</a></li>
							<li><a href="reservation_activite.php">Ajouter une activité</a></li>
							
						</ul>
					</li>-->
					
				<!--<li>
						<a href="taux.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-analytics-4"></span><span class="mtext">Taux</span>
						</a>
					</li>	
					
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-user"></span><span class="mtext">Utilisateurs</span>
						</a>
						<ul class="submenu">
							<li><a href="new_users.php">Nouvel</a></li>
							<li><a href="liste_users.php">Liste</a></li>
							<li><a href="role_membre.php">Attribution une fonction</a></li>
						</ul>
					</li>
					
					<li>
						<a href="image.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-photo-camera"></span><span class="mtext">Galerie photo</span>
						</a>
					</li>
					<li>
						<a href="video.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-video-player"></span><span class="mtext">Vidéos</span>
						</a>
					</li>
	               
					<li>
						<a href="new_cle.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-key1"></span><span class="mtext">Clé easyPay</span>
						</a>
					</li>

					<li>
						<a href="chiffre.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-flow"></span><span class="mtext">Chiffre d'affaire</span>
						</a>
					</li>
					 <li>
						<a href="reseaux_sociaux.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-flow"></span><span class="mtext">Réseaux sociaux</span>
						</a>
					</li>
                   <li>
						<a href="new_apropos.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-sheet"></span><span class="mtext">A propos</span>
						</a>
					</li>-->
					

							<?php } ?>

							<?php if ($data_role['lib']=="Promoteur") {
	 // code... 
  ?>

					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-folder-40"></span><span class="mtext">Caisse & Comptabilite</span>
						</a>
						<ul class="submenu">
						<li><a href="caisse_motif.php">Motifs</a></li>
							
							<li><a href="caisse_entre.php">Entrée</a></li>
							<li><a href="caisse_sortie.php">Sortie</a></li>
							<!--<li><a href="caisse_liste_op.php">Liste des opérations</a></li>
							<li><a href="motif_sortie.php">Motif sortie</a></li>
							<li><a href="motif_entre.php">Motif entré</a></li>-->
							<li><a href="caisse_rapport.php">Rapport caisse</a></li>
							<!--<li><a href="caisse_rapport_compt.php">Comptabilité</a></li>-->
						</ul>
					</li>
<?php } ?>


<?php if ($data_role['lib']=="administrateur(ce)") {
	 // code... 
  ?>

<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-folder-40"></span><span class="mtext">Caisse & Comptabilite</span>
						</a>
						<ul class="submenu">
						<li><a href="caisse_motif.php">Motifs</a></li>
							
							<li><a href="caisse_entre.php">Entrée</a></li>
							<li><a href="caisse_sortie.php">Sortie</a></li>
							<!--<li><a href="caisse_liste_op.php">Liste des opérations</a></li>
							<li><a href="motif_sortie.php">Motif sortie</a></li>
							<li><a href="motif_entre.php">Motif entré</a></li>-->
							<li><a href="caisse_rapport.php">Rapport caisse</a></li>
							<!--<li><a href="caisse_rapport_compt.php">Comptabilité</a></li>-->
						</ul>
					</li>
					
					<?php } ?>

<?php if ($data_role['lib']=="tresorier") {
	 // code... 
  ?>

<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-id-card2"></span><span class="mtext">Facturation</span>
						</a>
						<ul class="submenu">
							<!--<li><a href="new_facturation.php">Nouvelle</a></li>-->
							<li><a href="liste_facturation.php">Liste</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-id-card2"></span><span class="mtext">Facture</span>
						</a>
						<ul class="submenu">
							<li><a href="new_facture.php">Nouvelle</a></li>
							<li><a href="liste_facture.php">Liste</a></li>
						</ul>
					</li>
<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-diamond"></span><span class="mtext">Paiements</span>
						</a>
						<ul class="submenu">
							<li><a href="new_paiement.php">Nouvel</a></li>
							<li><a href="liste_paiemenet.php">Liste</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-folder-40"></span><span class="mtext">Caisse</span>
						</a>
						<ul class="submenu">
							<li><a href="caisse_entre.php">Entré</a></li>
							<li><a href="caisse_sortie.php">Sortie</a></li>
							<li><a href="liste_caisse.php">Liste des opérations</a></li>
							<li><a href="motif_sortie.php">Motif sortie</a></li>
							<li><a href="motif_entre.php">Motif entré</a></li>
							<li><a href="caisse_rapport.php">Rapport caisse</a></li>
						</ul>
					</li>

					<?php } ?>



					<?php if ($data_role['lib']=="tresorier_adjoint") {
	 // code... 
  ?>

<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-id-card2"></span><span class="mtext">Facturation</span>
						</a>
						<ul class="submenu">
							<!--<li><a href="new_facturation.php">Nouvelle</a></li>-->
							<li><a href="liste_facturation.php">Liste</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-id-card2"></span><span class="mtext">Facture</span>
						</a>
						<ul class="submenu">
							<li><a href="new_facture.php">Nouvelle</a></li>
							<li><a href="liste_facture.php">Liste</a></li>
						</ul>
					</li>
<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-diamond"></span><span class="mtext">Paiements</span>
						</a>
						<ul class="submenu">
							<li><a href="new_paiement.php">Nouvel</a></li>
							<li><a href="liste_paiemenet.php">Liste</a></li>
						</ul>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-folder-40"></span><span class="mtext">Caisse</span>
						</a>
						<ul class="submenu">
							<li><a href="caisse_entre.php">Entré</a></li>
							<li><a href="caisse_sortie.php">Sortie</a></li>
							<li><a href="liste_caisse.php">Liste des opérations</a></li>
							<!--<li><a href="motif_sortie.php">Motif sortie</a></li>
							<li><a href="motif_entre.php">Motif entré</a></li>-->
							<li><a href="caisse_rapport.php">Rapport caisse</a></li>
						</ul>
					</li>

					<?php } ?>

					
					<?php if ($data_role['lib']=="secretaire") {
	 // code... 
  ?>

<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-deal"></span><span class="mtext">Membres</span>
						</a>
						<ul class="submenu">
							<li><a href="new_membre.php">Nouvel</a></li>
							<li><a href="liste_membre.php">Liste</a></li>
							<!--<li><a href="liste_attente.php">Validation</a></li>-->
						</ul>
					</li>
					<?php } ?>

					<?php if ($data_role['lib']=="communication") {
	 // code... 
  ?>

					<li>
						<a href="image.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-photo-camera"></span><span class="mtext">Galerie photo</span>
						</a>
					</li>
					<li>
						<a href="video.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-video-player"></span><span class="mtext">Vidéos</span>
						</a>
					</li>
					<?php } ?>

					<?php if ($data_role['lib']=="charge_formation") {
	 // code... 
  ?>

					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-sheet"></span><span class="mtext">Formation </span>
						</a>
						<ul class="submenu">
							<li><a href="new_formation.php">Nouvelle</a></li>
							<li><a href="liste_formation.php">Liste</a></li>
						</ul>
					</li>
					<?php } ?>


					<?php } ?>
					<!--<li>
						<a href="parametre_users.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-snowflake"></span><span class="mtext">Mon compte</span>
						</a>
					</li>-->
						<li>
						<a href="../administratif.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-logout-2"></span><span class="mtext">Retour</span>
						</a>
					</li>

				</ul>