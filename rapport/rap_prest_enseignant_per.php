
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
$id=addslashes($_POST['id']);
$cycle=addslashes($_POST['cycle']);
$datdebut=addslashes($_POST['datdebut']); 
$datfin=addslashes($_POST['datfin']);
$nom=addslashes($_POST['nom']);
$post=addslashes($_POST['post']);
$prenom=addslashes($_POST['prenom']);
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
                            <p><b> Année scolaire</b> : <?php echo $annee_encours;?> </p>
                            <!--<p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>-->
                            <p> <b>Cycle  :</b>  <?php echo $cycle;?></p>
       
                            
          
            </div>
          
          <div class="head client-data">
          <p><b>Fiche prestation n°</b> : <?php echo date("hi");?></p>
          <p><b>Enseignant  : </b><?php echo $nom." ".$post." ".$prenom;?></p>
          
          
          </div>
        </div>
        <!-- invoice body-->
        <center> <h4>
        PRESTATION ENSEIGNANT  DU <span style="color: blue;"> <?php echo $datdebut;?></span> AU <span style="color: blue;"> <?php echo $datfin;?></span>
        <?php /*
       $total=0;
       $req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
       $data_cours=$req_cours->fetch_assoc();
        echo $data_cours['lib']; */?></h4></center>
        <div class="invoice-body">
        <h4 > <b>P:</b> Présent <br> <b>A:</span></b> Absent <br> <b><span>H: </span></b> Heure prestée</h4>
				
          <center>
          <table class="table">

            <thead>
              
                
                            <tr>
                            <th scope="col">Jours</th>
								<th scope="col">Dates</th>
                                <th scope="col">Etat</th>
								<th scope="col">Heure d'arrivée</th>
                                <th scope="col">Heure départ</th>
								<th scope="col">Heure prestée</th>
								<!--<th scope="col">Njours presents</th>
								<th scope="col">Nbr de jours absents</th>-->
								
							</tr>
										</thead>
                                        <?php  
									$statut="";
									
                                    $reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat BETWEEN '$datdebut' AND '$datfin'");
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
                                            
                                        }elseif($dispo['statut']=="Absent"){
                                            // code...
                                            $nbr_absent++;
                                        }else{
                    
                                            $nbr_malade++;
                                        }?>
                                        
                                     
                                        <tr>
                                	
                            <td><?php echo $dispo['jour']; ?> </td>
                            <td><?php echo $dispo['dat']; ?> </td>
                            <td><?php 

                            if ($dispo['statut']=="Présent") {
                                echo "P";
                                
                            }elseif($dispo['statut']=="Absent"){
    
                                echo "A"; 
                            }else{

                                echo "M";
                            }
                            
                            
                            ?> </td>
                           

                             <td><?php 
                           if ($dispo['statut']=="Présent") {
                            echo $dispo['heure_arriv'];
                            
                        }else{

                            echo "néant"; 
                        }
                             ?> </td>
                             <td><?php 
                           if ($dispo['statut']=="Présent") {
                            echo $dispo['heure_depart'];
                            
                        }else{

                            echo "néant"; 
                        }
                             ?> </td>
                            
                            <td><?php 
                            
                            
                            
                            echo $dispo['nbr_heur']; ?> </td>
                           

							</tr>

			<?php	}		?> 		 
										
													 
										
								

	 
            </tbody>
          </table></center>

          
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                   
                  
                    <td>Jours Présent</td>
                    <td><?php echo $nbr_present; ?>P</td>
                  </tr>
                  <tr>
								<td>
									Jours Absent
                                </td>
                                <td>
                                <?php echo $nbr_absent; ?>A
                                </td>
                  </tr>
                        <tr>
                                <td>Jours Malade</td>
                                <td> <?php echo $nbr_malade; ?>A</td>
                        </tr>
                        <tr>
                                <td>Heures prestée</td>
                                <td> <?php echo $nbr_heure; ?>A</td>
                        </tr>

                </tbody>
              </table>
            </div>
          </div>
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
