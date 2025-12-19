
<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  $id_aff=addslashes($_SESSION['username']);
  require("../base.php");
require("../variable_ecole.php");

$annee=addslashes($_POST['annee']); 
$cycle=addslashes($_POST['cycle']);
  ?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      Sygie
    </title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/css/invoice.css" />
  </head>
  <body>
    <section class="wrapper-invoice">
      <!-- switch mode rtl by adding class rtl on invoice class -->
       
      <div class="invoice">
     
          <div class="invoice-information">
          <!--<p><b> #</b> : <?php echo date("hi");?> </p>
          <p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>
          <p><b>Cycle </b> <?php echo $id_cycle;?></p>-->
          <img src="../logo_ecole/<?php echo $ecole_logo;?>" style="height: 80px; width: 80px; border-radius: 80px;" alt="" />
          <p><?php //echo $nom_ecole;?></p>
         </div>
        
           <div>
               <center> <div> <h5>République Democratique du Congo</h5>
                 <h5 style="color: blue;">Ministère de l'Education  Nationale et Nouvelle Citoyenneté</h5>
                <h5>Sous Province Educationnelle de <?php echo $id_sous_prov_ecole;?></h5>
              <!-- <center> <img src="../logo_ecole/<?php echo $ecole_logo;?>" style="height: 80px; width: 80px; border-radius: 80px;" alt="" /></center>-->
                <center><h5><?php echo $nom_ecole;?></h5></center>
                <p><?php echo $ecole_artmin;?> </p>
            </div></center>

           
      </div>

        <!-- logo brand invoice -->
       <div class="invoice-logo-brand">
          <!-- <h2>Tampsh.</h2> -->
        <!-- <img src="../logo_ecole/<?php echo $ecole_logo;?>" style="height: 80px; width: 80px; border-radius: 80px;" alt="" />
          
        </div>-->
        <hr>
        
        <!-- invoice head -->
       

       <div class="invoice-head">
          <div class="head client-info">
         
         <p> Enseignant: <b><?php echo $nom." ".$post." ".$prenom; ?></b></p>
            <!--<p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>-->
        <p> <b>Cycle  :</b>  <?php echo $cycle;?></p>
       
            </div>
          
          <div class="head client-data">
          <p><b> Année scolaire</b> : <?php echo $annee;?> </p>
          <p><b>Fiche de prestation n°</b> : <?php echo date("hi");?></p>
            
            <p><?php // echo $data_titulaire_classe['post']??"";?></p>
            
          </div>
        </div>
        <!-- invoice body-->
        <center> <h4>
        PRESTATION PRESENCE  <span style="color: blue;"> <?php echo $annee;?></span>
        <?php /*
       $total=0;
       $req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
       $data_cours=$req_cours->fetch_assoc();
        echo $data_cours['lib']; */?></h4></center>
        <div class="invoice-body">
       
          <center>
          <table class="table">
            <thead>
              
                
                            <tr>
                                        <th scope="col">N°</th>
                                        <th scope="col">Matricule</th>
                                        <th scope="col">Agent</th>
                                        <th scope="col">Sexe</th>
								<th scope="col">Présent</th>
								<th scope="col">Absent</th>
                                <th scope="col">Malade</th>
                                <th scope="col">Total Heure</th>
                            </tr>
   									</thead>
										<tbody>
                                        
							<?php  
							//$dat=date("Y-m-d");
							$harriv=date("H:i:s");
							$req=$con->query("SELECT * FROM affectation WHERE annee='$annee' AND cycle='$cycle' AND ecole='$id_ecole' ORDER BY id ASC");
							
							while ($data=$req->fetch_assoc()) {
								// code...
								$cycle=addslashes($data['cycle']);
								$classe=addslashes($data['classe']);
								$section=addslashes($data['section']??"");
								$id_enseign=addslashes($data['enseignant']??"");
								

                                }
							$req=$con->query("SELECT * FROM enseignant WHERE id='$id_enseign' AND ecole='$id_ecole' ORDER BY nom ASC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								
								$id_enseignant=addslashes($data['id']??"");
								
							?>
							<tr>
								<td><?php echo $n; ?> </td>
								<td><?php echo $data['id']; ?></td>
								<td><?php echo $data['nom']; ?> <?php echo $data['post']; ?> <br/> 
									</td>
									<td><?php echo $data['sexe']; ?></td>
									
									

										<td>
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_enseignant' AND annee='$annee'");
				$nbr_present=0;
				$nbr_absent=0;
                $nbr_heure=0;
                $nbr_malade=0;
				while ($dispo=$reqp->fetch_assoc()) {
                  
                    $nbr_heure=$nbr_heure+$dispo['nbr_heur'];
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
                        
					}elseif($dispo['statut']=="Malade"){
                        $nbr_malade++;
					}else{

                        $nbr_absent++;


                    }

                    
                   
				}	

							
							?>



										<?php echo $nbr_present; ?>	P

												 </td>
												 <td>
												 <?php echo $nbr_absent; ?>A
												 </td>
                                                 <td>
												 <?php echo $nbr_malade; ?>	M
												 </td>
                                                 <td>

												 <?php 
                                         
                                                 echo $nbr_heure; ?>	Heure(s)
												 </td>
								


							</tr>
							<?php $n++; } ?>
						
					
						
													
            </tbody>
          </table></center>

          
      <!--  <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                   
                  <?php

$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND annee='$annee'");
$total_present=0;
$total_absent=0;
$total_heure=0;
$total_malade=0;
while ($dispo=$reqp->fetch_assoc()) {
$total_heure=$total_heure+$dispo['nbr_heur'];
if ($dispo['statut']=="Présent") {
// code...
$total_present++;
}elseif($dispo['statut']=="Absent"){
// code...
$nbr_absent++;
}else{
$nbr_malade++;
}
}





?> 		 

                    <td>Total Présence</td>
                    <td><?php echo $total_present;?></td>
                  </tr>
                  <tr>
                    <td>Total Absence</td>
                    <td><?php  echo $total_absence;?></td>
                  </tr>
                  <tr>
                    <td>Total Malade</td>
                    <td><?php echo $total_malade;?></td>
                  </tr>
                  <tr>
                    <td>Total Heure</td>
                    <td><?php echo $total_heure;?></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>-->
           <br>
          <div class="invoice-total-amount">
          <?php  
          $req_agent=$con->query("SELECT * FROM administratif WHERE id='$id_aff'");
  $data_titulaire=$req_agent->fetch_assoc();
 $agent= $data_titulaire['nom']??"Administrateur école";
 $postnom= $data_titulaire['post']??"";
 $prenom= $data_titulaire['prenom']??"";
  $req_tache=$con->query("SELECT * FROM role_agent WHERE id='$id_aff' AND id_ets='$id_ecole'");
  $data_tache=$req_tache->fetch_assoc();
  $tache=$data_tache['lib']??"";

   ?>
  
            

            <p>  <?php  echo $ecole_province?>, <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?> </p><br>
            <p>Par :  <?php echo $agent." ".$postnom." ".$prenom;?><br> <?php echo $tache?></p>
			          
          </div>
        </div>
       

        <div class="invoice-footer">
          <center>
            <hr>
    <p><?php  echo $ecole_province?> – <?php  echo $ecole_commune?> |<?php  echo $ecole_tel?></p>
    <p><?php  echo $ecole_adresse?> | </p></center>
        </div>

        <footer>

  </footer>
      </div>
    </section>
<!--
    <div class="copyright">
      <p>Created by  sygie</p>
    </div>
                -->
  </body>
</html>
