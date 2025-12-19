<?php
function getTotalFrais($ecole, $classe, $section, $options, $cycle, $categorie)
{
	require 'base.php';
	$cat=addslashes($categorie);
	$req=$con->query("SELECT * FROM frais WHERE ecole='$ecole' AND cycle='$cycle' AND classe='$classe'  AND section='$section' AND categorie='$cat'  ");
	$data=$req->fetch_assoc();
	$premiere=$data['premiere']??0;
	$deuxieme=$data['deuxieme']??0;
	$troisieme=$data['troisieme']??0;

	return $premiere+$deuxieme+$troisieme;
}
function getTotalPaye($eleve)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM recu WHERE matricule='$eleve'");
	$total=0;
	while ($data=$req->fetch_assoc()) {
		$total=(int)$data['montantpercu'];
	}
	return round($total,2);
}
function _frais($categorie, $annee, $classe, $section, $cycle,$ecole, $tranche)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM  frais WHERE ecole='$ecole' AND cycle='$cycle' AND classe='$classe' AND section='$section' AND categorie='$categorie'");
	$data=$req->fetch_assoc();
	$montant=$data[$tranche]??" ";
	$devise=$data['devise']??" ";
	//return $data[$tranche]??" ".$tranche['devise']??" ";
	return $montant." ".$devise;
}
function getP($lib)
{
	if ($lib=="p1") {
		return "premiere";
	}
	if ($lib=="p2") {
		return "deuxieme";
	}
	if ($lib=="trim1") {
		return "examen";
	}

	if ($lib=="p3") {
		return "premiere";
	}
	if ($lib=="p4") {
		return "deuxieme";
	}
	if ($lib=="trim2") {
		return "examen";
	}
	if ($lib=="p5") {
		return "premiere";
	}
	if ($lib=="p6") {
		return "deuxieme";
	}

	if ($lib=="trim3") {
		return "examen";
	}

}
function getPointObtenu($eleve, $cours, $periode, $table)
{
	require 'base.php';

	$req=$con->query("SELECT * FROM $table WHERE eleve='$eleve' AND cours='$cours'");
	$data=$req->fetch_assoc();
	return $data[$periode]??"";
}
function getTrimestrex($lib, $cycle)
{
	if ($lib=="p1" && $cycle=="HUMANITE") {
		return "premier_semestre";
	}
	elseif ($lib=="p1" && $cycle=="EDUCATION DE BASE") {
		return "premier_semestre";
	}else{
		return "premier_trimestre";
	}




if ($lib=="p2" && $cycle=="HUMANITE") {
		return "premier_semestre";
	}
	elseif ($lib=="p2" && $cycle=="EDUCATION DE BASE") {
		return "premier_semestre";
	}else{
		return "premier_trimestre";
	}


	if ($lib=="trim1" && $cycle=="HUMANITE") {
		return "premier_semestre";
	}
	elseif ($lib=="trim1" && $cycle=="EDUCATION DE BASE") {
		return "premier_semestre";
	}else{
		return "premier_trimestre";
	}




		if ($lib=="p3" && $cycle=="HUMANITE") {
		return "deuxieme_semestre";
	}
	elseif ($lib=="p3" && $cycle=="EDUCATION DE BASE") {
		return "deuxieme_semestre";
	}else{
		return "deuxieme_trimestre";
	}

		if ($lib=="p4" && $cycle=="HUMANITE") {
		return "deuxieme_semestre";
	}
	elseif ($lib=="p4" && $cycle=="EDUCATION DE BASE") {
		return "deuxieme_semestre";
	}else{
		return "deuxieme_trimestre";
	}


	if ($lib=="trim2" && $cycle=="HUMANITE") {
		return "deuxieme_semestre";
	}
	elseif ($lib=="trim2" && $cycle=="EDUCATION DE BASE") {
		return "deuxieme_semestre";
	}else{
		return "deuxieme_trimestre";
	}



	if ($lib=="p5") {
		return "troisieme_trimestre";
	}
	if ($lib=="p6") {
		return "troisieme_trimestre";
	}

	if ($lib=="trim3") {
		return "troisieme_trimestre";
	}

}
function getPeriodeLib($lib)
{
	if ($lib=="p1") {
		return "1ère période";
	}
	if ($lib=="p2") {
		return "2ième période";
	}
	if ($lib=="trim1") {
		return "1ère trimestre/ semestre";
	}

	if ($lib=="p3") {
		return "3ième période";
	}
	if ($lib=="p4") {
		return "4ième période";
	}
	if ($lib=="trim2") {
		return "2ième trimestre/ semestre";
	}
	if ($lib=="p5") {
		return "5ième période";
	}
	if ($lib=="p6") {
		return "6ième période";
	}

	if ($lib=="trim3") {
		return "3ième trimestre";
	}
	if ($lib=="Pré-bulletin") {
		return "Pré-bulletin";
	}

	
}

