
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
$cours=!empty($_GET['cours']) ? trim($_GET['cours']) : '';
$classe=!empty($_GET['classe']) ? trim($_GET['classe']) : '';
$cycle=!empty($_GET['cycle']) ? trim($_GET['cycle']) : '';
$section=!empty($_GET['section']) ? trim($_GET['section']) : '';
//$id_cycle=addslashes($_POST['cycle']);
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
                 <h5>Ministere de l'Enseignement Primaire, Secondaire et Technique</h5>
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
          <p><b> #</b> : <?php echo date("hi");?> </p>
            <p><b>Date </b>: <?php echo date("d");?>, <?php echo date("M");?> <?php echo date("Y");?></p>
        <!--<p><?php echo $nom_ecole;?></p>
            <p><?php echo $ecole_adresse;?></p>
            <p><?php echo $ecole_tel;?></p>
            <p><?php echo $ecole_artmin;?></p>-->
          </div>
          
          <div class="head client-data">
          <p>Affiché par:</p>
            <p>
                ADMINISTRATEUR ECOLE
                <?php 

           /* $req_titulaire=$con->query("SELECT * FROM titulaire WHERE classe='$classe'");
            $data_titulaire=$req_titulaire->fetch_assoc();

             ?></p>
            <p><?php $id_titulaire=$data_titulaire['enseignant']??"";
            $req_titulaire_classe=$con->query("SELECT * FROM enseignant WHERE id='$id_titulaire'");
            $data_titulaire_classe=$req_titulaire_classe->fetch_assoc();
            echo $data_titulaire_classe['nom']??"";*/
          ?></p>
            <p><?php // echo $data_titulaire_classe['post']??"";?></p>
            
          </div>
        </div>
        <!-- invoice body-->
        <center> <h4>
        LISTE AFFECTATION ENSEIGNANT TOUS LES CYCLES 
        <?php /*
       $total=0;
       $req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
       $data_cours=$req_cours->fetch_assoc();
        echo $data_cours['lib']; */?></h4></center>
        <div class="invoice-body">
       
          <center>
          <table class="table">
            <thead>
              
                <?php /* $trimestre="";
                $req_cycle=$con->query("SELECT * FROM cycle WHERE lib='$cycle' AND ecole='$id_ecole'");
$data_cycle=$req_cycle->fetch_assoc();
$trimestre=$data_cycle['trimestre'];*/
                ?>
                <?php /*
                        if ($trimestre=="trimestre") {
                          // code...*/
                          ?>
                <tr>
                <th>#</th>
                <th>Noms</th>
                <th>Sexe</th>
                <th>Cycle</th>
                <th>Classe</th>
                <th>Section</th>
                <th>Cours</th>
            
</tr>
                 
                
            </thead>
            <tbody>
                
               <?php
               $req_cycle=$con->query("SELECT * FROM affectation WHERE ecole='$id_ecole'");
               $nbr=1;
             while($data_cycle=$req_cycle->fetch_assoc()){

                $id_enseignant=$data_cycle['enseignant']??"";
                $id_cycle=$data_cycle['cycle']??"";
                $id_classe=$data_cycle['classe']??"";
                $id_cours=$data_cycle['cours']??"";
                $id_section=$data_cycle['section']??"";

              

             }


               $req_en=$con->query("SELECT * FROM enseignant WHERE ecole='$id_ecole' AND id='$id_enseignant'");
               
               while($data_ecole=$req_en->fetch_assoc()){

              
                    

                    ?>
             
              
                        

                 
                 
               
                 <tr>
                        <td><?php echo $nbr;?></td>
                        <td><?php echo $data_ecole['nom']." ".$data_ecole['post']." ".$data_ecole['prenom'];?></td>
                        <td><?php echo $data_ecole['sexe'];?></td>

                        <td><?php 
                        $req_ense=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole' AND lib='$id_cycle'");
                        $data_ens=$req_ense->fetch_assoc();
                        $id_cycl=$data_ens['lib']??"";

                        echo $data_ens['lib']??"";?></td>
                         <td><?php 
                        $req_ense=$con->query("SELECT * FROM classe WHERE ecole='$id_ecole' AND lib='$id_classe' AND cycle='$id_cycl'");
                        $data_ens=$req_ense->fetch_assoc();

                        echo $data_ens['lib']??"";?></td>

                         <td><?php 
                        $req_ense=$con->query("SELECT * FROM section WHERE ecole='$id_ecole' AND lib='$id_section' AND cycle='$id_cycl'");
                        $data_ens=$req_ense->fetch_assoc();

                        echo $data_ens['lib']??"aucun";?></td>
                        <td>
                            <p><?php 
                         $req_cours=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND id='$id_cours' AND cycle='$id_cycle'");
                        while($data_cours=$req_cours->fetch_assoc()){
                            $cours=$data_cours['lib']??"";
                        }
                        
 
                         
                        echo $cours;?></p></td>
              </tr>


                            <?php
                      $nbr++;   }
                        ?> 
            </tbody>
          </table></center>

          
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                    <?php $req_m=$con->query("SELECT * FROM enseignant WHERE ecole='$id_ecole' AND sexe='M' AND id='$id_enseignant'");
                    $nbrm=0;
                    while($data_m=$req_m->fetch_assoc()){
$nbrm++;
                    }?>
                    <td>Total Masculin</td>
                    <td><?php echo $nbrm;?></td>
                  </tr>
                  <tr>
                  <?php $req_f=$con->query("SELECT * FROM enseignant WHERE ecole='$id_ecole' AND sexe='F' AND id='$id_enseignant'");
                    $nbrf=0;
                    while($data_f=$req_f->fetch_assoc()){
$nbrf++;
                    }?>
                    <td>Total Feminin</td>
                    <td><?php echo $nbrf;?></td>
                  </tr>
                 <!--- <tr>
                    <td>Credit</td>
                    <td>Rp.0</td>
                  </tr>--->
                </tbody>
              </table>
            </div>
          </div>
           
          <div class="invoice-total-amount">
            <?php $total=$nbrm+$nbrf;?>
            <p>Total : <?php echo $total;?></p>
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
