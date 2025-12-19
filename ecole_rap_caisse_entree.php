<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	require("base.php");
    $id_aff=addslashes($_SESSION['username']);
    require("variable_ecole.php");
    $datdeb=addslashes($_POST['datfin']);
    $datfin=addslashes($_POST['datfin']);

?>

<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      <?php echo $_SESSION["username"]; ?>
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
          <img src="logo_ecole/<?php echo $ecole_logo;?>" style="height: 80px; width: 80px; border-radius: 80px;" alt="" />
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
            <p><?php 
            $datdeb=addslashes($_POST['datdeb']);
            $datfin=addslashes($_POST['datfin']);
            
            // echo $data_titulaire_classe['post']??"";?></p>
            
          </div>
        </div>
        <!-- invoice body-->
        <center> <h4>
        RAPPORT ENTREE CAISSE <br>Du <span style="color: blue;"> <?php echo $datdeb;?></span> Au <span style="color: blue;">  <?php echo $datdeb;?>
									
							</span> 
        <?php /*
       $total=0;
       $req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
       $data_cours=$req_cours->fetch_assoc();
        echo $data_cours['lib']; */?></h4></center>   
        <!-- invoice body-->
        <div class="invoice-body">
          <table class="table">
          <thead>
             <tr>
								<th scope="col">N* réf</th>
								<th scope="col">Caisse</th>
								<th scope="col">Motif</th>
								<th scope="col">Montant</th>
                                <th scope="col">Déposant</th>
								<th scope="col">Date</th>
                                <th scope="col">Heure</th>
                                <th scope="col">Agent</th>
								
							</tr>
            </thead>
            <tbody>
            	<?php 
							$total_cdf=0;
							$total_usd=0; 
							$req=$con->query("SELECT * FROM caisse WHERE type='entré' AND annee='$annee_encours' AND dat BETWEEN '$datdeb' AND '$datfin' AND ecole='$id_ecole' ORDER BY ref DESC");
							$n=1;
							while ($data=$req->fetch_assoc()) {
								// code...
								if ($data['devise']=="USD") {
									// code...
									$total_usd=$total_usd+$data['montant'];
								}else{
									$total_cdf=$total_cdf+$data['montant'];
								}
							?>
							<tr>
								<td><?php echo $data['ref']; ?> </td>
								<td><?php echo $data['users']; ?> </td>
								<td><?php echo $data['motif']; ?> </td>
								<td><?php echo $data['montant']; ?> <?php echo $data['devise']; ?></td>
								<td><?php echo $data['beneficiaire']; ?> </td>
                                <td><?php echo $data['dat']; ?> </td>
                                <td><?php echo $data['heure']; ?> </td>
								<td>
                                    
                                <?php
                                $id_admin=$data['users']; 
                                $req_admin=$con->query("SELECT * FROM administratif WHERE id='$id_admin'");
                                $data_admin=$req_admin->fetch_assoc();
                                $nom=$data_admin['nom']??"Admin";
                                echo $nom; ?></td>
						
							</tr>
							<?php $n++; } ?>
							 <tr style="background-color: lawngreen;">  
        <td>TOTAL</td>
<?php 
        $t=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
              $taux=$t->fetch_assoc();
              $tx=(int)$taux['montant'];?>

              <td> </td>
               
                <td></td> <?$devise=$data['devise'];?>
                
                <td><strong><?php echo number_format($total_cdf) ?>CDF</strong></td>
                <td></td>
                <td><strong><?php echo number_format($total_usd) ?>USD</strong></td>
                
                <td></td>
                <td>
              
               </td>
              </tr>

              <tr style="background-color: lawngreen;">  
        <td colspan="2">ENTREE GLOBAL  </td>
<?php 
        $t=$con->query("SELECT * FROM taux WHERE ecole='$id_ecole'");
              $taux=$t->fetch_assoc();
              $tx=(int)$taux['montant'];?>

              
              <?php $convFC=$total_usd*$tx;
                $ttfc=$convFC+$total_cdf; ?>
                
                <td colspan="2">EN CDF : <strong><?php echo number_format($ttfc) ?></strong></td> 

                <?php $conv=$total_cdf/$tx;
                $tt=$conv+$total_usd; ?>
                <td  colspan="4"> EN USD: <strong><?php echo number_format($tt) ?></strong>  </td>
                
                
                
                

               
               
                
              </tr>
            </tbody>
          
          </table>
          
            

            <br>
          <div class="invoice-total-amount">
            
            

            <p>Fait à  <?php  echo $ecole_province?>, <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?> </p><br>
            <p><?php echo $data_titulaire['nom']??"Administrateur école"?> <?php // echo $ecole_province?>, <?php //echo date("d");?> <?php //echo date("M");?> <?php //echo date("Y");?> </p>
            
          </div>
          
          <!-- invoice total  -->
          
        </div>
        <!-- invoice footer -->
        <div class="invoice-footer">
          <center>
            <hr>
    <p><?php  echo $ecole_province?> – <?php  echo $ecole_commune?> |<?php  echo $ecole_tel?></p>
    <p><?php  echo $ecole_adresse?> | </p></center>
        </div>
      </div>
    </section>
    
  </body>
</html>