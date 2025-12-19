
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
require("../variable_administratif.php");
$annee=addslashes($_POST['annee']);
/*$classe=addslashes($_POST['classe']);
$section=addslashes($_POST['section']); */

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
         <br>
        <center> <h4>
        LISTE DES ELEVES  DE TOUS LES CYCLES<span style="color: blue;"></span>
        <?php /*
       $total=0;
       $req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
       $data_cours=$req_cours->fetch_assoc();
        echo $data_cours['lib']; */?></h4></center>

       <div class="invoice-head">
          <div class="head client-info">
          <p><b> Année scolaire</b> : <?php echo $annee;?> </p>
            <!--<p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>-->
        <!--<p> <b>Cycle  :</b>  <?php echo $cycle;?></p>-->
       
           <!-- <p><?php echo $ecole_adresse;?></p>
            <p><?php echo $ecole_tel;?></p>
            <p><?php echo $ecole_artmin;?></p>-->
          </div>
          
          <div class="head client-data">
          <p><b> #</b> : <?php echo date("hi");?></p>
          <p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>
            <p>
                  
                <?php 

         /* $req_titulaire=$con->query("SELECT * FROM titulaire WHERE classe='$classe'");
            $data_titulaire=$req_titulaire->fetch_assoc();
*/
             ?></p>
            <p> <?php /* $id_titulaire=$data_titulaire['enseignant']??"";
            $req_titulaire_classe=$con->query("SELECT * FROM enseignant WHERE id='$id_titulaire'");
            $data_titulaire_classe=$req_titulaire_classe->fetch_assoc();
            echo $data_titulaire_classe['nom']??"";*/
          ?></p>
            <p><?php // echo $data_titulaire_classe['post']??"";?></p>
            
          </div>
        </div>
        <!-- invoice body-->
       

        <div class="invoice-body">
        <?php $req_cycle=$con->query("SELECT * FROM cycle WHERE lib='MATERNELLE' AND ecole='$id_ecole'");
                $data_cycle=$req_cycle->fetch_assoc();
                $cycle_mat=$data_cycle['lib']??"";

                    ?> 
                     <h4  style="color: blue;"   class="page-title"><?php echo $cycle_mat;?> </h4>    
                   
					
                                <?php $req_classedbase=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle_mat'");
                                $nbr=0;
                                while($data_classedbase=$req_classedbase->fetch_assoc()){
                                    $classmat=$data_classedbase['lib']??"";
                                    $nbr++;
                                    ?>
                               
                                <h4 ><?php echo $classmat;?> </h4>    
                   
		
					
					<table class="table ">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th scope="col" >Categorie </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classmat' AND cycle='$cycle_mat' AND annee='$annee' AND ecole='$id_ecole' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>

											<tr style="color: black;">
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
                                               
												<td><?php echo $data_all_users['categorie'];?> </td>
                                               
												
												  
												
													 
										
										
												
											</tr>
											<?php $num++; }  ?>
                                            
                                            <tr>

                                            <td colspan="2">  S-Total <b><span ><?php echo $classmat;?></span></b> 

                                            </td>
                                            <?php
                                            $req_G=$con->query("SELECT * FROM eleve  WHERE classe='$classmat' AND sexe='M' AND cycle='$cycle_mat' AND annee='$annee' AND ecole='$id_ecole'");
											$Gmat=0;
											while ($datag=$req_G->fetch_assoc()) {

												$Gmat++;
                                                

                                                }
											?>
                                            <td > G: <b><span ><?php echo $Gmat;?></span></b>    
                                            </td>
                                            <?php
                                            $req_F=$con->query("SELECT * FROM eleve  WHERE classe='$classmat' AND sexe='F' AND cycle='$cycle_mat' AND annee='$annee' AND ecole='$id_ecole' ");
											$Fmat=0;
											while ($datag=$req_F->fetch_assoc()) {

												$Fmat++;
                                                

                                                }
											?>
                                            <td >F:  <b><span ><?php echo $Fmat;?></span></b>    
                                           </td>
                                           <?php $GFmat=$Gmat+$Fmat; ?>
                                           <td >GF:  <b><span ><?php echo $GFmat;?></span> </b>   
                                           </td>
                                           
                                            </tr>

										</tbody>
									</table>
                               <?php }?>
                            
                               
                               <table class="table ">

                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h6     class="page-title">  Total <span style="color:blue;"><?php echo $cycle_mat;?></span></h6> 

                                            </td>
                                            <?php
                                            $req_Gedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_mat'  AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGmat=0;
											while ($datagedbase=$req_Gedbase->fetch_assoc()) {

												$TGmat++;
                                                

                                                }
											?>
                                            <td > G: <b><span ><?php echo $TGmat;?></span></b>    
                                            </td>
                                            <?php
                                            $req_Fedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_mat' AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFmat=0;
											while ($datagedbase=$req_Fedbase->fetch_assoc()) {

												$TFmat++;
                                                

                                                }
											?>
                                            <td >F:  <b><span><?php echo $TFmat;?></span></b>    
                                           </td>
                                           <?php $TGFmat=$TGmat+$TFmat; ?>
                                           <td >GF:  <b><span><?php echo $TGFmat;?></span></b>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table>
                               <hr><br><br>
                                    <!--primaire-->
                               <?php $req_cycle=$con->query("SELECT * FROM cycle WHERE lib='PRIMAIRE' AND ecole='$id_ecole'");
                $data_cycle=$req_cycle->fetch_assoc();
                $cycle_pri=$data_cycle['lib']??"";

                    ?> 
                     <h4  style="color: blue;" ><?php echo $cycle_pri;?> </h4>    
                   
                                <?php $req_classedbase=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle_pri'");
                                $nbr=0;
                                while($data_classedbase=$req_classedbase->fetch_assoc()){
                                    $classpri=$data_classedbase['lib']??"";
                                    $nbr++;
                                    ?>
                               
                                <h4><?php echo $classpri;?> </h4>    
                   
		
					
					<table class="table">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th scope="col" >Categorie </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classpri' AND cycle='$cycle_pri' AND annee='$annee' AND ecole='$id_ecole' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>

											<tr style="color: black;">
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
                                               
												<td><?php echo $data_all_users['categorie'];?> </td>
                                               
												
												  
												
													 
										
										
												
											</tr>
											<?php $num++; }  ?>
                                            
                                            <tr>

                                            <td colspan="2">   S-Total <b><span><?php echo $classpri;?></span></b> 

                                            </td>
                                            <?php
                                            $req_G=$con->query("SELECT * FROM eleve  WHERE classe='$classpri' AND sexe='M' AND cycle='$cycle_pri' AND annee='$annee' AND ecole='$id_ecole'");
											$Gpri=0;
											while ($datag=$req_G->fetch_assoc()) {

												$Gpri++;
                                                

                                                }
											?>
                                            <td > G: <b><span ><?php echo $Gpri;?></span></b>    
                                            </td>
                                            <?php
                                            $req_F=$con->query("SELECT * FROM eleve  WHERE classe='$classpri' AND sexe='F' AND cycle='$cycle_pri' AND annee='$annee' AND ecole='$id_ecole' ");
											$Fpri=0;
											while ($datag=$req_F->fetch_assoc()) {

												$Fpri++;
                                                

                                                }
											?>
                                            <td >F:  <b><span><?php echo $Fpri;?></span></b>    
                                           </td>
                                           <?php $GFpri=$Gpri+$Fpri; ?>
                                           <td >GF:  <b><span ><?php echo $GFpri;?></span></b>    
                                           </td>
                                           
                                            </tr>

										</tbody>
									</table>
                               <?php }?>
                            
                               
                               <table class="table">

                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">   Total <b><span style="color:blue;"><?php echo $cycle_pri;?></span></b> 

                                            </td>
                                            <?php
                                            $req_Gedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_pri'  AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGpri=0;
											while ($datagedbase=$req_Gedbase->fetch_assoc()) {

												$TGpri++;
                                                

                                                }
											?>
                                            <td > G: <b><span ><?php echo $TGpri;?></span></b>    
                                            </td>
                                            <?php
                                            $req_Fedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_mat' AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFpri=0;
											while ($datagedbase=$req_Fedbase->fetch_assoc()) {

												$TFpri++;
                                                

                                                }
											?>
                                            <td >F:  <b><span><?php echo $TFpri;?></span></b>    
                                           </td>
                                           <?php $TGFpri=$TGpri+$TFpri; ?>
                                           <td >GF:  <b><span><?php echo $TGFpri;?></span></b>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table>
                               <hr>     <br><br>
                               <!--education de base-->
                               <?php $req_cycle=$con->query("SELECT * FROM cycle WHERE lib='EDUCATION DE BASE' AND ecole='$id_ecole'");
                $data_cycle=$req_cycle->fetch_assoc();
                $cycle_ebase=$data_cycle['lib']??"";

                    ?> 
                     <h4  style="color: blue;"  ><?php echo $cycle_ebase;?> </h4>    
                   
				
                                <?php $req_classedbase=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle_ebase'");
                                $nbr=0;
                                while($data_classedbase=$req_classedbase->fetch_assoc()){
                                    $classbase=$data_classedbase['lib']??"";
                                    $nbr++;
                                    ?>
                               
                                <h4   ><?php echo $classbase;?> </h4>    
                   
		
					
					<table class="table">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th scope="col" >Categorie </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classbase' AND cycle='$cycle_ebase' AND annee='$annee' AND ecole='$id_ecole' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>

											<tr style="color: black;">
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
                                               
												<td><?php echo $data_all_users['categorie'];?> </td>
                                               
												
												  
												
													 
										
										
												
											</tr>
											<?php $num++; }  ?>
                                            
                                            <tr>

                                            <td colspan="2">    S-Total <b><span><?php echo $classbase;?></span></b> 

                                            </td>
                                            <?php
                                            $req_G=$con->query("SELECT * FROM eleve  WHERE classe='$classbase' AND sexe='M' AND cycle='$cycle_ebase' AND annee='$annee' AND ecole='$id_ecole'");
											$G=0;
											while ($datag=$req_G->fetch_assoc()) {

												$G++;
                                                

                                                }
											?>
                                            <td > G: <b><span ><?php echo $G;?></span>  </b>  
                                            </td>
                                            <?php
                                            $req_F=$con->query("SELECT * FROM eleve  WHERE classe='$classbase' AND sexe='F' AND cycle='$cycle_ebase' AND annee='$annee' AND ecole='$id_ecole' ");
											$F=0;
											while ($datag=$req_F->fetch_assoc()) {

												$F++;
                                                

                                                }
											?>
                                            <td >F:  <b><?php echo $F;?></b>    
                                           </td>
                                           <?php $GF=$G+$F; ?>
                                           <td >GF:  <b><span ><?php echo $GF;?></span></b>    
                                           </td>
                                           
                                            </tr>

										</tbody>
									</table>
                               <?php }?>
                            
                               
                               <table class="table">

                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">  <h4>  Total <span style="color:blue;"><?php echo $cycle_ebase;?></span></h4> 

                                            </td>
                                            <?php
                                            $req_Gedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_ebase'  AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$Gedbase=0;
											while ($datagedbase=$req_Gedbase->fetch_assoc()) {

												$Gedbase++;
                                                

                                                }
											?>
                                            <td > G: <b><span><?php echo $Gedbase;?></span></b>    
                                            </td>
                                            <?php
                                            $req_Fedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_ebase' AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$Fedbase=0;
											while ($datagedbase=$req_Fedbase->fetch_assoc()) {

												$Fedbase++;
                                                

                                                }
											?>
                                            <td >F:  <b><span><?php echo $Fedbase;?></span></b>    
                                           </td>
                                           <?php $GFedbase=$Gedbase+$Fedbase; ?>
                                           <td >GF:  <b><span ><?php echo $GFedbase;?></span></b>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table>
