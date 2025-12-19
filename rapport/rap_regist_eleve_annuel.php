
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

$annee=addslashes($_POST['annee']); 

$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id'");
$data=$req_eleve->fetch_assoc();
            $nom=addslashes($data['nom']);
            $post=addslashes($data['post']);
            $prenom=addslashes($data['prenom']);
            $cycle=addslashes($data['cycle']);
            $classe=addslashes($data['classe']);
            $section=addslashes($data['section']);
            $option=addslashes($data['options']);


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
         
         <p> Elève: <b><?php echo $nom." ".$post." ".$prenom; ?></b></p>
            <!--<p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>-->
        <p> <b>Cycle  :</b>  <?php echo $cycle;?></p>
       
           <p><b>Classe  :</b><?php echo $classe;?></p>
           <?php if($cycle=="HUMANITE"){

?>

                        <p><b>Section  :</b><?php echo $section;?></p>
                        <p><b>Option  :</b><?php echo $option;?></p>

                 <?php  }?>  </div>
          
          <div class="head client-data">
          <p><b> Année scolaire</b> : <?php echo $annee;?> </p>
          <p><b>Registre n°</b> : <?php echo date("hi");?></p>
            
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
                                <th scope="col">MOIS</th>
								<th scope="col">JOURS PRESENT</th>
								<th scope="col">JOURS ABSENT</th>
                                <th scope="col">MOYENNE</th>
                                <th scope="col">STATUT</th>
								
								<!--<th scope="col">TOTAL MALADE</th>
								<th scope="col">TOTAL JOURS CONGES</th>-->
                            </tr>
   									</thead>
										<tbody>
                                        <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='09' AND annee='$annee'");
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
                        <th>
                        Septembre

                                 </th>              
                        <th>
                        <?php echo $nbr_present9; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent9; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='10' AND annee='$annee'");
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
                        <th>
                        Octobre

                                 </th>              
                        <th>
                        <?php echo $nbr_present10; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent10; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>

            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='11' AND annee='$annee'");
$nbr_present11=0;
$nbr_absent11=0;
while ($dispo=$reqp->fetch_assoc()) {
    // code...
    if ($dispo['statut']=="Présent") {
        // code...
        $nbr_present11++;
    }else{
        // code...
        $nbr_absent11++;
    }
}
            
            ?> 		 
                        <th>
                        Novembre

                                 </th>              
                        <th>
                        <?php echo $nbr_present11; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent11; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>	
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='12' AND annee='$annee'");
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
                        <th>
                        Décembre

                                 </th>              
                        <th>
                        <?php echo $nbr_present12; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent12; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>			

            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='01' AND annee='$annee'");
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
                        <th>
                        Janvier

                                 </th>              
                        <th>
                        <?php echo $nbr_present1; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent1; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>	
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='02' AND annee='$annee'");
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
                        <th>
                        Février

                                 </th>              
                        <th>
                        <?php echo $nbr_present2; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent2; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='03' AND annee='$annee'");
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
                        <th>
                        Mars

                                 </th>              
                        <th>
                        <?php echo $nbr_present3; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent3; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='04' AND annee='$annee'");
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
                        <th>
                        Avril

                                 </th>              
                        <th>
                        <?php echo $nbr_present4; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent4; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='05' AND annee='$annee'");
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
                        <th>
                        Mai

                                 </th>              
                        <th>
                        <?php echo $nbr_present5; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent5; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='06' AND annee='$annee'");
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
                        <th>
                        Juin

                                 </th>              
                        <th>
                        <?php echo $nbr_present6; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent6; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>
            
            <tr>
							<?php  


							
$reqp=$con->query("SELECT * FROM presence WHERE matricule='$id' AND mois='07' AND annee='$annee'");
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
                        <th>
                        Juillet

                                 </th>              
                        <th>
                        <?php echo $nbr_present7; ?> jour(s)
                                 </th>
                                 <th>
                                 <?php echo $nbr_absent7; ?> jour(s)
                                 </th>  
                                 <th>
                                 <?php //echo $nbr_absent; ?>1
                                 </th> 
                                 <th>
                                 <?php //echo $nbr_absent; ?> Regulier(e)
                                 </th>       
            </tr>

                          <tr>
								<th colspan="1" scope="col">TOTAL</th>
								<th>
										<?php 
                                        $total_present=$nbr_present9+$nbr_present10+$nbr_present11+$nbr_present12+$nbr_present1+$nbr_present2+$nbr_present3+$nbr_present4+$nbr_present5+$nbr_present6+$nbr_present7;
                                        echo $total_present; ?>	jour(s) présent(s)

												 </th>
												 <th>
												 <?php 
                                              
                                                $total_absence=$nbr_absent9+$nbr_absent10+$nbr_absent11+$nbr_absent12+$nbr_absent1+$nbr_absent2+$nbr_absent3+$nbr_absent4+$nbr_absent5+$nbr_absent6+$nbr_absent7;
                                                echo $total_absence; ?>	jour(s) absent(s) </th>
                                                 <th>
												 <?php //echo $total_absent_ann; ?>	moyen
												 </th>
                                                 <th>
												 <?php //echo $nbr_absent; ?>
												 </th>
										
								
							</tr>
						
													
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
