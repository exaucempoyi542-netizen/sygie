
<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  require("../base.php");
require("../variable_enseignant.php");
$cours=!empty($_GET['cours']) ? trim($_GET['cours']) : '';
$classe=!empty($_GET['classe']) ? trim($_GET['classe']) : '';
$cycle=!empty($_GET['cycle']) ? trim($_GET['cycle']) : '';
$section=!empty($_GET['section']) ? trim($_GET['section']) : '';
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
          <p><b>Grille #</b> : <?php echo date("hi");?> </p>
          <p><b>Date </b>: <?php echo date("M");?>, <?php echo date("d");?> <?php echo date("Y");?></p>
          <p><b>Classe </b> : <?php echo $classe;?> <?php echo $cycle;?></p>
        </div>
        <!-- logo brand invoice -->
        <div class="invoice-logo-brand">
          <!-- <h2>Tampsh.</h2> -->
          <img src="../logo_ecole/<?php echo $ecole_logo;?>" style="height: 80px; width: 80px; border-radius: 80px;" alt="" />
        </div>
        <!-- invoice head -->
        <div class="invoice-head">
          <div class="head client-info">
            <p><?php echo $nom_ecole;?></p>
            <p><?php echo $ecole_adresse;?></p>
            <p><?php echo $ecole_tel;?></p>
            <p><?php echo $ecole_artmin;?></p>
          </div>
          <div class="head client-data">
            <p><?php 

            $req_titulaire=$con->query("SELECT * FROM titulaire WHERE classe='$classe'");
            $data_titulaire=$req_titulaire->fetch_assoc();

             ?></p>
            <p><?php $id_titulaire=$data_titulaire['enseignant']??"";
            $req_titulaire_classe=$con->query("SELECT * FROM enseignant WHERE id='$id_titulaire'");
            $data_titulaire_classe=$req_titulaire_classe->fetch_assoc();
            echo $data_titulaire_classe['nom']??"";
          ?></p>
            <p><?php echo $data_titulaire_classe['post']??"";?></p>
            <p>Titulaire de la classe</p>
          </div>
        </div>
        <!-- invoice body-->
       <center> <h4><?php
       $total=0;
       $req_cours=$con->query("SELECT * FROM cours WHERE id='$cours'");
       $data_cours=$req_cours->fetch_assoc();
        echo $data_cours['lib'];?></h4></center>
        <div class="invoice-body">
          <center>
          <table class="table">
            <thead>
              
                <?php $trimestre="";
                $req_cycle=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
$data_cycle=$req_cycle->fetch_assoc();
$trimestre=$data_cycle['trimestre'];
                ?>
                <?php 
                        if ($trimestre=="trimestre") {
                          // code...
                          ?>
                <tr>
                <th>#</th>
                <th>Elève</th>
                <th>1 P.</th>
                <th>2 P.</th>
                <th>Exam.</th>
                <th>3 P.</th>
                <th>4 P.</th>
                <th>Exam.</th>
                <th>5 P.</th>
                <th>6 P.</th>
                <th>Exam.</th>
                <th>Total</th>
              </tr>
              <tr>
                <th></th>
                <th></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points']*2;?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points']*2;?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points']*2;?></th>
                <th><?php
                $ponderation=$data_cours['points'];
                $periode=$data_cours['points']*6;
                $examen=$ponderation*2*3;
                 echo $periode+$examen;?></th>
              </tr>

                          <?php
                          
                        }else{
                          ?>
                          <tr>
                <th>#</th>
                <th>Elève</th>
                <th>1 P.</th>
                <th>2 P.</th>
                <th>Exam.</th>
                <th>3 P.</th>
                <th>4 P.</th>
                <th>Exam.</th>
                <th>Total</th>
              </tr>
                <tr>
                <th></th>
                <th></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points']*2;?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points']*2;?></th>
                
                <th><?php
                $ponderation=$data_cours['points'];
                $periode=$data_cours['points']*4;
                $examen=$ponderation*2*2;
                 echo $periode+$examen;?></th>
              </tr>


                          <?php
                        }
                        ?> 
                
            </thead>
            <tbody>
               <?php
               
               $num=1;
                $trimestre="";
                $premiere=0;
                $deuxieme=0;
                $req_cycle=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
$data_cycle=$req_cycle->fetch_assoc();
$trimestre=$data_cycle['trimestre'];

