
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
//$id=addslashes($_POST['id']);
$cycle=addslashes($_POST['cycle']);
 


$mois=$_POST['mois'];
// $id=$_POST['id'];
     $mois_converti="";
     if($mois=="05"){
         $mois_converti="MAI";
     }else if($mois=="01"){
             $mois_converti="JANVIER";
     }else if(	$mois=="02"){
             $mois_converti="FEVRIER";
         }else if($mois=="O3"){
                 $mois_converti="MARS";
         }else if($mois=="04"){
                 $mois_converti="AVRIL";
         }else if($mois=="06"){
             $mois_converti="JUIN";
         }else if($mois=="07"){
             $mois_converti="JUILLET";
         }else if($mois=="08"){
             $mois_converti="AOUT";
         }else if($mois=="09"){
             $mois_converti="SEPTEMBRE";
         }else if($mois=="10"){
             $mois_converti="OCTOBRE";
         }else if($mois=="11"){
             $mois_converti="NOVEMBRE";
         }else if($mois=="12"){
             $mois_converti="DECEMBRE";
         }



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
                           
                            <!--<p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>-->
                            <p> <b>Cycle  :</b>  <?php echo $cycle;?></p>
       
                           
          
            </div>
          
          <div class="head client-data">
          <p><b> Année scolaire</b> : <?php echo $annee_encours;?> </p>
          <p><b>Registre n°</b> : <?php echo date("hi");?></p>
         <!-- <p><b>Elève  : </b><?php echo $nom." ".$post." ".$prenom;?></p>-->
          
          
          </div>
        </div>
        <!-- invoice body-->
        <center> <h4>
        PRESTATION ENSEIGNANT   <span style="color: blue;"> <?php echo $mois_converti;?></span>
        <?php /*
       $total=0;
       $req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
       $data_cours=$req_cours->fetch_assoc();
        echo $data_cours['lib']; */?></h4></center>
        <div class="invoice-body">
       
          <center>
         <i> <p ><b><span style="color: blue;">P : </span></b>Jour présent <b><span style="color:red;">A: </span></b> Jour absent <b><span>OFF :  </span></b>Jour Off</p></i>

          <table class="table">
            <thead>
              
                
                            <tr>
                            <th scope="col">N*</th>
								<th scope="col">Matricule</th>
								<th scope="col">Noms</th>
								<th scope="col">Sexe</th>
								<th scope="col">1</th>
								<th scope="col">2</th>
								<th scope="col">3</th>
								<th scope="col">4</th>
								<th scope="col">5</th>
								<th scope="col">6</th>
								<th scope="col">7</th>
								<th scope="col">8</th>
								<th scope="col">9</th>
								<th scope="col">10</th>
								<th scope="col">11</th>
								<th scope="col">12</th>
								<th scope="col">13</th>
								<th scope="col">14</th>
								<th scope="col">15</th>
								<th scope="col">16</th>
								<th scope="col">17</th>
								<th scope="col">18</th>
								<th scope="col">19</th>
								<th scope="col">20</th>
								<th scope="col">21</th>
								<th scope="col">22</th>
								<th scope="col">23</th>
								<th scope="col">24</th>
								<th scope="col">25</th>
								<th scope="col">26</th>
								<th scope="col">27</th>
								<th scope="col">28</th>
								<th scope="col">29</th>
								<?php if($mois_converti=="FEVRIER") {
									
								}else{

									?>
									<th scope="col">30</th>
									<th scope="col">31</th>
							<?php	}?>
								
								<th scope="col">Total P</th>
								<th scope="col">Total A</th>
								
								
							</tr>
										</thead>
										<tbody>
                                        <?php  
							//$dat=date("Y-m-d");
							$harriv=date("H:i:s");
							$req=$con->query("SELECT * FROM affectation WHERE annee='$annee_encours' AND cycle='$cycle' AND ecole='$id_ecole' ORDER BY id ASC");
							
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
								
								$id_eleve=addslashes($data['id']??"");
								
							?>
							<tr>
								<td><?php echo $n; ?> </td>
								<td><?php echo $data['id']; ?></td>
								<td><?php echo $data['nom']; ?> <?php echo $data['post']; ?> <br/> 
									</td>
									<td><?php echo $data['sexe']; ?></td>
									
									<?php 
											
									$dat=date('Y-').$mois."-01";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
                                                                     $statut="";
																	 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
								   
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
							
						
									<?php 
											
									$dat=date('Y-').$mois."-02";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
                                                                     $statut="";
																	 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");

									$ordreprs=$reqpres->fetch_assoc();
									$couleur="";
									$couleurtext="";
									$statut="";
									if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
									   
									   if($ordreprs['statut']=="Présent") {
										   $couleur="blue";
										   $couleurtext="white";
										   $statut="P";
										}elseif($ordreprs['statut']=="Absent"){

										   $couleur="red";
										   $couleurtext="white";
										   $statut="A";
										}


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
								   
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
											
								<?php 
											
											$dat=date('Y-').$mois."-03";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
											
										<?php 
											
											$dat=date('Y-').$mois."-04";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
								
			
										<?php 
											
											$dat=date('Y-').$mois."-05";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
											
										<?php 
											
											$dat=date('Y-').$mois."-06";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
												
										<?php 
											
											$dat=date('Y-').$mois."-07";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-08";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-09";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></tds>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-10";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-11";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-12";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-13";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-14";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-15";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-16";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-17";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-18";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-19";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-20";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-21";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-22";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-23";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-24";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-25";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-26";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-27";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-28";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-29";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
										<?php if($mois_converti=="FEVRIER") {
									
								}else{

									?>
										<?php 
											
											$dat=date('Y-').$mois."-30";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
									
										<?php 
											
											$dat=date('Y-').$mois."-31";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
																			 $statut="";
																			 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND dat='$dat' ");
		
											$ordreprs=$reqpres->fetch_assoc();
											$couleur="";
											$couleurtext="";
											$statut="";
											if(isset($ordreprs['jour'])){//la condition qui verifie s'il y a l'information dans le champ jour
											   
											   if($ordreprs['statut']=="Présent") {
												   $couleur="blue";
												   $couleurtext="white";
												   $statut="P";
												}elseif($ordreprs['statut']=="Absent"){
		
												   $couleur="red";
												   $couleurtext="white";
												   $statut="A";
												}
		
		
											}else {
												$couleur="white";
												$couleurtext="blue";
												$statut="OFF";
		
											}
										   
																			?>
										<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"> <?php echo $statut;?></span></td>
									
																																																								
								
								<?php } ?>











										<td>
										<?php 
									
				$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id_eleve' AND mois='$mois'");
				$nbr_present=0;
				$nbr_absent=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
					}else{
						// code...
						$nbr_absent++;
					}
				}	

							
							?>



										<?php echo $nbr_present; ?>	j

												 </td>
												 <td>
												 <?php echo $nbr_absent; ?>	J
												 </td>
										
								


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
                    <?php
                  $reqp=$con->query("SELECT * FROM presence WHERE matricule='$id_eleve' AND mois='$mois'");
				      $nbr_present=0;
				        $nbr_absent=0;
				while ($dispo=$reqp->fetch_assoc()) {
					// code...
					if ($dispo['statut']=="Présent") {
						// code...
						$nbr_present++;
					}else{
						// code...
						$nbr_absent++;
					}
				}	

							
							?>
                    <td>Nombre Jours Présent</td>
                    <td><?php echo $nbr_present; ?>	jour(s)</td>
                  </tr>
                  <tr>
								<td>
									Nombre	Jours Absent

                                </td>
                                <td>
                                <?php echo $nbr_absent; ?>	jour(s)
                                </td>
                                </tr>
                        <tr>
                
                    <td>Moyenne périodique</td>
                    <td>  </td>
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
