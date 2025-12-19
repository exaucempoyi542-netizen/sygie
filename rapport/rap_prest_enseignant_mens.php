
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
$nom=addslashes($_POST['nom']);
$post=addslashes($_POST['post']);
$prenom=addslashes($_POST['prenom']);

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
                            <p><b> Année scolaire</b> : <?php echo $annee_encours;?> </p>
                            <!--<p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>-->
                            <p> <b>Cycle  :</b>  <?php echo $cycle;?></p>
       
                            
          
            </div>
          
          <div class="head client-data">
          <p><b>Fiche préstation n°</b> : <?php echo date("hi");?></p>
          <p><b>Enseignant  : </b><?php echo $nom." ".$post." ".$prenom;?></p>
          
          
          </div>
        </div>
        <!-- invoice body-->
        <center> <h4>
        PRESTATION   <span style="color: blue;"> <?php echo $mois_converti;?></span>
        <?php /*
       $total=0;
       $req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
       $data_cours=$req_cours->fetch_assoc();
        echo $data_cours['lib']; */?></h4></center>
        <div class="invoice-body">
       
          <center>
          <h4 > <b><span style="color:blue;">P: </span></b> Présent; <b><span style="color:red;">A:</span></b> Absent; <b><span style="color:green;">M : </span></b> Malade ;<b><span>OFF: </span></b> Jour off</h4>
				
          <table class="table">
            <thead>
              
                
                            <tr>
                            <th  style="text-align: center;"  colspan="5" scope="col"> JOURS DU MOIS  <?php echo $mois_converti;?> </th>
      
								
							</tr>
										</thead>
										<tbody>
                                        <tr>
								<?php 
									$dat=date('Y-').$mois."-01";//nous avons deja mis par defaut le jour pour comparer si ce la existe qu'il affiche la couleur compare avec ce qui se trouve dans la table
                                                                     $statut="";
																	 $reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										
									}elseif($ordreprs['statut']=="Malade"){

										$couleur="green";
										$couleurtext="white";
										$statut="M";
									 }
									



									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 1 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-02";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 2 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-03";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 3 <?php echo $statut;?></span></td>
								<?php 
									$dat=date('Y-').$mois."-04";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 4 <?php echo $statut;?></span></td>
								<?php 
									$dat=date('Y-').$mois."-05";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 5 <?php echo $statut;?></span></td>
								</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-06";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 6 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-07";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }  


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 7 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-08";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 8 <?php echo $statut;?></span></td>
							<?php 
									$dat=date('Y-').$mois."-09";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 9 <?php echo $statut;?></span></td>
							<?php 
									$dat=date('Y-').$mois."-10";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 10 <?php echo $statut;?></span></td>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-11";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 11 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-12";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 12 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-13";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 13 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-14";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 14 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-15";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 15 <?php echo $statut;?></span></td>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-16";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 16 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-17";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 17 <?php echo $statut;?></span></td>
								<?php 
									$dat=date('Y-').$mois."-18";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 18 <?php echo $statut;?></span></td>
								<?php 
									$dat=date('Y-').$mois."-19";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 19 <?php echo $statut;?></span></td>
								<?php 
									$dat=date('Y-').$mois."-20";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 20 <?php echo $statut;?></span></td>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-21";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 21 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-22";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 22 <?php echo $statut;?></span></td>
							<?php 
									$dat=date('Y-').$mois."-23";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 23 <?php echo $statut;?></span></td>
								<?php 
									$dat=date('Y-').$mois."-24";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 24 <?php echo $statut;?></span></td>
						
								<?php 
									$dat=date('Y-').$mois."-25";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 25 <?php echo $statut;?></span></td>
						</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-26";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 26 <?php echo $statut;?></span></td>
								<?php 
									$dat=date('Y-').$mois."-27";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 27 <?php echo $statut;?></span></td>
									<?php 
									$dat=date('Y-').$mois."-28";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 28 <?php echo $statut;?></span></td>
						<?php 
									$dat=date('Y-').$mois."-29";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 29 <?php echo $statut;?></span></td>
						<?php 
								if ($mois=="02") {
									
								}else {
									
							
						
									$dat=date('Y-').$mois."-30";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 30 <?php echo $statut;?></span></td>
							</tr>
							<tr>
								<?php 
									$dat=date('Y-').$mois."-31";//pour compare avec ce qui se trouve dans la table

									$reqpres=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND dat='$dat' ");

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
										}elseif($ordreprs['statut']=="Malade"){

											$couleur="green";
											$couleurtext="white";
											$statut="M";
										 }
									   


									}else {
										$couleur="white";
										$couleurtext="blue";
										$statut="OFF";

									}
																	?>
								<td style="background-color:<?php echo $couleur;?>;"> <span style="color: <?php echo $couleurtext;?>;"><?php echo $ordreprs['jour']??"";?> 31 <?php echo $statut;?></span></td>
								<th> </th>
								<th></th>
								<th></th>
								<th></th>
							<?php }?>
						
							</tr>
						
            </tbody>
          </table></center>

          
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                  <?php

$reqp=$con->query("SELECT * FROM presence_ens WHERE matricule='$id' AND mois='$mois'");
$nbr_present=0;
$nbr_absent=0;
$nbr_heure=0;
$nbr_malade=0;
while ($dispo=$reqp->fetch_assoc()) {
$nbr_heure=$nbr_heure+$dispo['nbr_heur'];
if ($dispo['statut']=="Présent") {
// code...
$nbr_present++;
}elseif($dispo['statut']=="Absent"){
// code...
$nbr_absent++;
}else{
$nbr_malade++;
}
}





?> 		 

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
                
                    <td>Jours malade</td>
                    <td> <?php echo $nbr_malade; ?>M
                    </td>
                  </tr>
                  <tr>
                
                    <td>Nombre heure</td>
                    <td> <?php echo $nbr_heure; ?>H
                    </td>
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
