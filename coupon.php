<?php 
/*require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;
ob_start();*/
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Déliberation périodique</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
   <style>

    /* Preloader full screen */
    #preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: #ffffff;
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
}

.spinner-border {
      width: 3rem;
      height: 3rem;
}

.preloader-text {
      margin-top: 1rem;
      font-weight: bold;
      color: #0d6efd;
      font-size: 1.2rem;
}

    body.loaded #preloader {
      display: none;

}
h5{
	font-size: 14px;
	font-weight: bold;
}
td,th{
	font-size: 11px;
	font-weight: bold;
	}
  </style>

</head>
<body>
	<?php
require 'base.php';
require 'fonction.php';
$id_eleve=!empty($_GET['id']) ? trim($_GET['id']) : '';
$periode=!empty($_GET['periode']) ? trim($_GET['periode']) : '';
$req=$con->query("SELECT * FROM eleve WHERE id='$id_eleve'");
$data=$req->fetch_assoc();
$nom=utf8_decode($data['nom']);
$post=utf8_decode($data['post']);
$prenom=utf8_decode($data['prenom']);
$sexe=$data['sexe'];
$lienais=$data['lienais'];
$datnais=$data['datnais'];
$cycle=$data['cycle'];
$classe=$data['classe'];
$section=$data['section'];
$options=$data['options'];
$ecole=$data['ecole'];
$dat=$data['dat'];
$annee=$data['annee'];
$statut=$data['statut'];
$categorie=utf8_decode($data['categorie']);
$id_ecole=$ecole;
$req_ecole=$con->query("SELECT * FROM ecole WHERE id='$id_ecole'");
$data_ecole=$req_ecole->fetch_assoc();
$nom_ecole=addslashes($data_ecole['lib']??"");
$regime=addslashes($data_ecole['regime']??"");
$id_sous_prov_ecole=addslashes($data_ecole['sous_prov']??"");
$coor_s_prov=addslashes($data_ecole['coor_sprov']??"Aucune");

$req_sous_proved=$con->query("SELECT * FROM sous_division WHERE lib='$id_sous_prov_ecole'");
$data_s=$req_sous_proved->fetch_assoc();
$id_proved=addslashes($data_s['province']??"");

$req_prov=$con->query("SELECT * FROM provincial WHERE id='$id_proved'");
$data_prov=$req_prov->fetch_assoc();
$lib_prov=addslashes($data_prov['lib']??"");


$req_annee=$con->query("SELECT * FROM annee WHERE ecole='$id_ecole' AND statut='on'");
$data_annee=$req_annee->fetch_assoc();
$annee_encours=addslashes($data_annee['lib']??"");

$req_info=$con->query("SELECT * FROM info_ecole WHERE id='$id_ecole'");
$data_info=$req_info->fetch_assoc();

$ecole_province=addslashes($data_info['province']??"");
$ecole_commune=addslashes($data_info['commune']??"");
$ecole_territoire=addslashes($data_info['territoire']??"");
$ecole_adresse=addslashes($data_info['adresse']??"");
$ecole_quartier=addslashes($data_info['quartier']??"");
$ecole_tel=addslashes($data_info['tel']??"");
$nom_resp=addslashes($data_info['nom']??"");
$ecole_artmin=addslashes($data_info['artmin']??"");
$idsecope=addslashes($data_info['idsecope']??"");



?>

<?php
  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  //require("base.php");
//require("variable_ecole.php");

function getPonderation($id)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM cours WHERE id='$id'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
    return (int)$data['points'];
	}else{
		return 1;
	}
}

