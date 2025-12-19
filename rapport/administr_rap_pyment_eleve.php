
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
require("../variable_administratif.php");
$matricule=addslashes($_POST['matricule']);
$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$matricule' AND ecole='$id_ecole'");
		$data_elev=$req_eleve->fetch_assoc();
		$nom=addslashes($data_elev['nom']);
		$post=addslashes($data_elev['post']);
		$prenom=addslashes($data_elev['prenom']);
		$cycle=addslashes($data_elev['cycle']);
		$classe=addslashes($data_elev['classe']);
		$section=addslashes($data_elev['section']);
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
          <p><b> Cycle  :</b>  <?php echo $cycle;?> </p>
            <!--<p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>-->
        <p> <b>Classe  :</b>  <?php echo $classe;?></p>
       
           <p><b>Section : </b><?php echo $section;?></p>
            <!--<p><?php echo $ecole_tel;?></p>
            <p><?php echo $ecole_artmin;?></p>-->
          </div>
          
          <div class="head client-data">
          <p><b> #</b> : <?php echo date("hi");?></p>
            <p>
            <b> Année scolaire</b> : <?php echo $annee_encours;?>  
                <?php 

          $req_titulaire=$con->query("SELECT * FROM titulaire WHERE classe='$classe'");
            $data_titulaire=$req_titulaire->fetch_assoc();

             ?></p>
            <!--<p>Titulaire classe: <?php $id_titulaire=$data_titulaire['enseignant']??"";
            $req_titulaire_classe=$con->query("SELECT * FROM enseignant WHERE id='$id_titulaire'");
            $data_titulaire_classe=$req_titulaire_classe->fetch_assoc();
            echo $data_titulaire_classe['nom']??"";
          ?></p>-->
            <p><?php // echo $data_titulaire_classe['post']??"";?></p>
            
          </div>
        </div>
        <!-- invoice body-->
        
        <div class="invoice-body">
        <center> <h4>
        RELEVE DE PAIEMENT DE   <span style="color: blue;"> <?php echo $nom." ".$post." ".$prenom;?></span>
       </h4></center><br>
          <center>
          <table class="table">
            <thead>
              
                
            <tr>
            <th scope="col">N*</th>
								<th scope="col">Réf Paiement</th>
								<th scope="col">Libelle Paiement</th>
								<th scope="col">Montant</th>
								<th scope="col">Date paiement</th>
								<th scope="col">Agent</th>
												
												
											</tr>
										</thead>
										<tbody>
                    <tbody>
                                        <?php 
							$total_cdf=0;
							$total_usd=0; 



							
						$req=$con->query("SELECT * FROM recu WHERE matricule='$matricule'");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								if ($data['devise']=="USD") {
									// code...
									$total_usd=$total_usd+$data['montantpercu'];
								}else{
									$total_cdf=$total_cdf+$data['montantpercu'];
								}
							?>
							<tr>
								<td><?php echo $n; ?> </td>
								<td><?php echo $data['ref']; ?> </td>
								<td><?php echo $data['lib']; ?> </td>
								
								<td><?php echo $data['montantpercu']; ?> <?php echo $data['devise']; ?></td>
								<td><?php echo $data['dat']; ?> </td>
								<td>     
                                <?php
                                $id_admin=$data['users']; 
                                $req_admin=$con->query("SELECT * FROM administratif WHERE id='$id_admin'");
                                $data_admin=$req_admin->fetch_assoc();
                                $nom=$data_admin['nom']??"Admin";
                                echo $nom; ?></td>
						
							</tr>
							<?php $n++; } 



							?>
            </tbody>
          </table></center>

          
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                   
                  <?php  $reqfrais=$con->query("SELECT * FROM frais WHERE  cycle='$cycle' AND classe='$classe' OR classe='toutes les classes' AND section='$section' AND annee='$annee_encours'  AND  ecole='$id_ecole'");
			   // load data frais
			   $datafrais=$reqfrais->fetch_assoc();
			   $premiere=$datafrais['premiere'];
			   $deuxieme=$datafrais['deuxieme'];
			   $troisieme=$datafrais['troisieme'];
			   $devise=$datafrais['devise'];
			 
			   $ttfrais=$premiere+$deuxieme+$troisieme;

			   //$conv=$total_cdf/$tx;
			   
               //$tt=$conv+$total_usd; ?> </td>
               
                                                       
                                                         
                   
                    <td>Frais à payer   :</td>
                    <td><?php echo $ttfrais." ".$devise; ?></td>
                  </tr>
                  <tr>
                 
                    <td>Montant payé   :</td>
                    <td><strong><?php echo number_format($total_usd)." ".$devise; ?> </strong></td>
                  </tr>
                  <tr>
                 
                    <td>Reste à payé  :</td>
                    <td><?php echo number_format($ttfrais)-$total_usd." ".$devise; ?></td></tr>
                    <tr>
                    <td> Letalité : </td>
                  <td>  <?php  $p=$total_usd*100/$ttfrais;
					echo round($total_usd*100/$ttfrais, 1); ?> % </td>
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