function lettresAleatoires() {
    $alphabet = range('A', 'Z'); // Alphabet français sans accents
    $lettres = '';

    for ($i = 0; $i < 3; $i++) {
        $lettres.= $alphabet[array_rand($alphabet)];
}

    return $lettres;
}
function getDirection($id)
{
	require 'base.php';
	$req=$con->query("SELECT DISTINCT cycle FROM affectation WHERE enseignant='$id'");
	$data=$req->fetch_assoc();

	if (isset($data['cycle'])) {
		return $data['cycle'];
	}
	else{

		$ad=$con->query("SELECT * FROM administratif WHERE id='$id'");
		$d=$ad->fetch_assoc();
		if (isset($d['fonction'])) {
			if ($d['sexe']=="F") {
				return "ADMINISTRATIF";
			}else{
				return "ADMINISTRATIF";

			}
			
		}else{
			return "";
		}

	}
}
function getAffect($id)
{
	// code...
	require 'base.php';
	$req=$con->query("SELECT DISTINCT cycle FROM affectation WHERE enseignant='$id'");
	$data=$req->fetch_assoc();
	if (isset($data['cycle'])) {
		if ($data['cycle']=="PRIMAIRE") {
			return "GUIDE";
		}
		if ($data['cycle']=="MATERNELLE") {

			$r=$con->query("SELECT * FROM enseignant WHERE id='$id'");
			$d=$r->fetch_assoc();
			if ($d['sexe']=="M") {
				return "EDUCATEUR";
			}else{
				return "EDUCATRICE";
			}
			
		}
		if ($data['cycle']=="EDUCATION DE BASE") {
			return "PROFESSEUR";
		}
		if ($data['cycle']=="HUMANITE") {
			return "PROFESSEUR";
		}
	}else{
		

$ad=$con->query("SELECT * FROM administratif WHERE id='$id'");
		$d=$ad->fetch_assoc();
		if (isset($d['fonction'])) {
			if ($d['sexe']=="F") {
				return strtoupper($d['fonction']);
			}else{
				return strtoupper($d['fonction']);

			}
			
		}else{
			return "";
		}




	}
}

function getAnnee($ecole)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM annee WHERE ecole='$ecole' AND statut='on'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
		return $data['lib'];
	}else{
		return date("Y")."-".date("Y")+1;
	}
}
function getGeneration($id)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM carte_eleve WHERE id='$id'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
		return ' <span class="badge badge-success"><i class="flaticon-success"></i></span> ';
	}else{
		return '';
	}
}
function getNbrCarte($ecole)
{
	require 'base.php';
	$nbr=0;
	$req=$con->query("SELECT * FROM carte_eleve WHERE ecole='$ecole'");
	while ($data=$req->fetch_assoc()) {
		$nbr++;
	}
	return $nbr;
}
function getInfos($eleve)
{
	require 'base.php';
$req_info=$con->query("SELECT * FROM info_elev WHERE id='$eleve'");
$info=$req_info->fetch_assoc();
if (isset($info['adresse'])) {
	$adresse=$info['adresse']??"";
	$tel=$info['tel']??"";
	return $adresse."<br>".$tel;
}else{
	return "";
}

}

