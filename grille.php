<?php


  // Initialiser la session
  session_start();
  // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
  if(!isset($_SESSION["username"])){
    header("Location: index.php");
    exit(); 
  }
  $id_aff=addslashes($_SESSION['username']);
 

$classe=$_POST['classe'];
$cycle=$_POST['cycle'];
$section=$_POST['section'];
$options=$_POST['options'];
$periode=$_POST['periode'];



  require("base.php");
require("variable_ecole.php");
require 'fonction.php';
require("head_ecole.php");

  ?>


    
<style>

table {
  border-collapse: collapse;
  width: 100%;
  font-size: 14px;
  text-align: center;
}

th, td {
  border: 1px solid #444;
  padding: 4px;
  
}

thead {
  background-color: #f0f0f0;
}

h2 {
  text-align: center;
}
.vertical-text{
            writing-mode: vertical-rl; /* Écrit de haut en bas */
           transform: rotate(180deg); /* Inverse le texte pour le rendre lisible */
  }
  </style>

</head>
<body>
<?php
$req=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND cycle='$cycle' AND classe='$classe' AND section='$section' AND options='$options'");
$nbr_cours=0;

while ($data=$req->fetch_assoc()) {
  // code...
  $nbr_cours++;
}
$total_colspan=$nbr_cours*4;
 ?>
  <table>
  
                <thead>
                      <tr>
                        <th  scope="col" style="border-bottom: none;">   </th>
                        <th  scope="col" colspan="<?php echo $total_colspan; ?>"> <?php echo getTrim($periode); ?> </th>
                        <th>Action</th>
                        
                      </tr>
                      <tr>
                        <th style="border: none; border-bottom: 1px solid black; border-left: 1px solid black;"><?php echo getClasse($classe)." ".$cycle;?> </th>
                        <?php $req=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND cycle='$cycle' AND classe='$classe' AND section='$section'");


while ($data=$req->fetch_assoc()) {  ?>
                        <th class="vertical-text"><?php echo $data['lib']; ?></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <?php } ?>
                        <th>Action</th>
                      </tr>
                    </thead>

   <tbody>
                     <tr>
                        <th style="border: none; border-bottom: 1px solid black; border-left: 1px solid black;"><?php echo getClasse($classe)." ".$cycle;?> </th>
                        <?php $req=$con->query("SELECT * FROM cours WHERE ecole='$id_ecole' AND cycle='$cycle' AND classe='$classe' AND section='$section'");


while ($data=$req->fetch_assoc()) {  ?>
                        <th class="vertical-text"><?php echo $data['lib']; ?></th>
                        <th><input type="number" class="form-control"></th>
                        <th></th>
                        <th></th>
                        <?php } ?>
                        <th>Action</th>
                      </tr>
                    </tbody>
  </table>
<?php require("footer.php"); ?>


    </div>
    
  
  </div>
  
  <script type="text/javascript">
    

    function partager() {
    // body...
  window.navigator.share({
  title: document.title,
  text: "Hello World",
  url: "https://developer.mozilla.org",
}); 
  }
  WebFont.load({
      google: {"families":["Lato:300,400,700,900"]},
      custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['assets/css/fonts.min.css']},
      active: function() {
        sessionStorage.fonts = true;
      }
    });

  

  </script>
  <iframe src="publicite_body.html" style="width:100%; height:70px;">

</body>
</html>