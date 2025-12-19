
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
$id_aff=addslashes($_SESSION['username']);
$eleve=!empty($_GET['eleve']) ? trim($_GET['eleve']) : '';
$req_eleve=$con->query("SELECT * FROM eleve  WHERE id='$eleve'");
$data_eleve=$req_eleve->fetch_assoc();

$classe=$data_eleve['classe'];
$cycle=$data_eleve['cycle'];
$section=$data_eleve['section'];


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
          <p><b>Nom</b> : 

          <?php
          $nbr_eleve=0;
          $req_nbr=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND cycle='$cycle' AND section='$section' AND classe='$classe' ORDER BY nom ASC");
          while ($data_nbr=$req_nbr->fetch_assoc()) {
            # code...
            $nbr_eleve++;
          }

         /* $req_eleve=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND cycle='$cycle' AND section='$section' AND classe='$classe' ORDER BY nom ASC");
                $data_eleve=$req_eleve->fetch_assoc();*/
           echo $data_eleve['nom'];?> </p>
          <p><b>Post-Nom </b>: <?php echo $data_eleve['post'];?></p>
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




            $req_titulaire=$con->query("SELECT * FROM titulaire WHERE classe='$classe' AND ecole='$id_ecole'");
            $data_titulaire=$req_titulaire->fetch_assoc();
            $id_titulaire=$data_titulaire['enseignant']??"";
             ?></p>
            <p>Titulaire de la classe<br>
              <?php 
            $req_titulaire_classe=$con->query("SELECT * FROM enseignant WHERE id='$id_titulaire'");
            $data_titulaire_classe=$req_titulaire_classe->fetch_assoc();
            echo $data_titulaire_classe['nom']??" ";
          ?></p>
            <p><?php echo $data_titulaire_classe['post']??"";?></p>
            
          </div>
        </div>
        <!-- invoice body-->
       <center> <h4>GRILLE DES COTES  <?php echo $data_eleve['nom'];?> <?php echo $data_eleve['post'];?> <?php echo $data_eleve['prenom'];?></h4></center>
        <div class="invoice-body">
          <center>
          <table class="table">
            <thead>
              
                <?php


                            $t_p1=0;
                           $t_p2=0;
                            $t_t1_ex=0;
                            $t_p3=0;
                             $t_p4=0;
                             $t_t2_ex=0;
                              $t_p5=0;
                               $t_p6=0;
                               $t_t3_ex=0;
                                $t_tt=0;

                
                $max_p1=0;
                           $max_p2=0;
                            $max_t1_ex=0;
                            $max_p3=0;
                             $max_p4=0;
                             $max_t2_ex=0;
                              $max_p5=0;
                               $max_p6=0;
                               $max_t3_ex=0;
                                $max_tt=0;
                $total=0;
      

                 $trimestre="";
                $req_cycle=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole' AND lib='$cycle'");
$data_cycle=$req_cycle->fetch_assoc();
$trimestre=$data_cycle['trimestre'];
                ?>
                <?php 
                        if ($trimestre=="trimestre") {
                          
                                
                          // code...
                          ?>
                <tr>
                
                <th>Cours</th>
                <th>1 P.</th>
                <th>2 P.</th>
                <th>Exam.</th>
                <th>Total.</th>
                <th>3 P.</th>
                <th>4 P.</th>
                <th>Exam.</th>
                <th>Total.</th>
                <th>5 P.</th>
                <th>6 P.</th>
                <th>Exam.</th>
                <th>Total.</th>
                <th>Total Gen.</th>
              </tr>


                          <?php
                          
                        }else{
                          ?>
                          <tr>
                
                <th>Cours</th>
                <th>1 P.</th>
                <th>2 P.</th>
                <th>Exam.</th>
                <th>Total.</th>
                <th>3 P.</th>
                <th>4 P.</th>
                <th>Exam.</th>
                <th>Total</th>
                <th>Total Gen.</th>
              </tr>
             


                          <?php
                        }
                        ?> 
                
            </thead>
            <tbody>
               <?php
               require("palmares_generateur.php");
              


               $num=1;
                $trimestre="";
                $req_cycle=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole' AND lib='$cycle'");
$data_cycle=$req_cycle->fetch_assoc();
$trimestre=$data_cycle['trimestre'];