function getMyPlace($eleve, $ecole, $classe, $cycle, $section, $option,$table, $colonne)
{
	require 'base.php';
	$req_table_place=$con->query("CREATE TABLE IF NOT EXISTS place(id int(11) not null auto_increment primary key, eleve VARCHAR(255), points VARCHAR(255))");
	$delete=$con->query("TRUNCATE TABLE place");
	$req_eleve=$con->query("SELECT * FROM eleve WHERE ecole='$ecole' AND classe='$classe' AND cycle='$cycle' AND section='$section' AND options='$option'");
	while ($data_eleve=$req_eleve->fetch_assoc()) {
		$id_eleve=$data_eleve['id'];
		$max=0;

		if ($colonne=='trimestre') {


			$req=$con->query("SELECT * FROM premier_trimestre WHERE ecole='$ecole' AND eleve='$id_eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}

		$req=$con->query("SELECT * FROM deuxieme_trimestre WHERE ecole='$ecole' AND eleve='$id_eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}

		$req=$con->query("SELECT * FROM troisieme_trimestre WHERE ecole='$ecole' AND eleve='$id_eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}


		}
		elseif ($colonne=='semestre') {
			
		$req=$con->query("SELECT * FROM premier_semestre WHERE ecole='$ecole' AND eleve='$id_eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}

		$req=$con->query("SELECT * FROM deuxieme_semestre WHERE ecole='$ecole' AND eleve='$id_eleve'");
	while ($data=$req->fetch_assoc()) {
		
		$max=$max+(int)$data['premiere']+(int)$data['deuxieme']+(int)$data['examen'];
	}


		}
		else{
				$req_cote=$con->query("SELECT * FROM $table WHERE eleve='$id_eleve'");
		while ($data_cote=$req_cote->fetch_assoc()) {

			if ($colonne=='all') {
				$max=$max+(int)$data_cote['premiere']+(int)$data_cote['deuxieme']+(int)$data_cote['examen'];
			}else{
				$max=$max+(int)$data_cote[$colonne];
			}
			
		}
		}
	

		$insert=$con->query("INSERT INTO place (eleve, points) VALUES ('$id_eleve', '$max')");
	}


	$req_get=$con->query("SELECT * FROM place ORDER BY points DESC");
	$nbr=0;
	$place=0;
	while ($data_get=$req_get->fetch_assoc()) {
		$nbr++;
		$crt_eleve=$data_get['eleve'];
		if ($eleve==$crt_eleve) {
			$place=$nbr;
		}



	}

	if ($place=='0') {
		return '';
	}else{
		return $place;
	}
}

  $periode_x=getP($periode);
$tb=getTrimestrex($periode, $cycle);


  ?>
 





  
 <div style="border: 1px solid black; padding: 2px;" >
  <div class="d-flex mt-4">
  	
  	
  <div style="margin-left:5%;">
  <h5 style="padding-left: 3px;">Nom: <?php echo strtoupper($nom); ?></h5>
  <h5 style="padding-left: 3px;">Post-nom: <?php echo strtoupper($post); ?></h5>
   <h5 style="padding-left: 3px;">Prénom: <?php echo strtoupper($prenom); ?></h5>
   <h5 style="padding-left: 3px;">Classe: <?php echo strtoupper(utf8_decode($classe)); ?> <?php echo strtoupper(utf8_decode($cycle)); ?> <?php 
   if ($options!="Aucune") {
   	echo strtoupper(utf8_decode($options));
   }
    ?></h5>
</div>

<div style="margin-left:50%;">
	 <h5 style="padding-left: 3px;"><?php echo strtoupper(utf8_decode($nom_ecole)); ?></h5>
	 <h5 style="padding-left: 3px;"><?php echo strtoupper(utf8_decode($ecole_artmin)); ?></h5>
	 <h5 style="padding-left: 3px;"><?php echo strtoupper(utf8_decode($ecole_adresse)); ?></h5>
</div>

</div>


  <h4 class="text-center mt-3">Déliberation périodique <?php //echo strtoupper(getTrimestre($periode, $cycle)) ; ?> <?php echo strtoupper(getPeriodeLib($periode)) ; ?></h4>


  <div style="overflow-x:auto;" class="w-100">

 
      
<table class="table table-striped table-bordered table-hover align-middle mt-4">
                    <thead>
                      <tr>
                        <th scope="col">Sous domaine</th>
                        <?php $req_sd=$con->query("SELECT DISTINCT sousdomaine FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                        while ($sd=$req_sd->fetch_assoc()) {
                         $lib_sd=$sd['sousdomaine'];
                         $req_cforsd=$con->query("SELECT * FROM cours WHERE sousdomaine='$lib_sd' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                         $numc=0;
                         while ($cforsd=$req_cforsd->fetch_assoc()) {
                           $numc++;
                         }
                         if ($numc=="0") {
                          $numc="";
                         }
                       
                         ?>
                        <th colspan="<?php echo $numc;?>" scope="col"><?php
                        if ($sd['sousdomaine']=="Aucun") {
                          // code...
                        }else{



                         echo getLib($sd['sousdomaine'],"cours_sousdomaine");} ?>  </th>
                        
<?php  } ?>
                        <th scope="col"></th> 
                        <th scope="col"></th> 
                        <th scope="col"></th> 
                        <th scope="col"></th> 
                      </tr>
                    </thead>
                    <tbody>
                     
                       <tr>
                        
                        <td>Cours</td>
                           <?php $req_sd=$con->query("SELECT DISTINCT sousdomaine FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                        while ($sd=$req_sd->fetch_assoc()) {
                         $lib_sd=$sd['sousdomaine'];
                         $req_cforsd=$con->query("SELECT * FROM cours WHERE sousdomaine='$lib_sd' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                         
                         while ($cforsd=$req_cforsd->fetch_assoc()) {
                           
                           ?>

                           <td style="transform: rotate(180deg); writing-mode: vertical-rl; text-align: center;" scope="col"><?php echo utf8_decode($cforsd['lib']); ?>  </td>
                           <?php
                         }
                         
                       
                         ?>
                        
                        
<?php  } ?>
                      
                     <td style="transform: rotate(180deg); writing-mode: vertical-rl; text-align: center;"><strong> TOTAL</strong></td> 
                       <td style="transform: rotate(180deg); writing-mode: vertical-rl; text-align: center;"><strong> POURCENTAGE</strong></td> 
                         <td style="transform: rotate(180deg); writing-mode: vertical-rl; text-align: center;"><strong> PLACE</strong></td> 
                           <td style="transform: rotate(180deg); writing-mode: vertical-rl; text-align: center;"><strong> MENTION</strong></td>   

                      </tr>


                      <tr>
                        
                        <td >Max</td>
                           <?php $req_sd=$con->query("SELECT DISTINCT sousdomaine FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                        while ($sd=$req_sd->fetch_assoc()) {
                         $lib_sd=$sd['sousdomaine'];
                         $req_cforsd=$con->query("SELECT * FROM cours WHERE sousdomaine='$lib_sd' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                         
                         while ($cforsd=$req_cforsd->fetch_assoc()) {
                           
                           ?>

                           <td class="text-center" scope="col"><?php echo utf8_decode($cforsd['points']); ?>  </td>
                           <?php
                         }
                         
                       
                         ?>
                        
                        
<?php  } ?>
                      
                        
 <td></td> 
                       <td></td>
                         <td></td>
                           <td></td> 
                      </tr>


<?php $req_eleve=$con->query("SELECT * FROM eleve WHERE id='$id_eleve'");
while ($eleve=$req_eleve->fetch_assoc()) {
  $total=0;
  $ponderation=0;

 ?>
                       <tr>
                        
                        <td ></td>
                           <?php $req_sd=$con->query("SELECT DISTINCT sousdomaine FROM cours WHERE classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                        while ($sd=$req_sd->fetch_assoc()) {
                         $lib_sd=$sd['sousdomaine'];
                         $req_cforsd=$con->query("SELECT * FROM cours WHERE sousdomaine='$lib_sd' AND classe='$classe' AND section='$section' AND cycle='$cycle' AND options='$options' AND ecole='$id_ecole'");
                         
                         while ($cforsd=$req_cforsd->fetch_assoc()) {
                           $id_cours=$cforsd['id'];
                           ?>

                        
                         <td class="text-center" scope="col">
                         
                           <?php echo getPointObtenu($eleve["id"], $id_cours, $periode_x, $tb);?> </td>
                           <?php
                           $total=$total+(int)getPointObtenu($eleve["id"], $id_cours, $periode_x, $tb);
                           $ponderation=$ponderation+getPonderation($id_cours);
                         }
                         
                       
                         ?>
                        
                        
<?php  } ?>
                      
                        
 <td><strong><?php echo $total; ?>/<?php echo $ponderation; ?></strong></td> 
  <td><strong> <?php echo round($total*100/$ponderation,1) ; ?>%</strong></td>
                         <td><?php echo getMyPlace($id_eleve, $id_ecole, $classe, $cycle, $section, $options,$tb, $periode_x); ?></td>
                           <td></td> 
                      </tr>
                     
                   <?php } ?>  
                    </tbody>
                  </table>


</div>
    

</div>








 
  <!--<footer class="bg-dark text-white text-center py-3">
    &copy; <?php echo date("Y"); ?> SYGIE. Tous droits réservés.
  </footer>-->

  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
 <script>
    // Attendre que tout soit chargé
    window.addEventListener("load", function () {
      window.print();
});
  </script>
</body>
</html>
<?php
/*$html=ob_get_clean();
$options=new Options();
$options->set('defaultFont', 'Arial');
$dompdf= new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("palmares.pdf", ["Attachment" => false]);
*/

 ?>

