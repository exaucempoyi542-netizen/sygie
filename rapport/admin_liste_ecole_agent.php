<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	?>


<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      Rapport des écoles 
    </title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/css/invoice.css" />
    <?php 
require("../base.php");

require("../variable.php");

?>
  </head>
  <body>
    <section class="wrapper-invoice">
      <!-- switch mode rtl by adding class rtl on invoice class -->
      <div class="invoice">
        <div class="invoice-information">
          <p><b>Invoice #</b>: 12345</p>
          <p><b>Date  </b>: <?php $dat=date("d-m-Y");
          echo $dat;?></p>
         <!-- <p><b>Date</b> : </p>-->
        </div>
        <!-- logo brand invoice -->
        <div class="invoice-logo-brand">
          <?php $agent=addslashes($_POST['agent']);

          ?>
          <!-- <h2>Tampsh.</h2> -->
          <img src="../assets/img/logo.png" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">
        </div>
        <!-- invoice head -->
        <div class="invoice-head">
          <div class="head client-info">
          <p>Fondation Faustin KIKAPA</p>
            <p>CDIR Info</p>
            <p>Système de Gestion des Institutions Educationnelle</p>
           <!-- <p>Bondowoso, Jawa timur</p>-->
            <p></p>
          </div>
          <div class="head client-data">
            
            <p><?php 
            $req_agent=$con->query("SELECT * FROM agent WHERE id='$agent'");
            $data_agent=$req_agent->fetch_assoc();

            $nom_agent=$data_agent['nom']??"";
            $post_agent=$data_agent['post_nom']??"";
            $prenom_agent=$data_agent['prenom']??"";
            $grade_agent= $data_agent['grade']??"";
            $fonction_agent=$data_agent['fonction']??"";
            
            echo $nom_agent." ".$post_agent." ".$prenom_agent;?></p>
            <p>Branche : CDIR</p>
            <p>Categorie: <?php echo $grade_agent;?></p>
            <p>Fonction : <?php echo $fonction_agent;?></p>
            
          </div>
        </div>
        <!-- invoice body-->
        <div class="invoice-body">
       <center> <p><b>Liste des toutes les écoles créer par : <?php echo $nom_agent?></b> </p></center><br>
       <span>Ecoles:</span><b><span style="color: green;"> 
       <?php $req_all_users=$con->query("SELECT * FROM ecole  WHERE users='$agent' ORDER BY lib ASC");
                                             $nbr=0;
                                             while ($data_all_users=$req_all_users->fetch_assoc()) {
												$req_ecole=$data_all_users['id']??"";
                                                         $nbr++;
                                                        
 
                                                         }
                                                         echo $nbr;

                                                         ?></span> </b>

														 <span>Elèves:</span><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE ecole='$req_ecole' ");
                                             $nbr_elev=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b>

														<span>Enseignants:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM enseignant  WHERE ecole='$req_ecole' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b>
														 <span>Administratif:</span> <b><span style="color: green;">  
                                                
                                                <?php $req_all_admin=$con->query("SELECT * FROM administratif  WHERE ecole='$req_ecole'  ");
                                             $nbr_adm=0;
                                             while ($data_all_users=$req_all_admin->fetch_assoc()) {
                                                         $nbr_adm++;
                                                        
 
                                                         }
                                                         echo $nbr_adm;

                                                         ?> </span></b>
														
          <table class="table">
            <thead>
              <tr>

            
                                                <th >N°</th>
												<th >ID école</th>
                                                <th >Nom</th>
												<th >Sous-division</th>
												<th >Regime</th>
                                                <th >Eleve</th>
												<th >Enseignant</th>
												<th >Administratif</th>
              </tr>
            </thead>


            <tbody>
            <?php  
											$req_all_users=$con->query("SELECT * FROM ecole  WHERE users='$agent'  ORDER BY lib ASC");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
                                               
											?>
											<tr>
												<td><?php echo $num;?></td>
                                                <td><?php echo $data_all_users['id'];?> </td>
												<td><?php echo $data_all_users['lib'];?> </td>
                                                <td><?php echo $data_all_users['sous_prov'];?> </td>
                                                <td><?php echo $data_all_users['regime'];?> </td>
                                                
												<td><?php $id=$data_all_users['id'];
												$req=$con->query("SELECT * FROM eleve WHERE ecole ='$id'");
												$n=0;
									while($reqtotal=$req->fetch_assoc()){

										$n++;
									}
									echo $n;
                                   
								?>
                                 

											 </td>
                                             <td><b></B><?php $id=$data_all_users['id'];
												$req=$con->query("SELECT * FROM enseignant WHERE ecole='$id'");
												$n_ens=0;
									while($reqtotal=$req->fetch_assoc()){

										$n_ens++;
									}
									echo $n_ens;
								?></b>

									

											 </td>
                                             <td><?php $id=$data_all_users['id'];
												$req=$con->query("SELECT * FROM administratif WHERE ecole   ='$id'");
												$n_admin=0;
									while($reqtotal=$req->fetch_assoc()){

										$n_admin++;
									}
									echo $n_admin;
								?>   

											 </td>
												<!--<td>
													
														<a href="admin_delete.php?id=<?php echo $data_all_users['id'];?>&table=sous_prov&return=admin_conf_sous_prov_liste"><i class="fas fa-trash"></i></a>

														
													
												 </td>
												 <td>
													
														<a href="admin_change_state.php?statut=on&users=<?php echo $data_all_users['id'];?>"><i class="fas fa-edit"></i></a>

														
													
												 </td>-->
											</tr>
											<?php $num++; }  ?>
            </tbody>
          </table>

          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                    <td>Total écoles: </td>
                    <td></span><b><span style="color: green;"> 
       <?php $req_all_users=$con->query("SELECT * FROM ecole  WHERE users='$agent' ORDER BY lib ASC");
                                             $nbr=0;
                                             while ($data_all_users=$req_all_users->fetch_assoc()) {
												$req_ecole=$data_all_users['id'];
                                                         $nbr++;
                                                        
 
                                                         }
                                                         echo $nbr;

                                                         ?></span> </b></td>
                  </tr>
                  <tr>
                    <td>Total éléves:</td>
                    <td><b><span style="color: green;"> 
                                                
                                                <?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE ecole='$req_ecole' ");
                                             $nbr_elev=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev++;
                                                        
 
                                                         }
                                                         echo $nbr_elev;

                                                         ?> </span></b></td>
                  </tr>
                  <tr>
                    <td>Total Enseignants:</td>
                    <td><b><span style="color: green;">  
                                                
                                                <?php $req_all_ens=$con->query("SELECT * FROM enseignant  WHERE ecole='$req_ecole' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                         echo $nbr_ens;

                                                         ?> </span></b></td>
                  </tr>
                  <tr>
                    <td>Total Administratif:</td>
                    <td><b><span style="color: green;">  
                                                
                                                <?php $req_all_admin=$con->query("SELECT * FROM administratif  WHERE ecole='$req_ecole'  ");
                                             $nbr_adm=0;
                                             while ($data_all_users=$req_all_admin->fetch_assoc()) {
                                                         $nbr_adm++;
                                                        
 
                                                         }
                                                         echo $nbr_adm;

                                                         ?> </span></b></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <!-- invoice total  -->
          <div class="invoice-total-amount">
            <p></p>
          </div>
        </div>
        <!-- invoice footer -->
        <div class="invoice-footer">
          <p>Aux mêmes pas que le numérique</p>
        </div>
      </div>
    </section>
    <div class="copyright">
      <p>Created by ❤ CDIR Info ir Fk</p>
    </div>
  </body>
</html>