$req_cours=$con->query("SELECT * FROM cours WHERE cycle='$cycle' AND section='$section' AND classe='$classe' ORDER BY lib ASC");
                        while ($data_cours=$req_cours->fetch_assoc()) {
                          // code...


                          $max_p1=$max_p1+$data_cours['points'];
                           $max_p2=$max_p2+$data_cours['points'];
                            $max_t1_ex=$max_t1_ex+$data_cours['points']*2;
                            $premier_t1_ex=$max_t1_ex+$data_cours['points']*2;
                            $totalg1=$max_p1+$max_p2+$max_t1_ex;
                            $max_p3=$max_p3+$data_cours['points'];
                             $max_p4=$max_p4+$data_cours['points'];
                             $max_t2_ex=$max_t2_ex+$data_cours['points']*2;
                             $totalg2=$max_p3+$max_p4+$max_t2_ex;
                              $max_p5=$max_p5+$data_cours['points'];
                               $max_p6=$max_p6+$data_cours['points'];
                               $max_t3_ex=$max_t3_ex+$data_cours['points']*2;
                               $totalg3=$max_p5+$max_p6+$max_t3_ex;
                                $max_tt=$max_t3_ex*3*2;



                        $cours=$data_cours['id'];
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

                          $t_p1=$t_p1+$p1;
                           $t_p2=$t_p2+$p2;
                            $t_t1_ex=$t_t1_ex+$ex1;
                            $tt1=$t_p1+$t_p2+$t_t1_ex;
                            $t_p3=$t_p3+$p3;
                             $t_p4=$t_p4+$p4;
                             $t_t2_ex=$t_t2_ex+$ex2;
                             $tt2=$t_p3+$t_p4+$t_t2_ex;
                              $t_p5=$t_p5+$p5;
                               $t_p6=$t_p6+$p6;
                               $t_t3_ex=$t_t3_ex+$ex3;
                               $tt3=$t_p5+$t_p6+$t_t3_ex;
                                $t_tt=$t_tt+$premiere+$deuxieme+$troisieme;


               $place_p1=0;
               $nbr_p1=0;
               $req_palm_p1=$con->query("SELECT * FROM palmares ORDER BY p1 DESC");
               while ($data_palm_p1=$req_palm_p1->fetch_assoc()) {
                 # code...
                $nbr_p1++;
                if ($data_palm_p1['eleve']==$id_eleve) {
                  # code...
                  $place_p1=$nbr_p1;
                }

               }


               $place_p2=0;
               $nbr_p2=0;
               $req_palm_p2=$con->query("SELECT * FROM palmares ORDER BY p2 DESC");
               while ($data_palm_p2=$req_palm_p2->fetch_assoc()) {
                 # code...
                $nbr_p2++;
                if ($data_palm_p2['eleve']==$id_eleve) {
                  # code...
                  $place_p2=$nbr_p2;
                }

               }



                $place_p3=0;
               $nbr_p3=0;
               $req_palm_p3=$con->query("SELECT * FROM palmares ORDER BY p3 DESC");
               while ($data_palm_p3=$req_palm_p3->fetch_assoc()) {
                 # code...
                $nbr_p3++;
                if ($data_palm_p3['eleve']==$id_eleve) {
                  # code...
                  $place_p3=$nbr_p3;
                }

               }


               $place_p4=0;
               $nbr_p4=0;
               $req_palm_p4=$con->query("SELECT * FROM palmares ORDER BY p4 DESC");
               while ($data_palm_p4=$req_palm_p4->fetch_assoc()) {
                 # code...
                $nbr_p4++;
                if ($data_palm_p4['eleve']==$id_eleve) {
                  # code...
                  $place_p4=$nbr_p4;
                }

               }

               $place_p5=0;
               $nbr_p5=0;
               $req_palm_p5=$con->query("SELECT * FROM palmares ORDER BY p5 DESC");
               while ($data_palm_p5=$req_palm_p5->fetch_assoc()) {
                 # code...
                $nbr_p5++;
                if ($data_palm_p5['eleve']==$id_eleve) {
                  # code...
                  $place_p5=$nbr_p5;
                }

               }








               $place_p6=0;
               $nbr_p6=0;
               $req_palm_p6=$con->query("SELECT * FROM palmares ORDER BY p6 DESC");
               while ($data_palm_p6=$req_palm_p6->fetch_assoc()) {
                 # code...
                $nbr_p6++;
                if ($data_palm_p6['eleve']==$id_eleve) {
                  # code...
                  $place_p6=$nbr_p6;
                }

               }

               $place_ex1=0;
               $nbr_ex1=0;
               $req_palm_ex1=$con->query("SELECT * FROM palmares ORDER BY ex1 DESC");
               while ($data_palm_ex1=$req_palm_ex1->fetch_assoc()) {
                 # code...
                $nbr_ex1++;
                if ($data_palm_ex1['eleve']==$id_eleve) {
                  # code...
                  $place_ex1=$nbr_ex1;
                }

               }

               $place_ex2=0;
               $nbr_ex2=0;
               $req_palm_ex2=$con->query("SELECT * FROM palmares ORDER BY ex2 DESC");
               while ($data_palm_ex2=$req_palm_ex2->fetch_assoc()) {
                 # code...
                $nbr_ex2++;
                if ($data_palm_ex2['eleve']==$id_eleve) {
                  # code...
                  $place_ex2=$nbr_ex2;
                }

               }

                $place_ex3=0;
               $nbr_ex3=0;
               $req_palm_ex3=$con->query("SELECT * FROM palmares ORDER BY ex3 DESC");
               while ($data_palm_ex3=$req_palm_ex3->fetch_assoc()) {
                 # code...
                $nbr_ex3++;
                if ($data_palm_ex3['eleve']==$id_eleve) {
                  # code...
                  $place_ex3=$nbr_ex3;
                }

               }

                $place_tt=0;
               $nbr_tt=0;
               $req_palm_tt=$con->query("SELECT * FROM palmares ORDER BY tt DESC");
               while ($data_palm_tt=$req_palm_tt->fetch_assoc()) {
                 # code...
                $nbr_tt++;
                if ($data_palm_tt['eleve']==$id_eleve) {
                  # code...
                  $place_tt=$nbr_tt;
                }

               }





                ?>


                <?php 
                        if ($trimestre=="trimestre") {
                          // code...
                          ?>

              <tr>
                
                <td>Maxima.</td>
                <td><?php echo $data_cours['points'];?></td>
                <td><?php echo $data_cours['points'];?></td>
                <td><?php echo $data_cours['points']*2;?></td>
                <td><?php echo $data_cours['points']*4;?></td>
                <td><?php echo $data_cours['points'];?></td>
                <td><?php echo $data_cours['points'];?></td>
                <td><?php echo $data_cours['points']*2;?></td>
                <td><?php echo $data_cours['points']*4;?></td>
                <td><?php echo $data_cours['points'];?></td>
                <td><?php echo $data_cours['points'];?></td>
                <td><?php echo $data_cours['points']*2;?></td>
                <td><?php echo $data_cours['points']*4;?></td>
                <td><?php
                $ponderation=$data_cours['points'];
                $periode=$data_cours['points']*6;
                $examen=$ponderation*2*3;
                 echo $periode+$examen;?></td>
              </tr>
              <tr>
                
                <td><?php echo $data_cours['lib']??"";?> </td>
                <td><?php echo $data_cote1['premiere']??"";?></td>
                <td><?php echo $data_cote1['deuxieme']??"";?></td>
                <td><?php echo $data_cote1['examen']??"";?></td>
                <td><?php echo $premiere??""; ?></td>
                <td><?php echo $data_cote2['premiere']??"";?></td>
                <td><?php echo $data_cote2['deuxieme']??"";?></td>
                <td><?php echo $data_cote2['examen']??"";?></td>
                <td><?php echo $deuxieme??""; ?></td>
                <td><?php echo $data_cote3['premiere']??"";?></td>
                <td><?php echo $data_cote3['deuxieme']??"";?></td>
                <td><?php echo $data_cote3['examen']??"";?></td>
                <td><?php echo $troisieme??""; ?></td>
                <td><?php 

                 
                 $total=$premiere+$deuxieme+$troisieme;
                 echo $total;
                //$data_cote2['premiere']??0+$data_cote2['deuxieme']??0+$data_cote2['examen']??0+$data_cote3['premiere']??0+$data_cote3['deuxieme']??0+$data_cote3['examen']??0;
                
                 ?></td>
              </tr>
 <?php
                          
                        } else  {
                         
                      
                          // code...
                        
                          ?>
                             <tr>
                
                <th>Max.</th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points']*2;?></th>

                <th><?php echo $data_cours['points']*4;?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points'];?></th>
                <th><?php echo $data_cours['points']*2;?></th>
                <th><?php echo $data_cours['points']*4;?></th>
                
                <th><?php
                $ponderation=$data_cours['points'];
                $periode=$data_cours['points']*4;
                $examen=$ponderation*2*2;
                 echo $periode+$examen;?></th>
              </tr>

                           <tr>
               
                <td><?php echo $data_cours['lib']??"";?> </td>
                <td><?php echo $data_cote1['premiere']??"";?></td>
                <td><?php echo $data_cote1['deuxieme']??"";?></td>
                <td><?php echo $data_cote1['examen']??"";?></td>
                <td><?php echo $premiere??""; ?></td>
                <td><?php echo $data_cote2['premiere']??"";?></td>
                <td><?php echo $data_cote2['deuxieme']??"";?></td>
                <td><?php echo $data_cote2['examen']??"";?></td>
                <td><?php echo $deuxieme??""; ?></td>
                <td><?php 

                 
                 $total=$premiere+$deuxieme;
                 echo $total;
                //$data_cote2['premiere']??0+$data_cote2['deuxieme']??0+$data_cote2['examen']??0+$data_cote3['premiere']??0+$data_cote3['deuxieme']??0+$data_cote3['examen']??0;
                
                 ?></td>
              </tr>


                            <?php
                        } $num++; }
                        ?> 





 <?php 
                        if ($trimestre=="trimestre") {
                          // code...
                          
                          ?>
                  <tr>
               
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
              </tr>
            <tr>
               
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
              </tr>
                           <tr>
               
                <td style="color:black;">Maxima gen.</td>
                <td><?php echo $max_p1;?></td>
                <td><?php echo $max_p2;?></td>
                <td><?php echo $max_t1_ex;?></td>
                <td><?php echo $totalg1;?></td>
                <td><?php echo $max_p3;?></td>
                <td><?php echo $max_p4;?></td>
                <td><?php echo $max_t2_ex;?></td>
                <td><?php echo $totalg2;?></td>
                <td><?php echo $max_p5;?></td>
                <td><?php echo $max_p6;?></td>
                <td><?php echo $max_t3_ex;?></td>
                <td><?php echo $totalg3;?></td>
                <td><?php echo $max_tt;?></td>
                
              </tr>
               <tr>
               
                <td>TOTAUX</td>
                <td><?php echo $t_p1;?></td>
                <td><?php echo $t_p2;?></td>
                <td><?php echo $t_t1_ex;?></td>
                <td><?php echo $tt1;?></td>

                <td><?php echo $t_p3;?></td>
                <td><?php echo $t_p4;?></td>
                <td><?php echo $t_t2_ex;?></td>
                <td><?php echo $tt2;?></td>
                <td><?php echo $t_p5;?></td>
                <td><?php echo $t_p6;?></td>
                <td><?php echo $t_t3_ex;?></td>
                <td><?php echo $tt3;?></td>
                <td><?php echo $t_tt;?></td>
                
              </tr>
               <tr>
               
                <td>Pourcentage</td>
                <td><?php 

                echo round($t_p1*100/$max_p1, 1);?> %</td>
                <td><?php 

                echo round($t_p2*100/$max_p2, 1);?> %</td>
                <td><?php 

                echo round($t_t1_ex*100/$max_t1_ex, 1);?> %</td>
                <td><?php 

                  echo round($tt1*100/$totalg1, 1);?> %</td>

                <td><?php 

                echo round($t_p3*100/$max_p3, 1);?> %</td>
               <td><?php 

                echo round($t_p4*100/$max_p4, 1);?> %</td>
                <td><?php 

                echo round($t_t2_ex*100/$max_t2_ex, 1);?> %</td>
                <td><?php 

                echo round($tt2*100/$totalg2, 1);?> %</td>

                <td><?php 

                echo round($t_p5*100/$max_p5, 1);?> %</td>
                 <td><?php 

                echo round($t_p6*100/$max_p6, 1);?> %</td>
                <td><?php 

                echo round($t_t3_ex*100/$max_t3_ex, 1);?> %</td>
                <td><?php 

              echo round($tt3*100/$totalg3, 1);?> %</td>

                <td><?php 

                echo round($t_tt*100/$max_tt, 1);?> %</td>
                
              </tr>
               <tr>
              
                <td>Place/NBR d^élèves</td>
                <td><?php echo $place_p1;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_p2;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_ex1;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_ex1;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_p3;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_p4;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_ex2;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_ex1;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_p5;?> / <?php echo $nbr_eleve;?></td>
                 <td><?php echo $place_p6;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_ex3;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_ex1;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_tt;?> / <?php echo $nbr_eleve;?></td>
                
              </tr>
               <tr>
               
                <td>Application</td>
                <td></td>
                <td></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                <td></td>
                <td></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                <td></td>
                 <td></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                
              </tr>
               <tr>
               
                <td>Conduite</td>
                <td></td>
                <td></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                <td></td>
                <td></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                <td></td>
                 <td></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                
              </tr>
               <tr>
              
                <td>Signature du resposable</td>
                <td colspan="3"></td>
                <td colspan="3"></td>
                <td colspan="3"></td>
                <td colspan="3"></td>
                <td style="background:black;"></td>
              </tr>


                            <?php
                        }
                        ?> 







  <?php 
                        if ($trimestre=="semestre") {
                          // code...
                          
                          ?>
                             <tr>
               
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
              </tr>
            <tr>
               
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
              </tr>
                           <tr>
               
                <td>Maxima generaux.</td>
                <td><?php echo $max_p1;?></td>
                <td><?php echo $max_p2;?></td>
                <td><?php echo $max_t1_ex;?></td>
                <td><?php echo $totalg1;?></td>
                <td><?php echo $max_p3;?></td>
                <td><?php echo $max_p4;?></td>
                <td><?php echo $max_t2_ex;?></td>
                <td><?php echo $totalg2;?></td>
                <td><?php echo $max_tt;?></td>
                
              </tr>
               <tr>
               
                <td>TOTAUX</td>
                <td><?php echo $t_p1;?></td>
                <td><?php echo $t_p2;?></td>
                <td><?php echo $t_t1_ex;?></td>
                <td><?php echo $tt1;?></td>
                <td><?php echo $t_p3;?></td>
                <td><?php echo $t_p4;?></td>
                <td><?php echo $t_t2_ex;?></td>
                <td><?php echo $tt2;?></td>
                <td><?php echo $t_tt;?></td>
                
              </tr>
               <tr>
               
                <td>Pourcentage</td>
                <td><?php 

                echo round($t_p1*100/$max_p1, 1);?> %</td>
                <td><?php 

                echo round($t_p2*100/$max_p2, 1);?> %</td>
                <td><?php 

                echo round($t_t1_ex*100/$max_t1_ex, 1);?> %</td> 
                <td><?php 

                echo round($tt1*100/$totalg1, 1);?> %</td>

                <td><?php 

                echo round($t_p3*100/$max_p3, 1);?> %</td>
               <td><?php 

                echo round($t_p4*100/$max_p4, 1);?> %</td>
                <td><?php 

                echo round($t_t2_ex*100/$max_t2_ex, 1);?> %</td>

<td><?php 

echo round($tt2*100/$totalg2, 1);?> %</td>
                <td><?php 

                echo round($t_tt*100/$max_tt, 1);?> %</td>
                
              </tr>
               <tr>
              
                <td>Place/NBR d^élèves</td>
                <td><?php echo $place_p1;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_p2;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_ex1;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_p3;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_p4;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_ex2;?> / <?php echo $nbr_eleve;?></td>
                <td><?php echo $place_tt;?> / <?php echo $nbr_eleve;?></td>
                
              </tr>
               <tr>
               
                <td>Application</td>
                <td></td>
                <td></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                <td></td>
                <td></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                
              </tr>
               <tr>
               
                <td>Conduite</td>
                <td></td>
                <td></td>
                <td style="background:black;"></td>
                 <td style="background:black;"></td>
                <td></td>
                <td></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                <td style="background:black;"></td>
                
              </tr>
               <tr>
              
                <td>Signature du resposable</td>
                <td colspan="3"></td>
                <td colspan="3"></td>
                <td colspan="3"></td>
                <td style="background:black;"></td>
              </tr>


                            <?php
                        }
                        ?> 



















            </tbody>
          </table></center>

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
            <p> <?php echo $agent." ".$postnom." ".$prenom;?><br> <?php echo $tache?></p>
			          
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
