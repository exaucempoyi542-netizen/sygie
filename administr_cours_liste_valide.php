<?php
	// Initialiser la session
	session_start();
	// Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
	if(!isset($_SESSION["username"])){
		header("Location: index.php");
		exit(); 
	}
		require("base.php");
require("variable_administratif.php");
require("head_ecole.php");
	?>
<body>
	
	<div class="loader-bg">
      <div class="loader-bar">
      </div>
   </div>
	<div class="wrapper">
		<div class="main-header">
			<!-- Logo Header -->
			<div class="logo-header" data-background-color="blue">
				
				<a href="" class="logo">
					<img src="logo_ecole/<?php echo $ecole_logo;?>" style="height: 50px; border-radius: 12px;" alt="navbar brand" class="navbar-brand">

				</a>
				<button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon">
						<i class="icon-menu"></i>
					</span>
				</button>
				<button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
				<div class="nav-toggle">
					<button class="btn btn-toggle toggle-sidebar">
						<i class="icon-menu"></i>
					</button>
				</div>
			</div>
			<!-- End Logo Header -->

			<!-- Navbar Header -->
			<nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">
				
				<div class="container-fluid">
					<div class="collapse" id="search-nav">
						<form class="navbar-left navbar-form nav-search mr-md-3">
							<div class="input-group">
								<div class="input-group-prepend">
									<button type="submit" class="btn btn-search pr-1">
										<i class="fa fa-search search-icon"></i>
									</button>
								</div>
								<input type="text" placeholder="Search ..." class="form-control">
							</div>
						</form>
					</div>
					<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
						<li class="nav-item toggle-nav-search hidden-caret">
							<a class="nav-link" data-toggle="collapse" href="#search-nav" role="button" aria-expanded="false" aria-controls="search-nav">
								<i class="fa fa-search"></i>
							</a>
						</li>


						

<?php require("raccourcis_administratif.php"); ?>
					
					



						

					</ul>
				</div>
			</nav>
			<!-- End Navbar -->
		</div>

		<!-- Sidebar -->
		<div class="sidebar sidebar-style-2">			
			<div class="sidebar-wrapper scrollbar scrollbar-inner">
				<div class="sidebar-content">
					
<!-- require menu -->

<?php require("menu_administratif.php"); ?>

<!-- require menu -->					


				</div>
			</div>
		</div>
		<!-- End Sidebar -->

		<script>
function getCours() {
  var classe = document.getElementById("classe_ecole").value;
   var section = document.getElementById("section_ecole").value;
    var option = document.getElementById("option_ecole").value;
     var cycle = document.getElementById("cycle_ecole").value;
  var ecole = '<?php echo $id_ecole;?>';
  const content = document.getElementById("table_cours");
  content.innerHTML = "";
  const xhr = new XMLHttpRequest();
  xhr.open("GET", "get_cours.php?classe="+classe+"&ecole="+ecole+"&section="+section+"&option="+option+"&cycle="+cycle, true);
  xhr.onload = function () {
    if (xhr.status === 200) {
       
        content.innerHTML = xhr.responseText;
      
    }
  };
  xhr.send();
}


function effacer(id) {
	const xhr = new XMLHttpRequest();
  xhr.open("GET", "script_delete.php?id="+id+"&table=cours", true);
  xhr.onload = function () {
    if (xhr.status === 200) {
       
        getCours();
      
    }
  };
  xhr.send();
}
function editer(id) {
	// body...

	window.location.href='administr_cours_edite.php?id='+id;
}

function getclasse() {
												// body...
			var type = document.getElementById("cycle_ecole").value;
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_classe.php?cycle=" + type+"&ecole=<?php echo $id_ecole; ?>", true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("classe_ecole").innerHTML = xhr.responseText;
                    getCours();	
                }else{
                	 document.getElementById("classe_ecole").innerHTML = xhr.responseText;
                	 getCours();	
                }
            };
            xhr.send();
												}
												   
												window.load=()=>{
													getCours();
													getclasse();
													
												}
		</script>

		<div class="main-panel">
			<div class="content">
				
				<div class="page-inner mt--5">
					<br><br>





