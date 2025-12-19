<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Cartes d'Élèves</title>
 <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    /* Simule une page A4 */
.a4-page {
      width: 210mm;
      min-height: 297mm;
      margin: auto;
    
      background: #fff;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
}

    /* Carte d’élève */
.student-card {
      border: 3px solid #007bff;
      border-radius: 10px;
      padding: 1px;
      margin: 15px;
      margin-bottom: 20px;
      background-image: url('carte.jpg');
      background-size: cover;
      #backface-visibility: visible;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
      height: 54mm;
      width: 90mm;

      #height: 50mm;
      #width: 85mm;
}


    /* Impression */
    @media print {
      body {
        margin: 0;
        padding: 0;
}
.a4-page {
        box-shadow: none;
        page-break-after: always;
}
}


.logo-rdc,
.logo-ecole {
  width: 35px;
}

.titre h3 {
  color: black;
  #margin: 5px 0;
  font-size: 9px;
  text-align: center;
  font-weight: bold;
}
.titre h2 {
  color: #0047AB;
  #margin: 5px 0;
  font-size: 9px;
  text-align: center;
   font-weight: bold;
}

.corps {
  display: flex;
  #margin-top: 15px;
}

.photo img {
  width: 80px;
  height: 80px;
  border-radius: 10px;
  margin-right: 20px;
  margin-left: 3px;
}

.infos p {
  margin: 1px 0;
  font-size: 8px;
}

.bas {
  display: flex;
  justify-content: space-between;
  align-items: center;
  #margin-top: 15px;
}

.numero {
  background: red;
  color: white;
  text-align: center;
  font-weight: bold;
  margin: 1px 0 2px;
  padding: 1px;
  font-size: 6px;
  width: 70px;
  border-top-left-radius: 0;
  border-top-right-radius: 20px ;
  margin-top: 3px;
  margin-left: 3px;
}

.qr img {
  width: 65px;
  margin-left: 260px;
}

.qrx img {
  width: 65px;
  #margin-left: 260px;
  margin-top: 80px;
}


.ruban-rouge {
  position: relative;
  top: 0;
  right: 0;
  background: red;
  color: white;
  writing-mode: vertical-rl;
  transform: rotate(180deg);
  text-align: center;
  #padding: 1px 2px;
  font-weight: bold;
  height: 30mm;
  font-size: 8px;
  width: 17px;
  #transform: rotate(-90deg);
#transform-origin: left top;
}
.en-tete {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.annee{
  font-size: 8px;
  margin-left: 3px;
  font-weight: bold;
  }
  </style>

</head>
<body>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <div class="a4-page">
    <div class="container-fluid">
      <div class="row">
        <!-- Carte 1 -->
        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">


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
        <div class="info">
        <p class="numero">Carte d’élève n° 0872</p>
        <p class="annee">Année: 2025-2026</p>
      </div>
      </div>
      <div class="infos">
        <p><strong>Nom/Post-nom/Prénom:</strong><br> KABANTU LUMINGU RACHEL</p>
        
        <p><strong>Lieu et date de naissance:</strong><br> KABINDA/29.07.1993</p>
       
        <p><strong>Classe/Option:</strong><br> 3ème HUMANITE COUPE ET COUTURE</p>
        <p><strong>Adresse physique:</strong><br> AV. LUALABA N°44, Q. MASSANGA-MBILA/MONT-NGAFULA</p>
        <p><strong>Tél:</strong> +243 81 23 95 915</p>
      </div>
      <div class="qrx">
        <img src="qrcode.png" alt="QR Code">
      </div>
    </div>

    

    
            
          </div>
          
        </div>

        <!-- Carte 2 -->
        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>

        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>

        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>
        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>
        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>

        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>
        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>

        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>
        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>

        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>
        <div class="col-md-6 d-flex">
          <div onclick="exportPDF(this)" class="student-card">
            
          </div>

        </div>


      </div>

      <!-- Tu peux dupliquer ce bloc row pour ajouter plus de cartes -->
    </div>
  </div>

<script>
  function generatePDF() {
    const element = document.querySelector('.a4-page'); // ton conteneur principal
    const options = {
      margin:       0,
      filename:     'cartes-eleves.pdf',
      image:        { type: 'jpeg', quality: 0.98},
      html2canvas:  { scale: 2},
      jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait'}
};
    html2pdf().set(options).from(element).save();
}

function exportPDF(button) {
    const card = button.closest('.student-card');
    const options = {
      margin: 0,
      filename: 'carte-eleve.pdf',
      image: { type: 'jpeg', quality: 0.98},
      html2canvas: { scale: 1},
      jsPDF: { unit: 'mm', format: [100, 60], orientation: 'landscape'}
};
    html2pdf().set(options).from(card).save();
}
</script>
  <button onclick="generatePDF()" class="btn btn-primary mb-3">Télécharger en PDF</button>
</body>
</html>