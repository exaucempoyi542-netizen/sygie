<?php


          $req_palmares_eleve=$con->query("SELECT * FROM eleve WHERE annee='$annee_encours' AND cycle='$cycle' AND options='$options' AND section='$section' AND classe='$classe' AND ecole='$id_ecole' ORDER BY nom ASC");
          $premiere_palmares=0;
          $deuxieme_palmares=0;
          $troisieme_palmares=0;
          $req_delete_palmares=$con->query("TRUNCATE TABLE palmares");
          while ($data_palmares_eleve=$req_palmares_eleve->fetch_assoc()) {
            # code...
             $p1_palmares=0; $p2_palmares=0;$p3_palmares=0;$p4_palmares=0;$p5_palmares=0;$p6_palmares=0;$p7_palmares=0;
                          $ex1_palmares=0;$ex2_palmares=0;$ex3_palmares=0;
                          $id_eleve_palmares=addslashes($data_palmares_eleve['id']??"");

                          $req_cote1_palmares=$con->query("SELECT * FROM premier_trimestre WHERE  eleve='$id_eleve_palmares' AND annee='$annee_encours' AND ecole='$id_ecole'");
                          while ($data_cote1_palmares=$req_cote1_palmares->fetch_assoc()) {
                          	# code...
                          	  if (isset($data_cote1_palmares['premiere'])) {
                            // code...
                          $p1_palmares=$p1_palmares+(int)$data_cote1_palmares['premiere']??0;
                          $p2_palmares=$p2_palmares+(int)$data_cote1_palmares['deuxieme']??0;
                          $ex1_palmares=$ex1_palmares+(int)$data_cote1_palmares['examen']??0;
                          }

                          }

                          
                        
                         
                          $premiere_palmares=$p1_palmares+$p2_palmares+$ex1_palmares;

                           $req_cote2_palmares=$con->query("SELECT * FROM deuxieme_trimestre WHERE eleve='$id_eleve_palmares' AND annee='$annee_encours' AND ecole='$id_ecole'");
                           while ($data_cote2_palmares=$req_cote2_palmares->fetch_assoc()) {
                           	# code...
                           	if (isset($data_cote2_palmares['premiere'])) {
                            // code...
                          $p3_palmares=$p3_palmares+(int)$data_cote2_palmares['premiere']??0;
                          $p4_palmares=$p4_palmares+(int)$data_cote2_palmares['deuxieme']??0;
                          $ex2_palmares=$ex2_palmares+(int)$data_cote2_palmares['examen']??0;
                          }

                           }
                          
                          

                          
                          $deuxieme_palmares=$p3_palmares+$p4_palmares+$ex2_palmares;

                           $req_cote3_palmares=$con->query("SELECT * FROM troisieme_trimestre WHERE eleve='$id_eleve_palmares' AND annee='$annee_encours' AND ecole='$id_ecole'");
                           while ($data_cote3_palmares=$req_cote3_palmares->fetch_assoc()) {
                           	# code...
                           	if (isset($data_cote3_palmares['premiere'])) {
                            // code...
                          $p5_palmares=$p5_palmares+(int)$data_cote3_palmares['premiere']??0;
                          $p6_palmares=$p6_palmares+(int)$data_cote3_palmares['deuxieme']??0;
                          $ex3_palmares=$ex3_palmares+(int)$data_cote3_palmares['examen']??0;
                          }

                           }
                         
                          
                          
                          $troisieme_palmares=$p5_palmares+$p5_palmares+$ex3_palmares;
                          $tt_palmares=$premiere_palmares+$deuxieme_palmares+$troisieme_palmares;

                          
                          $req_insert_palmares=$con->query("INSERT INTO palmares(eleve, p1,p2,ex1,p3,p4,ex2,p5,p6,ex3,tt,cycle,section,classe,ecole,options) VALUES('$id_eleve_palmares','$p1_palmares','$p2_palmares','$ex1_palmares','$p3_palmares','$p4_palmares','$ex2_palmares','$p5_palmares','$p6_palmares','$ex3_palmares','$tt_palmares','$cycle','$section','$classe','$id_ecole','$options')");
          }

  ?>