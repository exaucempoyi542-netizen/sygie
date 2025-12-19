<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  require("../base.php");
require("../variable_ecole.php");
$ecole=!empty($_GET['ecole']) ? trim($_GET['ecole']) : '';
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      Paiement Abonnement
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
          <p><b>Doc #</b> : <?php 
          $id=date("his");
          echo $id;
           ?></p>
          <p><b>Date </b>: <?php echo date("M"); ?>, <?php echo date("d"); ?> <?php echo date("Y"); ?></p>
          <p><b>Ref.Pay</b> : <?php echo date("ish"); ?></p>
        </div>
        <!-- logo brand invoice -->
        <div class="invoice-logo-brand">
          <!-- <h2>Tampsh.</h2> 
          <img src="./assets/image/tampsh.png" alt="" />
          -->
        </div>
        <!-- invoice head -->
        <div class="invoice-head">
          <div class="head client-info">
            <p><?php echo $nom_ecole; ?></p>
            
          </div>
          <div class="head client-data">
            <p> </p>
            <p> </p>
           
          </div>
        </div>
        <?php
$req_montant_abo=$con->query("SELECT * FROM paiement_abonnement WHERE ecole='$ecole' AND statut='en attente'");
$total_abo=0;
$devise_abo='';
while ($data_mt_abo=$req_montant_abo->fetch_assoc()) {
  # code...
  $total_abo=$total_abo+$data_mt_abo['montant'];
  $devise=$data_mt_abo['devise'];
}

        $update_acquisition=$con->query("UPDATE paiement_abonnement SET statut='valide' WHERE ecole='$ecole'");

         ?>
        <div class="invoice-body">
          <table class="table">
            <thead>
              <tr>
                <th>Designation</th>
                <th>Montant</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td> Paimenet du frais d'abonnement</td>
                <td><?php echo $total_abo;?> <?php echo $devise_abo;?></td>
              </tr>
              
            </tbody>
          </table>
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                <tr>
                    <td>STATUT</td>
                    <td><h4 style="color:blue;">VALIDE</h4></td>
                  </tr>
                  <tr>
                    <td>TOTAL HORS TAXE</td>
                    <td><?php echo $montant;?> <?php echo $devise;?></td>
                  </tr>
                  <tr>
                    <td>TAXES</td>
                    <td>0 <?php echo $devise;?></td>
                  </tr>
                  <tr>
                    <td>TOTAL</td>
                    <td><?php echo $montant;?> <?php echo $devise;?></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <!-- invoice total  -->
         
        </div>
        <!-- invoice footer -->
        <div class="invoice-footer">
          <p>SYGIE, vous remercie!</p>
        </div>
      </div>
    </section>
    <div class="copyright">
    </div>
  </body>
</html>
