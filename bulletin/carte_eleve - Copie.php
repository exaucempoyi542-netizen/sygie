
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Carte d’élève</title>
  <style>
    body {
  font-family: Arial, sans-serif;
  background: #eee;
  display: flex;
  justify-content: center;
  padding: 20px;
}

.carte {
  width: 900px;
  background: white;
  border: 2px solid #007bff;
  position: relative;
  padding: 20px;
  box-shadow: 0 0 15px rgba(0,0,0,0.2);
  
      border-radius: 8px;
}

.en-tete {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo-rdc,
.logo-ecole {
  width: 80px;
}

.titre h2 {
  color: #0047AB;
  margin: 5px 0;
}

.corps {
  display: flex;
  margin-top: 15px;
}

.photo img {
  width: 150px;
  border-radius: 10px;
  margin-right: 20px;
}

.infos p {
  margin: 4px 0;
  font-size: 16px;
}

.bas {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 15px;
}

.numero {
  background: red;
  color: white;
  text-align: center;
  font-weight: bold;
  margin: 5px 0 10px;
  padding: 5px;
  font-size: 16px;
  width: 250px;
  border-top-left-radius: 0;
  border-top-right-radius: 20px ;
}

.qr img {
  width: 100px;
  margin-left: 250px;
}

.ruban-rouge {
  position: absolute;
  top: 0;
  right: 0;
  background: red;
  color: white;
  writing-mode: vertical-rl;
  transform: rotate(180deg);
  text-align: center;
  padding: 10px 5px;
  font-weight: bold;
  height: 80%;
  #transform: rotate(-90deg);
#transform-origin: left top;
}
  </style>
</head>
<body>
  <div class="carte">
    <div class="en-tete">
      <img src="min.jfif" class="logo-rdc">
      <div class="titre">
        <h3>Ministère de l’Education Nationale<br>et Nouvelle Citoyenneté “EDU-NC”</h3>
        <h2>COLLEGE IMMACULE</h2>
      </div>
      <img src="ecole.jpeg" class="logo-ecole">
    </div>

    <div class="corps">
      <div class="photo">
        <img src="sujet.jpg" alt="Élève">
      </div>
      <div class="infos">
        <p><strong>Nom/Post-nom/Prénom:</strong> KABANTU LUMINGU RACHEL</p>
        <p><strong>ID:</strong> KAL2876</p>
        <p><strong>Lieu et date de naissance:</strong> KABINDA/29.07.1993</p>
        <p><strong>Sexe:</strong> F</p>
        <p><strong>Classe/Option:</strong> 3ème HUMANITE COUPE ET COUTURE</p>
        <p><strong>Adresse physique:</strong> AV. LUALABA N°44, Q. MASSANGA-MBILA/MONT-NGAFULA</p>
        <p><strong>Délivrée le:</strong> 20 SEPTEMBRE 2025</p>
      </div>
    </div>

    <div class="bas">
      <div class="carte-info">
        <p class="numero">Carte d’élève n° 0872</p>
        <p class="annee">Année: 2025-2026</p>
      </div>
      <div class="qr">
        <img src="qrcode.png" alt="QR Code">
      </div>
    </div>

    <div class="ruban-rouge">CARTE D'ÉLÈVE</div>
  </div>
</body>
</html>
