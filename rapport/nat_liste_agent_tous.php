
<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
	?>

<!DOCTYPE html>
<html lang="en, id">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      A Simple Invoice Template Responsive and clean with HTML CSS SCSS
    </title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="assets/css/invoice.css" />
    <?php 
require("../base.php");

require("../variable.php");
require("../variable_agent.php");
?>
  </head>
  <body>
    <?php $ets=$_POST['ets'];
            $id_ets=$_POST['id_ets'];
            ?>
    <section class="wrapper-invoice">
      <!-- switch mode rtl by adding class rtl on invoice class -->
      <div class="invoice">
        <div class="invoice-information">
          <p><b>Invoice #</b> : 12345</p>
          <p><b>Created Date </b>: May, 07 2022</p>
          <p><b>Due Date</b> : May, 09 2022</p>
        </div>
        <!-- logo brand invoice -->
        <div class="invoice-logo-brand">
          <!-- <h2>Tampsh.</h2> -->
          <img src="./assets/image/tampsh.png" alt="" />
        </div>
        <!-- invoice head -->
        <div class="invoice-head">
          <div class="head client-info">
            <p>Tampsh, Inc.</p>
            <p>NPWP: 12.345.678.910.111213.1415</p>
            <p>Bondowoso, Jawa timur</p>
            <p>Jln. Rengganis 05, Bondowoso</p>
          </div>
          <div class="head client-data">
            <p>-</p>
            <p>Mohammad Sahrullah</p>
            <p>Bondowoso, Jawa timur</p>
            <p>Jln. Duko Kembang, Bondowoso</p>
          </div>
        </div>
        <!-- invoice body-->
        <div class="invoice-body">
          <table class="table">
            <thead>
              <tr>
                <th>#</th>
                <th>Matricule</th>
                <th>Noms</th>
                <th>Sexe</th>
                <th>Lieu Naissance</th>
                <th>Date Naissance</th>
                <th>Date engagement</th>
                <th>Etat-civil</th>
                <th>N Etude</th>
                <th>Grade</th>
                <th>Fonction</th>
              </tr>

            </thead>

            <tbody>
                <?php $req_agent=$con->query("SELECT * FROM agent WHERE type_ets='$ets' AND id_ets='$id_ets' ORDER BY nom ASC");
                        $num=1;
                        while($data_agent=$req_agent->fetch_assoc()){

                            ?>
                       
              <tr>
              <td><?php echo $num;?></td>
              <td><?php echo $data_agent['matricule'];?></td>
               
                <td><?php echo $data_agent['nom']." ".$data_agent['post_nom']." ".$data_agent['prenom'];?></td>
                <td><?php echo $data_agent['sexe'];?></td>
                <td><?php echo $data_agent['lieunaiss'];?></td>
                <td><?php echo $data_agent['datenaiss'];?></td>
                <td><?php echo $data_agent['dat_eng'];?></td>
                <td><?php echo $data_agent['etatcivil'];?></td>
            
                <td><?php echo $data_agent['niveau_etude'];?></td>
                <td><?php echo $data_agent['grade'];?></td>
                <td><?php echo $data_agent['fonction'];?></td>
            
              </tr>
              <?php $num++;  }?>
            </tbody>

          </table>

          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                    <td>Total Agent payés</td>
                    <td><?php echo $num;?></td>
                  </tr>
                  <tr>
                    <td>Total NP</td>
                    <td>Rp.5.000</td>
                  </tr>
                  <tr>
                    <td>Total NU</td>
                    <td>Rp.0</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <!-- invoice total  -->
          <div class="invoice-total-amount">
            <p>Total Général : Rp.80.000</p>
          </div>
        </div>
        <!-- invoice footer -->
        <div class="invoice-footer">
          <p>Thankyou, happy shopping again</p>
        </div>
      </div>
    </section>
    <div class="copyright">
      <p>Created by ❤ Mohammad Sahrullah</p>
    </div>
  </body>
</html>
