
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
$datdeb=addslashes($_POST['datdeb']);
$datfin=addslashes($_POST['datfin']);
$caisse=addslashes($_POST['caisse']);

if ($caisse=="tous") {
	
}elseif($caisse==$id_ecole){
$admin="Administrateur";

}else{
$req_admin=$con->query("SELECT * FROM administratif WHERE id='$caisse'");
		$data_admin=$req_admin->fetch_assoc();
		$nom=addslashes($data_admin['nom'])??"";
		$post=addslashes($data_admin['post'])??"";
		$prenom=addslashes($data_admin['prenom'])??"";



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
            <p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>
            <p><b> <?php echo   $harriv=date("H:i:s");?></p>
      
        <!--<p> <b>Cycle  :</b>  <?php echo $cycle;?></p>-->
       
           <!-- <p><?php echo $ecole_adresse;?></p>
            <p><?php echo $ecole_tel;?></p>
            <p><?php echo $ecole_artmin;?></p>-->
          </div>
          
          <div class="head client-data">
          <p><b> #</b> : <?php echo date("hi"); ?></p>
            <p>
                  
                <?php 

          $req_titulaire=$con->query("SELECT * FROM administratif WHERE id='$id_aff'");
            $data_titulaire=$req_titulaire->fetch_assoc();

             ?></p>
            <p>Par: <?php echo $data_titulaire['nom']??"Administrateur école";
           
           
          ?></p>
            <p><?php // echo $data_titulaire_classe['post']??"";?></p>
            
          </div>
        </div>
        <!-- invoice body-->
        <center> <h4>
        RAPPORT DES PAIEMENTS  <br>Du <span style="color: blue;"> <?php echo $datdeb;?></span> Au <span style="color: blue;">  <?php echo $datdeb;?>
									
							</span> <br>
              Caisse : <?php if($caisse=="tous"){
																?>
																<span style="color:brown;"> Pour tout le monde</span>
															<?php  

															}elseif($caisse==$id_ecole){

																?>
																<span style="color:brown;"> <?php echo $admin;?></span>
													<?php
															}else{

															
															?>
																<span style="color:brown;"> <?php echo $nom." ".$post." ".$prenom;?></span>
													<?php
															}
															?>
       </h4></center>
        <div class="invoice-body">
       
          <center>
          <table class="table">
            <thead>
              
                
            <tr>
            <th scope="col">N*</th>
            <th scope="col">Ref</th>
								<th scope="col">Libéllé Frais</th>
								<th scope="col">Elève</th>
								<th scope="col">Montant</th>
                <th scope="col">Date</th>
								<?php if ($caisse=="tous") {
									?>
									<th scope="col">Agent</th>
									<?php
								}else{

								}	?>			
											</tr>
										</thead>
										<tbody>
                                        <?php 
							$total_cdf=0;
							$total_usd=0;
              if($caisse=="tous"){
								$req=$con->query("SELECT * FROM recu WHERE annee='$annee_encours'  AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' ORDER BY ref DESC");
							
							}else{

							
							$req=$con->query("SELECT * FROM recu WHERE annee='$annee_encours' AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' AND users='$caisse' ORDER BY ref DESC");
						}	$n=1;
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
								<td><?php echo $data['nom']; ?> </td>
                <td><?php echo $data['dat']; ?> </td>
								<td><?php echo $data['montantpercu']; ?> <?php echo $data['devise']; ?></td>
								<td>
                <?php if ($caisse=="tous") {
									
                                $id_admin=$data['users']; 
                                $req_admin=$con->query("SELECT * FROM administratif WHERE id='$id_admin'");
                                $data_admin=$req_admin->fetch_assoc();
                                $nom=$data_admin['nom']??"Admin";
                                echo $nom; ?></td>
								<?php 

								}else{

										} ?>
						
							</tr>
							<?php $n++; } ?>
						
										</tbody>
            
          </table></center>

          
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                    <?php
                  $t=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
              $taux=$t->fetch_assoc();
              $tx=(int)$taux['montant'];
                  ?>
                  
                  <td>Total    USD</td>
    <td></td>
    <td></td>
          <td><strong><?php echo round($total_usd,2); ?></strong></td>

                  </tr>
                  <tr>
                  <td>Total     CDF</td>
    <td></td>
    <td></td>
                <td><strong><?php echo round($total_cdf,2); ?></strong></td>
                </tr>
                <tr>
				<?php
				 $reqt=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
				 $taux=$reqt->fetch_assoc();
				 $tx=$taux['montant']??'0';
		   
				
				$total=$total_usd+$total_cdf/$tx; ?>
                
		<td>Equivalent en USD</td>
    <td></td>
    <td></td>
				<td><strong><?php echo round($total,2); ?></strong></td>
                  </tr>
                 <!-- <tr>
                  
                    <td>Total Filles</td>
                    <td><?php  echo $nbr_ens;?></td>
                  </tr>
                  <tr>
                 <?php $total=$nbr_elev_M+$nbr_ens;?>
                    <td>Total Général</td>
                    <td><?php echo $total;?></td>
                  </tr>-->
                </tbody>
              </table>
            </div>
          </div>
          <br>
         <div class="invoice-total-amount">
            
            

            <p>Fait à  <?php  echo $ecole_province?>, <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?> </p><br>
            <p>Par <?php echo $data_titulaire['nom']??"Administrateur école"?> <?php // echo $ecole_province?>, <?php //echo date("d");?> <?php //echo date("M");?> <?php //echo date("Y");?> </p>
            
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
