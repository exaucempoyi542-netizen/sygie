<?php

require 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;
ob_start();



$html = '
<html>
  <head>
    <style>
        @page {
      size: A4;
      margin: 5mm;
}
      body {
        font-family: DejaVu Sans, sans-serif;
      }

      .container {
        width: 100%;
      }

      .row {
        display: block;
        clear: both;
      }

      .carte {
        width: 95mm;
      	height: 50mm;
        border: 1px solid #007bff;
        border-radius: 6px;
        box-sizing: border-box;
        margin-bottom: 4mm;
      }

     .carte:nth-child(2n) {
        margin-right: 0;
        float: right;
      }

.entete {
        background-color: #007BFF;
        color: white;
        padding: 10px;
        overflow: hidden;
      }

      .entete .logo {
        float: left;
        width: 20%;
      }

      .entete .ecole {
        float: right;
        width: 75%;
        text-align: right;
        font-size: 18px;
        font-weight: bold;
      }
      .entete .ecole {
        float: right;
        width: 75%;
        text-align: right;
        font-size: 18px;
        font-weight: bold;
        padding:16px;
      }
    </style>

     <style>
    .photo {
      width: 80px;
      height: 80px;

border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
    }
    .card-elev {
      width: 480px;
     #height: auto;
      border-radius: 15px;
      overflow: hidden;
      color: black;
      font-weight: bold;
      margin-bottom:0px;

      

    }
.bg-pattern {
      
   background: 
    linear-gradient(to bottom right, rgba(25, 204, 64, 0.6), rgba(54, 9, 214, 0.6)),
    url(\'filigran.png\');
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center;

    }
     .qrcode {
      width: 60px;
      height: 60px;
    }
    </style>

  </head>
  <body>
    <div class="container">

      <div class="row">


      <div class="carte">

        <div class="card card-elev bg-pattern text-left p-3">
      <div style="display:flex;">
        <img src="logo_min.jfif" class="photo mx-auto mb-3">
        <p class="text-center">MINISTERE DE L\'ENSEIGNEMENT <br> PRIMAIRE, SECONDAIRE ET  <br> TECHNIQUE</p>
        <img src="logo_ecole.png" class="photo mx-auto mb-3">
        </div>
        <div style="display:flex;">
        <p class="mb-1">NOMS :  </p>
        <p class="mb-1" style="margin-left: 155px;"  class="text-right"> SEXE: </p>
        </div>
        <p class="mb-1">LIEU ET DATE: </p>
        <p class="mb-1">CLASSE : </p>
<div style="display:flex;">
        <img src="" class="qrcode">
        <p style=" margin-bottom:0px; text-align: left; margin-left: 5px;" class="text-left">Carte d\'élève N°: 001545 <br> Validité: </p>
        
 </div>
 <p style="margin-bottom:0px; font-size: 10px" class="text-center"> </p>
      </div>

        

      </div>



        <div class="carte">Élève 2</div>
    
     
        <div class="carte">Élève 3</div>
        <div class="carte">Élève 4</div>
      
     
      	<div class="carte">Élève 5</div>
        <div class="carte">Élève 6</div>
     

        <div class="carte">Élève 5</div>
        <div class="carte">Élève 6</div>

        <div class="carte">Élève 5</div>
        <div class="carte">Élève 6</div>

         <div class="carte">Élève 5</div>
        <div class="carte">Élève 6</div>

      </div>

    </div>
  </body>
</html>';



$options=new Options();
$options->set('defaultFont', 'Arial');
$dompdf= new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("palmares.pdf", ["Attachment" => false]);
 ?>