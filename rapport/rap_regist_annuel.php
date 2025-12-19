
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
$cycle=addslashes($_POST['cycle']);
$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']); 
$annee=addslashes($_POST['annee']); 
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
          <p><b> Année scolaire</b> : <?php echo $annee;?> </p>
            <!--<p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>-->
        <p> <b>Cycle  :</b>  <?php echo $cycle;?></p>
       
           <p><b>Classe  :</b><?php echo $classe;?></p>
             <p><b>Option  :</b><?php echo $section;?></p>
           <!-- <p><?php echo $ecole_artmin;?></p>-->
          </div>
          
          <div class="head client-data">
          <p><b>Registre n°</b> : <?php echo date("hi");?></p>
            <p>
                  
                <?php 

          $req_titulaire=$con->query("SELECT * FROM titulaire WHERE classe='$classe'");
            $data_titulaire=$req_titulaire->fetch_assoc();

             ?></p>
            <p>Titulaire classe: <?php $id_titulaire=$data_titulaire['enseignant']??"";
            $req_titulaire_classe=$con->query("SELECT * FROM enseignant WHERE id='$id_titulaire'");
            $data_titulaire_classe=$req_titulaire_classe->fetch_assoc();
            echo $data_titulaire_classe['nom']??"";
          ?></p>
            <p><?php // echo $data_titulaire_classe['post']??"";?></p>
            
          </div>
        </div>
        <!-- invoice body-->
        <center> <h4>
        REGISTRE PRESENCE  <span style="color: blue;"> <?php echo $annee;?></span>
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
      <th rowspan="1" scope="col">N°</th>
      <th  rowspan="1" scope="col">Matricule</th>
	  <th  rowspan="1"  scope="col">Noms</th>
      <th   rowspan="1"  scope="col">Sexe</th>
    
      <th   colspan="2" scope="col">Septembre</th>
      <th  colspan="2" scope="col">Octobre</th>
      <th colspan="2" scope="col">Novembre</th>
      <th colspan="2"  scope="col">Decembre</th>
      <th colspan="2" scope="col">Janvier</th>
      <th colspan="2"  scope="col">Février</th>
      <th colspan="2"   scope="col">Mars</th>
      <th colspan="2"  scope="col">Avril</th>
      <th colspan="2"  scope="col">Mai</th>
      <th colspan="2"   scope="col">Juin</th>
      <th colspan="2" scope="col">Juillet</th>
      <th colspan="2" scope="col">Total année</th>
    </tr>
    <tr>
    <th   colspan="4" scope="col"></th>
                
                <th  scope="col">P</th>
                <th  scope="col">A</th>
                <th  scope="col">P</th>
                <th   scope="col">A</th>
                <th   scope="col">p</th>
                <th   scope="col">A</th>
                <th    scope="col">P</th>
                <th    scope="col">A</th>
                <th    scope="col">P</th>
                <th  scope="col">A</th>
                <th  scope="col">P</th>
                <th   scope="col">A</th>
                <th    scope="col">P</th>
                <th    scope="col">A</th>
                <th    scope="col">P</th>
                <th  scope="col">A</th>
                <th  scope="col">P</th>
                <th   scope="col">A</th>
                <th    scope="col">P</th>
                <th    scope="col">A</th>
                <th    scope="col">P</th>
                <th  scope="col">A</th>
                <th    scope="col">P</th>
                <th  scope="col">A</th>
                
              </tr>
										</thead>
										<tbody>
                                        <tr> 
    			
                
							<?php  
							$dat=date("Y-m-d");
							$harriv=date("H:i:s");
							$jour=date("D");
							
							$req=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND cycle='$cycle' AND classe='$classe' AND ecole='$id_ecole' ORDER BY nom ASC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								$cycle=addslashes($data['cycle']);
								$classe=addslashes($data['classe']);
								$section=addslashes($data['section']??"");
								$id_eleve=addslashes($data['id']??"");
                                $nom=addslashes($data['nom']??"");
                                $post=addslashes($data['post']??"");
                                $prenom=addslashes($data['prenom']??"");
                                $sexe=addslashes($data['sexe']??"");
								$mtr=$data['id'];
							?>
							<tr>
								<td><?php echo $n; ?> </td>
								<td><?php echo $id_eleve;?></td>
								<td><?php echo $nom." ".$post." ".$prenom; ?></td>
                                <td><?php echo $sexe;?></td>  
									
									<?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='09'");
				$nbr_present9=0;
				$nbr_absent9=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present9++;
					}else{
						// code...
						$nbr_absent9++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present9;?></td>
							<td><?php echo $nbr_absent9;?></td>

							<?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='10'");
				$nbr_present10=0;
				$nbr_absent10=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present10++;
					}else{
						// code...
						$nbr_absent10++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present10;?></td>
							<td><?php echo $nbr_absent10;?></td>
                            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='11'");
				$nbr_present11=0;
				$nbr_absent11=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present9++;
					}else{
						// code...
						$nbr_absent9++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present11;?></td>
							<td><?php echo $nbr_absent11;?></td>
                            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='12'");
				$nbr_present12=0;
				$nbr_absent12=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present12++;
					}else{
						// code...
						$nbr_absent12++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present12;?></td>
							<td><?php echo $nbr_absent12;?></td>
                            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='01'");
				$nbr_present1=0;
				$nbr_absent1=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present1++;
					}else{
						// code...
						$nbr_absent1++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present1;?></td>
							<td><?php echo $nbr_absent1;?></td>
                            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='02'");
				$nbr_present2=0;
				$nbr_absent2=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present2++;
					}else{
						// code...
						$nbr_absent2++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present2;?></td>
							<td><?php echo $nbr_absent2;?></td>
                            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='03'");
				$nbr_present3=0;
				$nbr_absent3=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present3++;
					}else{
						// code...
						$nbr_absent3++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present3;?></td>
							<td><?php echo $nbr_absent3;?></td>
                            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='04'");
				$nbr_present4=0;
				$nbr_absent4=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present4++;
					}else{
						// code...
						$nbr_absent4++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present4;?></td>
							<td><?php echo $nbr_absent4;?></td>
                            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='05'");
				$nbr_present5=0;
				$nbr_absent5=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present5++;
					}else{
						// code...
						$nbr_absent5++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present5;?></td>
							<td><?php echo $nbr_absent5;?></td>
                            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='06'");
				$nbr_present6=0;
				$nbr_absent6=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present6++;
					}else{
						// code...
						$nbr_absent6++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present6;?></td>
							<td><?php echo $nbr_absent6;?></td>
                            <?php 
									$statut="";
				$reqp=$con->query("SELECT * FROM presence WHERE matricule='$mtr' AND mois='07'");
				$nbr_present7=0;
				$nbr_absent7=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present7++;
					}else{
						// code...
						$nbr_absent7++;
					}
				}
						?> 		 
							<td><?php echo $nbr_present7;?></td>
							<td><?php echo $nbr_absent7;?></td>

                           <td > <b><span><?php $total_present=$nbr_present9+$nbr_present10+$nbr_present11+$nbr_present12+$nbr_present1+$nbr_present2+$nbr_present3+$nbr_present4+$nbr_present5+$nbr_present6+$nbr_present7;
                            
                            echo $total_present;?></span></b></td>
							<td><b><spa><?php
                            $total_absent=$nbr_absent9+$nbr_absent10+$nbr_absent11+$nbr_absent12+$nbr_absent1+$nbr_absent2+$nbr_absent3+$nbr_absent4+$nbr_absent5+$nbr_absent6+$nbr_absent7;
                            echo $total_absent;?></spa></b></td>




							</tr>
							<?php $n++; } ?>
						
            </tbody>
          </table></center>

          
         <!-- <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                   
                  <?php $req_all_eleve=$con->query("SELECT * FROM eleve  WHERE sexe='M' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND ecole='$id_ecole' AND annee='$annee_encours'  ");
                                             $nbr_elev_M=0;
                                             while ($data_all_users=$req_all_eleve->fetch_assoc()) {
                                                         $nbr_elev_M++;
                                                        
 
                                                       
                                                         
                    }?>
                    <td>Total Garçons</td>
                    <td><?php echo $nbr_elev_M;?></td>
                  </tr>
                  <tr>
                  <?php $req_all_ens=$con->query("SELECT * FROM eleve  WHERE sexe='F' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND ecole='$id_ecole' AND annee='$annee_encours' ");
                                             $nbr_ens=0;
                                             while ($data_all_users=$req_all_ens->fetch_assoc()) {
                                                         $nbr_ens++;
                                                        
 
                                                         }
                                                        ?>
                    <td>Total Filles</td>
                    <td><?php  echo $nbr_ens;?></td>
                  </tr>
                  <tr>
                 <?php $total=$nbr_elev_M+$nbr_ens;?>
                    <td>Total Général</td>
                    <td><?php echo $total;?></td>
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