<hr><br><br>
                                <!--humanite-->
                                <?php $req_cycle=$con->query("SELECT * FROM cycle WHERE lib='HUMANITE' AND ecole='$id_ecole'");
                $data_cycle=$req_cycle->fetch_assoc();
                $cycle_hum=$data_cycle['lib']??"";

                    ?> 
                     <h4  style="color: blue;"   ><?php echo $cycle_hum;?> </h4> 

                     <?php $req_sect=$con->query("SELECT * FROM section WHERE cycle='$cycle_hum' AND ecole='$id_ecole'");
                  
                  while ($data_section=$req_sect->fetch_assoc()) {
                    $lib_sect=$data_section['lib']??"";
                  
                  
                     ?>   
                        <h4  style="color: black;" >Section: <?php echo $lib_sect;?> </h4> 
                   <?php $req_option=$con->query("SELECT * FROM options WHERE section='$lib_sect' AND ecole='$id_ecole'");
                   $nbropt=0;
                   while ($data_option=$req_option->fetch_assoc()) {

                    $lib_opt=$data_option['lib']??"";
              $nbropt++;
                     ?>
            <center><h4  style="color: black;"   >Option: <?php echo $nbropt.".".$lib_opt;?> </h4> </center>
                              <?php   $req_classedbase=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND cycle='$cycle_hum'");
                                $nbrh=0;
                                while($data_classedbase=$req_classedbase->fetch_assoc()){
                                    $classhum=$data_classedbase['lib']??"";
                                    $nbrh++;
                               
                             ?>
                                
                                <h4    ><?php echo $classhum;?> </h4>    
                   
		
					
					<table class="table">
										<thead>
											<tr>
												<th scope="col">#</th>
												<th scope="col">Nom </th>
												<th scope="col">Post-nom   </th>
												<th scope="col">Prénom   </th>
												<th scope="col">Sexe    </th>
												<th scope="col">Lieu / date de naissance</th>
												<th scope="col">ID</th>
												<th scope="col" >Categorie </th>
												
											</tr>
										</thead>
										<tbody>
											<?php  
											$req_all_users=$con->query("SELECT * FROM eleve  WHERE classe='$classhum'  AND options='$lib_opt' AND cycle='$cycle_hum' AND annee='$annee' AND ecole='$id_ecole' ORDER BY nom ASC ");
											$num=1;
											while ($data_all_users=$req_all_users->fetch_assoc()) {
												// code...
											?>

											<tr style="color: black;">
												<td><?php echo $num;?></td>
												<td><?php echo $data_all_users['nom'];?> </td>
												<td><?php echo $data_all_users['post'];?> </td>
												<td><?php echo $data_all_users['prenom'];?> </td>
												<td><?php echo $data_all_users['sexe'];?> </td>
												<td><?php echo $data_all_users['lienais'];?> <br/>
												<?php echo $data_all_users['datnais'];?> </td>
												<td><?php echo $data_all_users['id'];?> </td>
                                               
												<td><?php echo $data_all_users['categorie'];?> </td>	
											</tr>
											<?php $num++; }  ?>

                                            
                                            <tr>

                                            <td colspan="2">    S-Total <b><?php echo $classhum;?></b> 

                                            </td>
                                            <?php
                                            $req_G=$con->query("SELECT * FROM eleve  WHERE classe='$classhum' AND sexe='M' AND cycle='$cycle_hum' AND section='$lib_opt'AND annee='$annee' AND ecole='$id_ecole'");
											$Gpri=0;
											while ($datag=$req_G->fetch_assoc()) {

												$Gpri++;
                                                

                                                }
											?>
                                            <td > G: <b><?php echo $Gpri;?></b>    
                                            </td>
                                            <?php
                                            $req_F=$con->query("SELECT * FROM eleve  WHERE classe='$classhum' AND sexe='F' AND cycle='$cycle_hum' AND annee='$annee' AND ecole='$id_ecole' ");
											$Fpri=0;
											while ($datag=$req_F->fetch_assoc()) {

												$Fpri++;
                                                

                                                }
											?>
                                            <td >F:  <b><?php echo $Fpri;?></b>    
                                           </td>
                                           <?php $GFpri=$Gpri+$Fpri; ?>
                                           <td >GF:  <b><?php echo $GFpri;?>  </b> 
                                           </td>
                                           
                                            </tr>

										</tbody>
									</table>

                                    <?php    } ?>
									<!--total option-->
                                    
                               <table class="table ">
                                
                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">   Total <b><span><?php echo $lib_opt;?></b></span></h6> 

                                            </td>
                                            <?php
                                            $req_Gedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum' AND options='$lib_opt' AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGopt=0;
											while ($dataopt=$req_Gedbase->fetch_assoc()) {

												$TGopt++;
                                                

                                                }
											?>
                                            <td >    G: <b><?php echo $TGopt;?></b></h4>    
                                            </td>
                                            <?php
                                            $req_Fedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum' AND options='$lib_opt'AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFopt=0;
											while ($dataopt=$req_Fedbase->fetch_assoc()) {

												$TFopt++;
                                                

                                                }
											?>
                                            <td >F:  <b><?php echo $TFopt;?></b>    
                                           </td>
                                           <?php $TGFopt=$TGopt+$TFopt; ?>
                                           <td >GF:  <b><?php echo $TGFopt;?></b>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table>
                               <?php    }?>
							        <!--total section-->
                           
                               <table class="table">
                           
                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">    Total Section: <b><?php echo $lib_sect;?></b> 

                                            </td>
                                            <?php
											
                                            $req_Gedbsec=$con->query("SELECT * FROM eleve  WHERE  section='$lib_sect' AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGsec=0;
											while ($dataopt=$req_Gedbsec->fetch_assoc()) {

												$TGsec++;
                                                

                                                }
											?>
                                            <td > G: <b><?php echo $TGsec;?></b>    
                                            </td>
                                            <?php
                                            $req_Fedsect=$con->query("SELECT * FROM eleve  WHERE  section='$lib_sect'AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFsect=0;
											while ($datasect=$req_Fedsect->fetch_assoc()) {

												$TFsect++;
                                                

                                                }
											?>
                                            <td >F:  <b><?php echo $TFsect;?></b>    
                                           </td>
                                           <?php $TGFsect=$TGsec+$TFsect; ?>
                                           <td >GF:  <b><?php echo $TGFsect;?></b>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table>
							   <?php    }?>
                               <!--fin section-->
							   <!--DEBUT TOTAL CYCLE HUMANITE-->
                              
                               <table class="table">

                               <tbody>
                                <tr>
                                    
                                   <td colspan="2">    Total <b><?php echo $cycle_hum;?></b> 

                                            </td>
                                            <?php
                                            $req_hum=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum'  AND sexe='M'  AND annee='$annee' AND ecole='$id_ecole'");
											$TGhum=0;
											while ($datahum=$req_hum->fetch_assoc()) {

												$TGhum++;
                                                

                                                }
											?>
                                            <td > G: <b><?php echo $TGhum;?></b>    
                                            </td>
                                            <?php
                                            $req_Fhum=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_hum' AND sexe='F'  AND annee='$annee' AND ecole='$id_ecole' ");
											$TFhum=0;
											while ($datahumf=$req_Fhum->fetch_assoc()) {

												$TFhum++;
                                                

                                                }
											?>
                                            <td >F:  <b><?php echo $TFhum;?></b>    
                                           </td>
                                           <?php $TGFhum=$TGhum+$TFhum; ?>
                                           <td >GF:  <b><?php echo $TGFhum;?></b>    
                                           </td>
                                           

                                </tr>
                               </tbody>
                               </table>
                                   
          
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                   
                  <?php  $req_cyclee=$con->query("SELECT * FROM cycle  WHERE  ecole='$id_ecole'");
						 
						 while ($datacycle=$req_cyclee->fetch_assoc()) {
               $cycle_total=$datacycle['lib']??"";
                                                        
 
                                                       
                                                         
                   ?>
                    <td><b> S-TOTAL <?php echo $cycle_total;?></b></td>
                    <?php $req_ELVEM=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_total' AND sexe='M'  AND annee='$annee_encours' AND ecole='$id_ecole' ");
						 $nbr_elev_M=0;
						 while ($dataM=$req_ELVEM->fetch_assoc()) {
                                 $nbr_elev_M++;
                                                        
 
                                                         }
                                                        ?>
                    <td>G: <b><?php echo $nbr_elev_M;?></b></td>
                    <?php $req_Fedbase=$con->query("SELECT * FROM eleve  WHERE cycle='$cycle_total' AND sexe='F'  AND annee='$annee_encours' AND ecole='$id_ecole' ");
						 $nbr_F=0;
						 while ($datagedbase=$req_Fedbase->fetch_assoc()) {
                                 $nbr_F++;
                                                        
 
                                                         }
                                                        ?>
                    <td>F: <b><?php echo $nbr_F;?></b></td>
                    <?php $gf=$nbr_elev_M+$nbr_F;?>
                    <td>GF: <b><?php echo $gf;?></b></td>
                  </tr> <?php  };?>
                  <tr>
                  <?php $req_tg=$con->query("SELECT * FROM eleve  WHERE  annee='$annee_encours' AND ecole='$id_ecole' AND sexe='M' ");
						 $nbr_tg_M=0;
						 while ($datatg=$req_tg->fetch_assoc()) {
                                 $nbr_tg_M++;
                                                        
 
                                                         }
                                                        ?>
                 
                    <td style="color: blue;"> <b>TOTAL GENERAL</b></td>
                    <td>G:<?php echo $nbr_tg_M;?></td>
                    <?php $req_tgF=$con->query("SELECT * FROM eleve  WHERE  annee='$annee_encours' AND ecole='$id_ecole' AND sexe='F' ");
						 $nbr_tg_F=0;
						 while ($datatg=$req_tgF->fetch_assoc()) {
                                 $nbr_tg_F++;
                                                        
 
                                                         }
                                                        ?>
                                                        <td>F:<?php echo $nbr_tg_F;?></td>
                                                        <td>GF:<?php echo $nbr_tg_M+$nbr_tg_F;?></td>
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
  $tache=$data_tache['lib']??"Administrateur école";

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
