 <!-- ======= Footer ======= -->


 <footer id="footer">
 <?php
 require('../base.php');
if (isset($_POST['btn_message'])) {
	// code...
	
	$mail=addslashes($_POST['email']);
    
		

		
	
    $req_insert=$con->query("INSERT INTO news_letter(mail) VALUES ('$mail')");


   
    echo '<script type="text/javascript">
    window.alert("Souscription effectuéé");
    </script>';
       

   
}
?>	
<div class="footer-newsletter">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <h4>Rejoignez notre newsletter</h4>
        <p>Pour recevoir en temps réel les News</p>
        <form action="" method="post">
          <input type="email" name="email"><input name="btn_message" type="submit" value="Souscrire">
        </form>
      </div>
    </div>
  </div>
</div>

<div class="footer-top">
  <div class="container">
    <div class="row">

      <div class="col-lg-3 col-md-6 footer-contact">
        <h3>SYGIE<span>.</span></h3>
        <p>
          14 IKUKU Av <br>
          Kinshasa, Lemba Righini<br>
          RDC <br><br>
          <strong>Phone:</strong> +243 8286 32699<br>
          <strong>Email:</strong> contact@sygie.net<br>
        </p>
      </div>

      <div class="col-lg-3 col-md-6 footer-links">
        <h4>Liens utiles</h4>
        <ul>
          <li><i class="bx bx-chevron-right"></i> <a href="../index.php">Accueil</a></li>
          <li><i class="bx bx-chevron-right"></i> <a href="info_apropos.php">Apropos </a></li>
          <li><i class="bx bx-chevron-right"></i> <a href="portefeuille.php">Portefeuille </a></li>
          <li><i class="bx bx-chevron-right"></i> <a href="equipe.php">Equipe </a></li>
          <li><i class="bx bx-chevron-right"></i> <a href="service.php">Contact</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-6 footer-links">
        <h4>Info légale</h4>
        <ul>
          <li><i class="bx bx-chevron-right"></i> <a href="terme et condition.php">Termes et Conditions</a></li>
          <li><i class="bx bx-chevron-right"></i> <a href="avertissement.php">Avertissement</a></li>
          <li><i class="bx bx-chevron-right"></i> <a href="politique de confidentialite.php">politique de confidentialite</a></li>
         
        </ul>
      </div>

      <div class="col-lg-3 col-md-6 footer-links">
        <h4>Nos réseaux sociaux</h4>
        <p>Rejoignez-nous par l'un de reseaux que vous utilisez</p>
        <div class="social-links mt-3">
        <a href="<?php echo $contact_facebook;?>" class="facebook"><i class="bx bxl-facebook"></i></a>
          <!--<a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
         
          <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
          <a href="#" class="google-plus"><i class="bx bxl-skype"></i></a>
          <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>-->
        </div>
      </div>

    </div>
  </div>
</div>

<div class="container py-4">
  <div class="copyright">
    &copy;  <?php echo date("Y");?>, Copyright <strong><span>SYGIE</span></strong>. All Rights Reserved
  </div>
  <div class="credits">
    <!-- All the links in the footer should remain intact. -->
    <!-- You can delete the links only if you purchased the pro version. -->
    <!-- Licensing information: https://bootstrapmade.com/license/ -->
    <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/bizland-bootstrap-business-template/ -->
    Designed by <a href="https://www.ffkofficiel.org/">CDIR Info</a>
  </div>
</div>  
</footer><!-- End Footer -->

<div id="preloader"></div>
<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Vendor JS Files -->
<script src="assets/vendor/purecounter/purecounter.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>

<!-- Template Main JS File -->
<script src="assets/js/main.js"></script>

<iframe src="publicite_body.html" style="width:100%; height:70px;">

</body>

</html>