$req_eleve=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND cycle='$cycle' AND section='$section' AND classe='$classe' AND statut='on' ORDER BY nom ASC");
                        while ($data_eleve=$req_eleve->fetch_assoc()) {
                          // code...
                          $p1=0; $p2=0;$p3=0;$p4=0;$p5=0;$p6=0;$p7=0;
                          $ex1=0;$ex2=0;$ex3=0;
                          $id_eleve=addslashes($data_eleve['id']??"");
                          
                          $req_cote1=$con->query("SELECT * FROM premier_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote1=$req_cote1->fetch_assoc();
                          if (isset($data_cote1['premiere'])) {
                            // code...
                          $p1=(int)$data_cote1['premiere']??0;
                          $p2=(int)$data_cote1['deuxieme']??0;
                          $ex1=(int)$data_cote1['examen']??0;
                          }
                         
                          $premiere=$p1+$p2+$ex1;

                           $req_cote2=$con->query("SELECT * FROM deuxieme_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote2=$req_cote2->fetch_assoc();
                          if (isset($data_cote2['premiere'])) {
                            // code...
                          $p3=(int)$data_cote2['premiere']??0;
                          $p4=(int)$data_cote2['deuxieme']??0;
                          $ex2=(int)$data_cote2['examen']??0;
                          }

                          
                          $deuxieme=$p3+$p4+$ex2;

                           $req_cote3=$con->query("SELECT * FROM troisieme_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote3=$req_cote3->fetch_assoc();
                          if (isset($data_cote3['premiere'])) {
                            // code...
                            $p5=(int)$data_cote3['premiere']??0;
                          $p6=(int)$data_cote3['deuxieme']??0;
                          $ex3=(int)$data_cote3['examen']??0;
                          }
                          
                          $troisieme=$p5+$p5+$ex3;

                ?>
                <?php 
                        if ($trimestre=="trimestre") {
                          // code...
                          ?>
              <tr>
                <td><?php echo $num;?></td>
                <td><?php echo $data_eleve['nom']??"";?> <br> <?php echo $data_eleve['post']??"";?></td>
                <td><?php echo $data_cote1['premiere']??"";?></td>
                <td><?php echo $data_cote1['deuxieme']??"";?></td>
                <td><?php echo $data_cote1['examen']??"";?></td>
                <td><?php echo $data_cote2['premiere']??"";?></td>
                <td><?php echo $data_cote2['deuxieme']??"";?></td>
                <td><?php echo $data_cote2['examen']??"";?></td>
                <td><?php echo $data_cote3['premiere']??"";?></td>
                <td><?php echo $data_cote3['deuxieme']??"";?></td>
                <td><?php echo $data_cote3['examen']??"";?></td>
                <td><?php 

                 
                 $total=$premiere+$deuxieme+$troisieme;
                 echo $total;
                //$data_cote2['premiere']??0+$data_cote2['deuxieme']??0+$data_cote2['examen']??0+$data_cote3['premiere']??0+$data_cote3['deuxieme']??0+$data_cote3['examen']??0;
                
                 ?></td>
              </tr>
 <?php
                          
                        }  
                          ?>
              <?php 
                        if ($trimestre=="semestre") {
                          // code...
                          $p1=0; $p2=0;$p3=0;$p4=0;$p5=0;$p6=0;$p7=0;
                          $ex1=0;$ex2=0;$ex3=0;
                          $id_eleve=addslashes($data_eleve['id']??"");
                          $req_cote1=$con->query("SELECT * FROM semestre_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote1=$req_cote1->fetch_assoc();
                          if (isset($data_cote1['premiere'])) {
                            // code...
                          $p1=(int)$data_cote1['premiere']??0;
                          $p2=(int)$data_cote1['deuxieme']??0;
                          $ex1=(int)$data_cote1['examen']??0;
                          }
                         
                          $premiere=$p1+$p2+$ex1;

                           $req_cote2=$con->query("SELECT * FROM semestre_trimestre WHERE cours='$cours' AND eleve='$id_eleve' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          $data_cote2=$req_cote2->fetch_assoc();
                          if (isset($data_cote2['premiere'])) {
                            // code...
                          $p3=(int)$data_cote2['premiere']??0;
                          $p4=(int)$data_cote2['deuxieme']??0;
                          $ex2=(int)$data_cote2['examen']??0;
                          }

                          
                          $deuxieme=$p3+$p4+$ex2;
                          ?>
                           <tr>
               <td><?php echo $num;?></td>
                <td><?php echo $data_eleve['nom']??"";?> <br> <?php echo $data_eleve['post']??"";?></td>
                <td><?php echo $data_cote1['premiere']??"";?></td>
                <td><?php echo $data_cote1['deuxieme']??"";?></td>
                <td><?php echo $data_cote1['examen']??"";?></td>
                <td><?php echo $data_cote2['premiere']??"";?></td>
                <td><?php echo $data_cote2['deuxieme']??"";?></td>
                <td><?php echo $data_cote2['examen']??"";?></td>
                <td><?php 

                 
                 $total=$premiere+$deuxieme;
                 echo $total;
                //$data_cote2['premiere']??0+$data_cote2['deuxieme']??0+$data_cote2['examen']??0+$data_cote3['premiere']??0+$data_cote3['deuxieme']??0+$data_cote3['examen']??0;
                
                 ?></td>
              </tr>


                            <?php
                        } $num++; }
                        ?> 
            </tbody>
          </table></center>

          <!--
          <div class="flex-table">
            <div class="flex-column"></div>
            <div class="flex-column">
              <table class="table-subtotal">
                <tbody>
                  <tr>
                    <td>Subtotal</td>
                    <td>Rp.80.000</td>
                  </tr>
                  <tr>
                    <td>PPN 10%</td>
                    <td>Rp.5.000</td>
                  </tr>
                  <tr>
                    <td>Credit</td>
                    <td>Rp.0</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>-->
          <!-- invoice total  
          <div class="invoice-total-amount">
            <p>Total : Rp.80.000</p>
          </div>
        </div>
         invoice footer -->
<!--
        <div class="invoice-footer">
          <center>
    <p>Moi – Informatique − Développement WEB | <a href="http://joseroux.com">joseroux.com</a></p>
    <p>1777 some street in the woods, Wentworth-Nord, Qc, J0T 1Y0 | Tél. 450-555-1000 | <a href="mailto:mail@me.com">mail@me.com</a></p></center>
        </div>
-->
        <footer>

  </footer>
      </div>
    </section>
<!--
    <div class="copyright">
      <p>Created by ❤ Mohammad Sahrullah</p>
    </div>
-->
  </body>
</html>