<div class="page-header">
						<h4 class="page-title">Cours</h4>
						<ul class="breadcrumbs">
							<li class="nav-home">
								<a href="administratif.php">
									<i class="flaticon-home"></i>
								</a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="administr_smenu_cours.php">Menu cours </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							<li class="nav-item">
								<a href="">Liste cours all </a>
							</li>
							<li class="separator">
								<i class="flaticon-right-arrow"></i>
							</li>
							
						</ul>
					</div>
                    <h4  style="color: blue;"   class="page-title">LISTE COURS DE TOUS LE CYCLE


</h4>     


	 <h4 class="card-title">Sélectionner </h4>
					
					<div class="row">
						<div class="col-md-12">
							<form method="POST" action="">
							<div class="card">
								<div class="card-header">
									<div class="card-title"></div>
								</div>
								<div class="card-body">
									<div class="row">
										
										<div class="col-12 col-md-8">
                                       
                                           
											<div class="form-group">
												<label for="email2">Cycle</label>
												<select onchange="getclasse()" class="form-control" name="cycle_ecole" id="cycle_ecole" >
													<?php   
												if ($librole=="Prefet") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>

												<?php }elseif ($librole=="Directeur des Etudes") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>

												<?php
												 }elseif ($librole=="Directeur de Discipline") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>

												<?php
												} 	elseif ($librole=="Conseiller(e) Pédagogie") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="EDUCATION DE BASE">EDUCATION DE BASE</option>
													<option value="HUMANITE">HUMANITE</option>

												<?php
												} elseif ($librole=="Directeur Primaire") {
													?>
													<option value="Aucun">Aucun</option>
													<?php 
													if ($regime=="PRIVEE AGREEE") {
														# code...
														?>
													<option value="MATERNELLE">MATERNELLE</option>

													<?php }else {
														
													}
													?>
													
													<option value="PRIMAIRE">PRIMAIRE</option>
													
												<?php
												}  elseif ($librole=="Directrice Maternelle") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="MATERNELLE">MATERNELLE</option>
													
												<?php
												}  elseif ($librole=="Sirmeraire") {
													?>
													<option value="Aucun">Aucun</option>
													<option value="MATERNELLE">MATERNELLE</option>
													<option value="PRIMAIRE">PRIMAIRE</option>
													
												<?php
												} else{
?>

													<option value="Aucune">Aucune</option>
													<?php
												 $req=$con->query("SELECT * FROM cycle WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>
													<option value="<?php echo $data['lib'] ?>">
														<?php echo $data['lib'] ?>
													</option>
													<?php  } 
												}
												?>		</select>
												
											</div>


											<div class="form-group">
												<label for="email2">Classe</label>
												<select onchange="getCours()"  class="form-control" name="classe_ecole" id="classe_ecole" >


													
													
												</select>
												
											</div>

												
											<div class="form-group">
												<label for="email2">Section</label>
												<select onchange="loadOptionEcole()" class="form-control" name="section_ecole" id="section_ecole" >
													<option value="Aucune">Aucune</option>
													<?php $req=$con->query("SELECT * FROM section WHERE ecole='$id_ecole'");
													while ($data=$req->fetch_assoc()) {
													 	// code...
													 ?>

													<option value="<?php echo $data['lib']; ?>"><?php echo $data['lib']; ?></option>
													<?php }  ?>
												</select>
												
											</div>

											<script>
												function loadOptionEcole() {
													// body...

			var type = document.getElementById("section_ecole").value;
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_option_ecole.php?section=" + type+"&ecole=<?php echo $id_ecole; ?>", true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("option_ecole").innerHTML = xhr.responseText;
                    getCours();
                }else{
                	 document.getElementById("option_ecole").innerHTML = xhr.responseText;
                	 getCours();
                }
            };
            xhr.send();
												}
												   
												

											</script>


											<div class="form-group">
												<label for="email2">Option</label>
												<select onchange="getCours()"  class="form-control" name="option_ecole" id="option_ecole" >
													<option value="Aucune">Aucune</option>
													
												</select>
												
											</div>

											
                                            
											
											
                                            
                                            
											
										
										</div>
									</div>


								</div>
								<div class="card-action">
									
									<!--<button style="margin-right: 25px;"  name="rec" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
												<i class="fa fa-check"></i>
											</span> Rechercher </button>-->
									</div>
							</div>
							</form>
						</div>

<div class="col-md-12">


</div>



					</div>


<div style="overflow-x:auto;" id="table_cours">




</div>
					
					
				</div>
			</div>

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

<!--<iframe src="publicite_body.html" style="width:50%; height:70px;">-->

</body>
</html>