function getInfosEnseignant($eleve)
{
	require 'base.php';
$req_info=$con->query("SELECT * FROM info_enseignant WHERE id='$eleve'");
$info=$req_info->fetch_assoc();
if (isset($info['adresse'])) {
	$adresse=$info['adresse']??"";
	$tel=$info['tel']??"";
	return $adresse."<br>".$tel;
}else{
	return "";
}

}
function getPhoto($eleve)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM photo WHERE id='$eleve'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
		$file_eleve=$data['logo']??"";
		$url_file_eleve="photo_eleve/".$file_eleve;
		return '<div class="avatar">
	<img src="'.$url_file_eleve.'" alt="Erreur" class="avatar-img rounded-circle">
	</div>';
	}else{
		return '<div class="avatar avatar-online">
			<span class="avatar-title rounded-circle border border-white bg-info">'.substr($eleve, 0,1).'</span>
			</div>';
	}
}

function getSecOpt($section, $ecole)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM options WHERE section='$section' AND ecole='$ecole'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
		return "oui";
	}else{
		return "non";
	}
}
function formatDate($date)
{
		
		return "Le ".substr($date, 8,2)." / ".substr($date, 5,2)." / ".substr($date, 0,4);
}

function filtrageCote($table)
{
	require 'base.php';

	$req=$con->query("SELECT * FROM $table");
	while ($data=$req->fetch_assoc()) {
		$cours=$data['cours'];
		$eleve=$data['eleve'];
		$ecole=$data['ecole'];
		$req_eleve=$con->query("SELECT * FROM eleve WHERE id='$eleve'");
		$data_eleve=$req_eleve->fetch_assoc();
		if (!isset($data_eleve['id'])) {
			$delete=$con->query("DELETE FROM $table WHERE eleve='$eleve'");

		}else{
		$cycle=$data_eleve['cycle'];
		$classe=$data_eleve['classe'];
		$section=$data_eleve['section'];
		$options=$data_eleve['options'];

		$req_cours=$con->query("SELECT * FROM cours WHERE ecole='$ecole' AND id='$cours' AND cycle='$cycle' AND classe='$classe' AND options='$options' AND section='$section'");
		$data_cours=$req_cours->fetch_assoc();
		if (!isset($data_cours['id'])) {
			$delete=$con->query("DELETE FROM $table WHERE cours='$cours'");
			
		}


		}



		


	}
}


function deliberation($cours)
{
	require 'base.php';

	$req=$con->query("SELECT * FROM deliberation WHERE cours='$cours'");
	$data=$req->fetch_assoc();
	if (isset($data['cours'])) {
		return "lock";
	}else{
		return "key";
	}
}
function getPtsEpreuve($eleve, $colonne)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM points_epreuves WHERE eleve='$eleve'");
	$data=$req->fetch_assoc();
	return $data[$colonne]??'';

}
function getPtCours($id_cours)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM cours WHERE id='$id_cours'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
    return (int)$data['points'];
	}else{
		return 1;
	}
}
function getTrim($lib)
{
	if ($lib=="trim1") {
		return "PREMIER TRIMESTRE / SEMESTRE";
	}
	if ($lib=="trim2") {
		return "DEUXIEME TRIMESTRE / SEMESTRE";
	}
	if ($lib=="trim3") {
		return "TROISIEME TRIMESTRE";
	}
}
function getClasse($lib)
{
	
	$first=str_replace(" ", "", $lib);
	$maj=strtoupper($first);
	$lettre=substr($maj, 0,1);
	return $lettre;
}
function nbrEleve($classe, $cycle, $section, $option, $ecole)
{
	require 'base.php';
	$nbr=0;
	$req=$con->query("SELECT * FROM eleve WHERE ecole='$ecole' AND cycle='$cycle' AND section='$section' AND options='$option' AND classe='$classe'");
	while ($data=$req->fetch_assoc()) {
		$nbr++;
	}
	return $nbr;
}
function getLib($id,$table)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM $table WHERE id='$id'");
	$data=$req->fetch_assoc();
	return $data['lib']??$id;
}
function getAffectation($source, $promotion, $ecole)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM programme_cours WHERE source='$source' AND promotion='$promotion' AND ecole='$ecole'");
	$data=$req->fetch_assoc();
	if (isset($data['id'])) {
		// code...
		return "Déjà affecté";
	}else{
return "Non affecté";

	}
}
function getCours($source)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM cours WHERE id='$source'");
	$data=$req->fetch_assoc();
	return $data["lib"]??"";
}

function getPoints($source)
{
	require 'base.php';
	$req=$con->query("SELECT * FROM cours WHERE id='$source'");
	$data=$req->fetch_assoc();
	return $data["points"]??"";
}



 ?>