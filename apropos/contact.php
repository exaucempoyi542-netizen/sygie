<?php require('head.php');

require('header.php')
?>



        <main id="main">

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Contact</h2>
          <h3><span>Nous contacter</span></h3>
          <p>Nous sommes disponible à votre service pour vous offrir un service de qualité pour vous accompagner dans le numérique.</p>
        </div>
        <div class="row" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-6">
            <div class="info-box mb-4">
              <i class="bx bx-map"></i>
              <h3>Notre Addresse</h3>
              <p> 14 IKUKU, Kinshasa RDC, Lemba Righini, Rond-point Ngaba</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="info-box  mb-4">
              <i class="bx bx-envelope"></i>
              <h3>Email</h3>
              <a href="mailto:<?php echo $contact_email;?>">  <p>contact@sygie.net</p></a>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="info-box  mb-4">
              <i class="bx bx-phone-call"></i>
              <h3>Appelez-nous</h3>
              <a href="https://wa.me/<?php echo $contact_whatsapp;?>"> <p>+243 8286 326 99</p></a>
            </div>
          </div>

        </div>

        <?php
if (isset($_POST['btn_message'])) {
	// code...
	$nom=addslashes($_POST['name']);
	$mail=addslashes($_POST['email']);
    $sujet=addslashes($_POST['subject']);
    $message=addslashes($_POST['message']);
	
		

		
	
    $req_insert=$con->query("INSERT INTO message_visit(nom,mail,sujet,descr) VALUES ('$nom','$mail','$sujet','$message')");


   
    echo '<script type="text/javascript">
    window.alert("Message envoyé avec succès merci");
    </script>';
       
       

   
}
?>	

        <div class="row" data-aos="fade-up" data-aos-delay="100">

          <div class="col-lg-6 ">
             <img src="assets/img/sygie.jpg" class="img-fluid" alt="">
           <!-- <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12097.433213460943!2d-74.0062269!3d40.7101282!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xb89d1fe6bc499443!2sDowntown+Conference+Center!5e0!3m2!1smk!2sbg!4v1539943755621" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
         --> </div>

          <div class="col-lg-6">
            <form action="" method="post" role="form" class="col form-group">
              <div class="row">
                <div class="col form-group">
                  <input type="text" name="name" class="form-control" id="name" placeholder="Votre nom" required>
                </div><br>
                <div class="col form-group">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Votre adresse Email" required>
                </div>
              </div><br>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Sujet" required>
              </div><br>
              <div class="form-group">
                <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
              </div><br>
              <!--<div class="my-3">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Votre message a été envoyé. Merci!</div>
              </div>-->
              <div class="text-center"><button name="btn_message" type="submit">Envoyer message</button></div>
              
            </form>
          </div>

        </div>

      </div>
    </section><!-- End Contact Section -->

  </main><!-- End #main -->

 <?php require('footer.php');?>