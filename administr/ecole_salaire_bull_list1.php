<?php require("ecole_head.php");?>

<body>

    <?php 
	if (isset($_POST['btn_salaire'])) {
	// code...
	
	$id=addslashes($_POST['id']);
	$brut=addslashes($_POST['brut']);
	$trans=addslashes($_POST['trans']);
	$famille=addslashes($_POST['famille']);
	$prime=addslashes($_POST['prime']);
	$avs=addslashes($_POST['avs']);
	$ret_abs=addslashes($_POST['ret_abs']);
	$ret_scol=addslashes($_POST['ret_scol']);
	$autres=addslashes($_POST['autre']);
	$cnss=addslashes($_POST['cnss']);
	$devise=addslashes($_POST['devise']);
	$fonction=addslashes($_POST['fonction']);
    $total=addslashes($_POST['total']);
    $total_ret=addslashes($_POST['total_ret']);
    $net=addslashes($_POST['net']);
    $mois=addslashes($_POST['mois']);
	$dat=date("Y-m-d");
    
	//	$matr=addslashes($_POST['matricule']);
			
	//$dat=date("Y-m-d");
	$req_eleve=$con->query("SELECT * FROM fiche_paie WHERE agent='$id' AND mois='$mois' AND annee='$annee_encours' AND ecole='$id_ecole' ");
	$data_eleve=$req_eleve->fetch_assoc();
	if (isset($data_eleve['mois'])) {
		
		   
echo "<script type='text/javascript'>
		/*swal(' Eleve'.$id.' '.$mois.' '.$annee_encours.' est ', {
						icon : 'success',
						buttons: {        			
							confirm: {
								className : 'btn btn-success'
							}
						},
					});*/
alert('".$mois." ".$id."');
</script>";
}else{

    //$reqtr=$con->query("DELETE FROM salaire WHERE id='$id'");
    //$delete=$con->query("DELETE FROM info_agent WHERE id='$id_agent'");
    //$req_insert=$con->query("INSERT INTO salaire  VALUES ('$id', '$brut','$trans','$famille','$prime','$avs','$ret_abs','$ret_scol','$cnss','$autres','$dat','$fonction','$annee_encours','$id_ecole','$devise')");
    $req_historique=$con->query("INSERT INTO fiche_paie (agent,brut,trans,famille,prime,avs,ret_abs,ret_scol,cnss,autr_ret,dat,fonction,annee,ecole,devise,mois,total,total_ret,net,etat,mont_pay,rest) VALUES ('$id', '$brut','$trans','$famille','$prime','$avs','$ret_abs','$ret_scol','$cnss','$autres','$dat','$fonction','$annee_encours','$id_ecole','$devise','$mois','$total','$total_ret','$net','Non payé','0','$net')");
 $req_histori=$con->query("UPDATE salaire SET brut='$brut',trans='$trans', famille='$famille', prime='$prime', avs='$avs',ret_abs='$ret_abs', ret_scol='$ret_scol', cnss='$cnss', autr_ret='$autres', dat='$dat',fonction='$fonction',annee='$annee_encours' WHERE id='$id'");

    echo "<script type='text/javascript'>
    swal(' Fiche elaborée !', {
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

	<?php require("ecole_nav.php");?>


	<div class="left-side-bar">

		<?php require('logo_menu.php');?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
			
		

			<?php require("menu_ecole.php");


                    $annee=addslashes($_GET['annee']);
					//$=addslashes($_GET['classe']);					
					//$section=addslashes($_GET['section']);
					
					$mois=$_GET['mois'];
                    $mois_converti="";
							if($mois=="05"){
								$mois_converti="MAI";
							}else if($mois=="01"){
									$mois_converti="JANVIER";
							}else if(	$mois=="02"){
									$mois_converti="FEVRIER";
								}else if($mois=="O3"){
										$mois_converti="MARS";
								}else if($mois=="04"){
										$mois_converti="AVRIL";
								}else if($mois=="06"){
									$mois_converti="JUIN";
								}else if($mois=="07"){
									$mois_converti="JUILLET";
								}else if($mois=="08"){
									$mois_converti="AOUT";
								}else if($mois=="09"){
									$mois_converti="SEPTEMBRE";
								}else if($mois=="10"){
									$mois_converti="OCTOBRE";
								}else if($mois=="11"){
									$mois_converti="NOVEMBRE";
								}else if($mois=="12"){
									$mois_converti="DECEMBRE";
								}

			 ?>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		
		<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Employés salaire</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="users.php">Accueil</a></li>
                                    <li class="breadcrumb-item"><a href="ecole_salaire.php">Gestion salaire </a></li>
									<li class="breadcrumb-item active" aria-current="page">Agent
                                   </li>
								</ol>
							</nav>
						</div>
						
						<div class="col-md-6 col-sm-12 text-right">
							<div class="dropdown">
								<a class="btn btn-primary dropdown-toggle" href="" role="button" >
								
								</a>
								<!--<div class="dropdown-menu dropdown-menu-right">
									<a class="dropdown-item" href="#">Export List</a>
									<a class="dropdown-item" href="#">Policies</a>
									<a class="dropdown-item" href="#">View Assets</a>
								</div>-->
							</div>
						</div>
					</div>
				</div>
   
			
		<!-- Bordered table  start je suis a la maison -->
				<div class="pd-20 card-box mb-30" style=" width: 2000px;">
					<div class="clearfix mb-20">
						<center><div class="pull-left">

							<h4 class="text-blue h4">BULLETIN DE PAIE PERSONNEL ENSEIGNANT MOIS  <?php echo $mois_converti;?> <br> ANNEE SCOLAIRE <?php echo $annee?></h4>
							
                           

							
						</div> </center>
						
					</div>
					<table class="table table-bordered">
						<thead>
							<tr>
							    <th >N°</th>
								<th >Agent</th>
								<th >Salaire d'activité Brut</th>
								<th >Transport pers</th>
								<th >Alocation Famille</th>
								<th >Prime trav.</th>
								<th >Avance sal.</th>
								<th >Retenu abs</th>
								<th >Retenu scolaire</th>
								<th >Cnss</th>
								<th >Autres retenus</th>
                                <th >Salaire Brut</th>
                                <th >Total retenu</th>
                                <th >Net à payer</th>
								<th >Etat</th>
                                <th >Montant payé </th>
                                  <th >Reste à payé </th>
								<th>Opérations </th>
								
							</tr>
						</thead>
						<tbody>
													
							<?php 
								$reqmtr=$con->query("SELECT * FROM fiche_paie WHERE ecole='$id_ecole' AND fonction='Enseignant' AND mois='$mois' AND annee='$annee'");
								$n=1;
                                while($data=$reqmtr->fetch_assoc()){

                                    $id_enseignant=$data['agent'];

                                
 
							$req=$con->query("SELECT * FROM enseignant   WHERE ecole='$id_ecole'  AND id='$id_enseignant' ORDER BY nom ASC");
							
							$data_agent=$req->fetch_assoc();
								// code...
								
								$mtr_ense=$data_agent['id']??"";
								$noms=utf8_decode($data_agent['nom']??"");
								$post=utf8_decode($data_agent['post']??"");
                                $prenom=utf8_decode($data_agent['prenom']??"");
								

							
							?>
							
							<tr>
								<td class="table-plus"><?php echo $n; ?> </td>
							
								<td><?php echo $noms; ?> <br> <?php echo $post; ?> <br> <?php echo $prenom; ?>
							 
							
							</td>
								<td><?php echo $data['brut']??'0'; ?> <?php echo $data['devise']??''; ?> </td>
								<td><?php echo $data['trans']??'0'; ?> <?php echo $data['devise']??''; ?>
                                    
                                 </td>
								<td>
                                    <?php echo $data['famille']??'0'; ?> <?php echo $data['devise']??''; ?> 
                                     </td>
			                            <td> <?php echo $data['prime']??'0'; ?> <?php echo $data['devise']??''; ?>
                                         </td>
							        	<td>
                                                 <?php echo $data['avs']??'0'; ?> <?php echo $data['devise']??''; ?>
                                        </td>
								<td><?php echo $data['ret_abs']??'0'; ?> <?php echo $data['devise']??''; ?>  </td>
                                 <td><?php echo $data['ret_scol']??'0'; ?> <?php echo $data['devise']??''; ?></td>
                                  <td> <?php echo $data['cnss']??'0'; ?> <?php echo $data['devise']??''; ?></td>
	                                <td> <?php echo $data['autr_ret']??'0'; ?> <?php echo $data['devise']??''; ?></td>


    <?php 
    $total_brut=round($data['brut']+$data['trans']+ $data['famille']+$data['prime'],2);
    $total_ret=round($data['avs']+$data['ret_abs']+ $data['ret_scol']+$data['cnss']+ $data['autr_ret'],2);
    $net_payer=round($total_brut-$total_ret,2);
    ?>
     <td> <?php echo $data['total']??'0'; ?> <?php echo $data['devise']??''; ?> </td>
     <td><?php echo $data['total_ret']??'0'; ?> <?php echo $data['devise']??''; ?> </td>
     <td><?php echo $data['net']??'0'; ?> <?php echo $data['devise']??''; ?>
     </td>

		<!--<div class="form-group row">
		
		<div class="col-sm-12 col-md-10">
			<select name="devise" class="form-control">
				<option value="<?php echo $data['devise']??""; ?>"><?php echo $data['devise']??""; ?></option>
				<option value="CDF">CDF</option>
				<option value="USD">USD</option>
			</select>
		</div>
	</div>-->
	<td>
           <?php echo $data['etat']??'0'; ?>	</td>
    <td>
<?php echo $data['mont_pay']??'0'; ?>
	
                                </td>
    <td><?php echo $data['rest']??'0'; ?> </td>

								<td>


												
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="icon-copy fi-clipboard-pencil"></i></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                                <a class="dropdown-item" href="pdf/ecole_pdf_fiche_paie.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Générer la fiche de paie</a>
												
												<a class="dropdown-item" href="ecole_salaire_paie.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Payer</a>
												<a class="dropdown-item" href="ecole_salaire_edit.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Editer</a>
												
                                               <a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=fiche_paie&return=ecole_salaire_bull_list1"><i class="dw dw-delete-3"></i>Supprimer</a>
							
                                               
												
                                                
											</div>
										</div>
									</td>
								
						</tr>
							
						
							<?php $n++; } ?>
                           <tr style="background-color: lawngreen;">  
        <td></td>

                                </tr>
								<?php 
								$reqmtr=$con->query("SELECT * FROM fiche_paie WHERE ecole='$id_ecole' AND fonction='Enseignant' AND mois='$mois' AND annee='$annee'");
								$n=1;
								$brut=0;
								
                                while($data=$reqmtr->fetch_assoc()){

                                   $brut=$data
								

							
							?>
							<?php $n++; } ?>
						<!--	<tr>
								<td class="table-plus">TOTAL PAIE </td>
							
								<td>			</td>
								<td><?php echo $data['brut']??'0'; ?> <?php echo $data['devise']??''; ?> </td>
								<td><?php echo $data['trans']??'0'; ?> <?php echo $data['devise']??''; ?>
                                    
                                 </td>
								<td>
                                    <?php echo $data['famille']??'0'; ?> <?php echo $data['devise']??''; ?> 
                                     </td>
			                            <td> <?php echo $data['prime']??'0'; ?> <?php echo $data['devise']??''; ?>
                                         </td>
							        	<td>
                                                 <?php echo $data['avs']??'0'; ?> <?php echo $data['devise']??''; ?>
                                        </td>
								<td><?php echo $data['ret_abs']??'0'; ?> <?php echo $data['devise']??''; ?>  </td>
                                 <td><?php echo $data['ret_scol']??'0'; ?> <?php echo $data['devise']??''; ?></td>
                                  <td> <?php echo $data['cnss']??'0'; ?> <?php echo $data['devise']??''; ?></td>
	                                <td> <?php echo $data['autr_ret']??'0'; ?> <?php echo $data['devise']??''; ?></td>


    <?php 
    $total_brut=round($data['brut']+$data['trans']+ $data['famille']+$data['prime'],2);
    $total_ret=round($data['avs']+$data['ret_abs']+ $data['ret_scol']+$data['cnss']+ $data['autr_ret'],2);
    $net_payer=round($total_brut-$total_ret,2);
    ?>
     <td> <?php echo $data['total']??'0'; ?> <?php echo $data['devise']??''; ?> </td>
     <td><?php echo $data['total_ret']??'0'; ?> <?php echo $data['devise']??''; ?> </td>
     <td><?php echo $data['net']??'0'; ?> <?php echo $data['devise']??''; ?>
     </td>

		
	<td>
           <?php echo $data['etat']??'0'; ?>	</td>
    <td>
<?php echo $data['mont_pay']??'0'; ?>
	
                                </td>
    <td><?php echo $data['rest']??'0'; ?> </td>

								<td>


												
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="icon-copy fi-clipboard-pencil"></i></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                                <a class="dropdown-item" href="pdf/ecole_pdf_fiche_paie.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Générer la fiche de paie</a>
												
												<a class="dropdown-item" href="ecole_salaire_paie.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Payer</a>
												<a class="dropdown-item" href="ecole_salaire_edit.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Editer</a>
												
                                               <a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=fiche_paie&return=ecole_salaire_bull_list1"><i class="dw dw-delete-3"></i>Supprimer</a>
							
                                               
												
                                                
											</div>
										</div>
									</td>
								
						</tr>-->
							
						
							</tbody>
						</table>
                            

                    <div class="clearfix mb-20">
						<div class="pull-left">

							<h4 class="text-blue h4">BULLETIN DE PAIE PERSONNEL ADMINISTRATIF MOIS  <?php echo $mois_converti;?> <br> ANNEE SCOLAIRE <?php echo $annee;?></h4>
							

							
						</div>
						
					</div>
										<table class="table table-bordered">
						<thead>
							<tr>
							    <th >N°</th>
								<th >Agent</th>
								<th >Salaire d'activité Brut</th>
								<th >Transport pers</th>
								<th >Alocation Famille</th>
								<th >Prime trav.</th>
								<th >Avance sal.</th>
								<th >Retenu abs</th>
								<th >Retenu scolaire</th>
								<th >Cnss</th>
								<th >Autres retenus</th>
                                <th >Salaire Brut</th>
                                <th >Total retenu</th>
                                <th >Net à payer</th>
								<th >Etat</th>
                                <th >Montant payé </th>
                                  <th >Reste à payé </th>
								<th>Opérations </th>
								
							</tr>
						</thead>
						<tbody>
													
							<?php 
								$reqmtr=$con->query("SELECT * FROM fiche_paie WHERE ecole='$id_ecole' AND fonction='Administratif' AND mois='$mois' AND annee='$annee'");
								$n=1;
                                while($data=$reqmtr->fetch_assoc()){

                                    $id_enseignant=$data['agent'];

                                
 
							$req=$con->query("SELECT * FROM administratif   WHERE ecole='$id_ecole'  AND id='$id_enseignant' ORDER BY nom ASC");
							
							$data_agent=$req->fetch_assoc();
								// code...
								
								$mtr_ense=$data_agent['id']??"";
								$noms=utf8_decode($data_agent['nom']??"");
								$post=utf8_decode($data_agent['post']??"");
                                $prenom=utf8_decode($data_agent['prenom']??"");
								

							
							?>
							
							<tr>
								<td class="table-plus"><?php echo $n; ?> </td>
							
								<td><?php echo $noms; ?> <br> <?php echo $post; ?> <br> <?php echo $prenom; ?>
							 
							
							</td>
								<td><?php echo $data['brut']??'0'; ?> <?php echo $data['devise']??''; ?> </td>
								<td><?php echo $data['trans']??'0'; ?> <?php echo $data['devise']??''; ?>
                                    
                                 </td>
								<td>
                                    <?php echo $data['famille']??'0'; ?> <?php echo $data['devise']??''; ?> 
                                     </td>
			                            <td> <?php echo $data['prime']??'0'; ?> <?php echo $data['devise']??''; ?>
                                         </td>
							        	<td>
                                                 <?php echo $data['avs']??'0'; ?> <?php echo $data['devise']??''; ?>
                                        </td>
								<td><?php echo $data['ret_abs']??'0'; ?> <?php echo $data['devise']??''; ?>  </td>
                                 <td><?php echo $data['ret_scol']??'0'; ?> <?php echo $data['devise']??''; ?></td>
                                  <td> <?php echo $data['cnss']??'0'; ?> <?php echo $data['devise']??''; ?></td>
	                                <td> <?php echo $data['autr_ret']??'0'; ?> <?php echo $data['devise']??''; ?></td>


    <?php 
    $total_brut=round($data['brut']+$data['trans']+ $data['famille']+$data['prime'],2);
    $total_ret=round($data['avs']+$data['ret_abs']+ $data['ret_scol']+$data['cnss']+ $data['autr_ret'],2);
    $net_payer=round($total_brut-$total_ret,2);
    ?>
     <td> <?php echo $data['total']??'0'; ?> <?php echo $data['devise']??''; ?> </td>
     <td><?php echo $data['total_ret']??'0'; ?> <?php echo $data['devise']??''; ?> </td>
     <td><?php echo $data['net']??'0'; ?> <?php echo $data['devise']??''; ?>
     </td>

		<!--<div class="form-group row">
		
		<div class="col-sm-12 col-md-10">
			<select name="devise" class="form-control">
				<option value="<?php echo $data['devise']??""; ?>"><?php echo $data['devise']??""; ?></option>
				<option value="CDF">CDF</option>
				<option value="USD">USD</option>
			</select>
		</div>
	</div>-->
	<td>
           <?php echo $data['etat']??'0'; ?>	</td>
    <td>
<?php echo $data['mont_pay']??'0'; ?>
	
                                </td>
    <td><?php echo $data['rest']??'0'; ?> </td>

								<td>


												
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="icon-copy fi-clipboard-pencil"></i></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                                <a class="dropdown-item" href="pdf/ecole_pdf_fiche_paie.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Générer la fiche de paie</a>
												
												<a class="dropdown-item" href="ecole_salaire_paie.php?id=<?php echo $data['id']; ?>"><i class="dw dw-eye"></i> Payer</a>
													<a class="dropdown-item" href="abon_edit_abon.php?id=<?php echo $data['id']; ?>"><i class="dw dw-edit2"></i> Editer</a>
												
                                               <a class="dropdown-item"  href="delete.php?id=<?php echo $data['id'];?>&table=fiche_paie&return=ecole_salaire_bull_list1"><i class="dw dw-delete-3"></i>Supprimer</a>
							
                                               
												
                                                
											</div>
										</div>
									</td>
								
						</tr>
							
						
							<?php $n++; } ?>
							</tbody>
						</table>
					
				</div>
				
					
					
		
				<!-- Bordered table End -->


			




			<?php require("footer.php"); ?>
		</div>
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script>
</body>
</html>