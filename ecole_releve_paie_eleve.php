    <?php
        // Initialiser la session
        session_start();
        // Vérifiez si l'utilisateur est connecté, sinon redirigez-le vers la page de connexion
        if(!isset($_SESSION["username"])){
            header("Location: index.php");
            exit(); 
        }
            require("base.php");
    require("variable_ecole.php");
        ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <title><?php echo $nom_ecole;?></title>
        <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
        <link rel="icon" href="logo_ecole/<?php echo $ecole_logo;?>"/>

        <!-- Fonts and icons -->
        <script src="assets/js/plugin/webfont/webfont.min.js"></script><!-- CSS Files -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/atlantis.min.css">

        <!-- CSS Just for demo purpose, don't include it in your project -->
        <link rel="stylesheet" href="assets/css/demo.css">
        <!--   Core JS Files   -->
        <script src="assets/js/core/jquery.3.2.1.min.js"></script>
        <script src="assets/js/core/popper.min.js"></script>
        <script src="assets/js/core/bootstrap.min.js"></script>

        <!-- jQuery UI -->
        <script src="assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
        <script src="assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

        <!-- jQuery Scrollbar -->
        <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>


        <!-- Chart JS -->
        <script src="assets/js/plugin/chart.js/chart.min.js"></script>

        <!-- jQuery Sparkline -->
        <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

        <!-- Chart Circle -->
        <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

        <!-- Datatables -->
        <script src="assets/js/plugin/datatables/datatables.min.js"></script>

        <!-- Bootstrap Notify -->
        <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

        <!-- jQuery Vector Maps -->
        <script src="assets/js/plugin/jqvmap/jquery.vmap.min.js"></script>
        <script src="assets/js/plugin/jqvmap/maps/jquery.vmap.world.js"></script>

        <!-- Sweet Alert -->
        <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

        <!-- Atlantis JS -->
        <script src="assets/js/atlantis.min.js"></script>

        <!-- Atlantis DEMO methods, don't include it in your project! 
        <script src="assets/js/setting-demo.js"></script>
        <script src="assets/js/demo.js"></script>
        -->

    </head>
    <body>
        <?php
    if (isset($_POST['btn'])) {
        // code...
                $lib=addslashes($_POST['lib']);
                $premiere=addslashes($_POST['premiere']);
                $deuxieme=addslashes($_POST['deuxieme']);
                $troisieme=addslashes($_POST['troisieme']);
                $devise=addslashes($_POST['devise']);
                $categorie=addslashes($_POST['categorie']);
                $cycle=addslashes($_POST['cycle']);
                $classe=addslashes($_POST['classe']);
                $section=addslashes($_POST['section']);

                $req_classe=$con->query("SELECT * FROM frais WHERE lib='$lib' AND cycle='$cycle' AND categorie='$categorie' AND classe='$classe' AND section='$section' AND ecole='$id_ecole'");
                $data_classe=$req_classe->fetch_assoc();
                if (isset($data_classe['lib'])) {
                    echo "<script type='text/javascript'>
                swal(' ce frais existe déjà veuillez modifier sur la liste!', {
                                    icon : 'success',
                                    buttons: {        			
                                        confirm: {
                                            className : 'btn btn-success'
                                        }
                                    },
                                });
            
            </script>";
                
            
                }else{
                
        
        $req_insert=$con->query("INSERT INTO frais (lib,categorie, premiere, deuxieme, troisieme, devise, annee, cycle, classe, section, ecole) VALUES  ('$lib', '$categorie', '$premiere', '$deuxieme','$troisieme','$devise', '$annee_encours', '$cycle', '$classe', '$section', '$id_ecole')");


    
    echo "<script type='text/javascript'>
        swal(' Frais ajouté !', {
                            icon : 'success',
                            buttons: {        			
                                confirm: {
                                    className : 'btn btn-success'
                                }
                            },
                        });

    </script>";
        

    }
    }
    ?>	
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


                            

    <?php require("raccourcis_ecole.php"); ?>
                        
                        



                            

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

    <?php require("menu_ecole.php"); ?>

    <!-- require menu -->					


                    </div>
                </div>
            </div>
            <!-- End Sidebar -->

            <div class="main-panel">
                <div class="content">
                    
                    <div class="page-inner mt--5">
                        <br><br>

    <div class="page-header">
                            <h4 class="page-title">Ecole</h4>
                            <ul class="breadcrumbs">
                                <li class="nav-home">
                                    <a href="ecole.php">
                                        <i class="flaticon-home"></i>
                                    </a>
                                </li>
                                <li class="separator">
                                    <i class="flaticon-right-arrow"></i>
                                </li>
                                <li class="nav-item">
                                    <a href="ecole_smenu_paiement.php">Paiement</a>
                                </li>
                                <li class="separator">
                                    <i class="flaticon-right-arrow"></i>
                                </li>
                                <li class="nav-item">
                                    <a href="">Frais scolaire  </a>
                                </li>
                                <li class="separator">
                                    <i class="flaticon-right-arrow"></i>
                                </li>
                                
                            </ul>
                        </div>
                        <?php  

    if (!isset($_POST['rec'])) {
        // code...



    ?>
                        <h4 class="card-title">Effectuer un paiement </h4>
                        <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-title"></div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            
                                            <div class="col-12 col-md-8">
                                        
                                            
                                                <div class="form-group">
                                                    <label for="email2">Rechercher un élève</label>
                                                    <input type="text" class="form-control" id="nom_rec" placeholder="Tapez le nom de l'élève" name="nom_rec" required>
                                                    
                                                </div>
                                                
                                                
                                                
                                                
                                                
                                                
                                            
                                            </div>
                                        </div>


                                    </div>
                                    <div class="card-action">
                                        
                                        <button style="margin-right: 25px;"  name="rec" type="submit" id="submit" class="btn btn-success"><span class="btn-label">
                                                    <i class="fa fa-check"></i>
                                                </span> Rechercher </button>
                                        <!--<button class="btn btn-danger" onclick="javascript:window.location.href='ecole.php'">Annuler</button>
    --></div>
                                </div>
                            </div>
                        </div>
    </form>

    <?php }else{

    $nom_rec=addslashes($_POST['nom_rec']);


    ?>
    <h4 class="card-title">RESULTAT DE LA RECHERCHE </h4>
    <div style="overflow-x:auto;">
    <table class="table table-head-bg-primary mt-4">
        
                                            <thead>
                                                <tr>
                                                <th scope="col">N*</th>
                                    <th scope="col">Noms</th>
                                    <th scope="col">Classe</th>
                                    <th scope="col">Catégorie élève</th>
                                    <th scope="col">Action</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php  
                                $req=$con->query("SELECT * FROM eleve WHERE nom LIKE '%$nom_rec%' AND annee='$annee_encours' AND ecole='$id_ecole' ORDER BY nom ASC");
                                $n=1;
                                while ($data=$req->fetch_assoc()) {
                                    // code...
                                ?>
                                <tr>
                                    <th><?php echo $n; ?> </th>
                                    <th><?php echo $data['nom']; ?> <?php echo $data['post']; ?> <?php echo $data['prenom']; ?></th>
                                    
                                    <th><?php echo $data['classe']; ?> <?php echo $data['cycle']; ?> <br/>
                                        Section: <?php echo $data['section']; ?></th>
                                    <th><?php echo $data['categorie']; ?> </th>

                                <td>
                                <a title="Générer le Relevé" href="ecole_rap_pyment_eleve.php?matricule=<?php echo $data['id'];?>"><i class="fas fa-th"></i></a>

                                            



                                </td>

                                </tr>
                                <?php $n++; } ?>									
                            </table>
                        
    </div>
                    
    <?php 
    }


    ?>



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
    </body>
    </html>