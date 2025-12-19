<ul class="nav nav-primary">
					<li class="nav-item active">
							<a href="index.php">
								<i class="fas fa-home"></i>
								<p>Accueil</p>
							</a>
						</li>

						<!--<h4 class="text-section">Infos</h4>-->
						</li>
							<li class="nav-item">
							<a href="apropos/info_apropos.php">
								<i class="fas fa-info"></i>
								<p>A propos</p>
							</a>
						</li>
						</li>
							<!--<li class="nav-item">
							<a href="apropos/service.php">
								<i class="icon-grid"></i>
								<p>Services</p>
							</a>
						</li>-->
						</li>
							<li class="nav-item">
							<a href="apropos/portefeuille.php">
								<i class="icon-picture"></i>
								<p>Portefeuille</p>
							</a>
						</li>
						</li>
							<li class="nav-item">
							<a href="apropos/equipe.php">
								<i class="icon-people"></i>
								<p>Equipe</p>
							</a>
						</li>
							<!--<li class="nav-item">
							<a href="">
								<i class="fas fa-donate"></i>
								<p>Faire un Don</p>
							</a>
						</li>-->
						<li class="nav-item">
							<a href="apropos/contact.php">
								<i class="icon-call-end"></i>
								<p>Contact</p>
							</a>
						</li>
						<li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
							<h4 class="text-section">Authentification</h4>
						</li>
						<!--<li class="nav-item">
							<a href="creation_ecole.php">
								<i class="fas fa-edit"></i>
								<p>Inscription</p>
								
							</a>
						</li>-->
							<li class="nav-item">
							<a href="auth_log.php">
								<i class="fas fa-sign-in-alt"></i>
								<p>Connexion</p>
							</a>
						</li>

						<!--<li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
							<h4 class="text-section">Contacts</h4>
						</li>
							<li class="nav-item">
							<a href="https://wa.me/<?php echo $contact_whatsapp;?>">
								<i class="flaticon-whatsapp"></i>
								<p>WhatsApp</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="tel://<?php echo $contact_tel;?>">
								<i class="flaticon-chat-7"></i>
								<p>SMS & Appel vocal</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="<?php echo $contact_facebook;?>">
								<i class="flaticon-facebook"></i>
								<p>Facebook</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="mailto:<?php echo $contact_email;?>">
							<i class="flaticon-envelope"></i>
								<p>E-mail</p>
							</a>
						</li>-->

							<li class="nav-section">
							<span class="sidebar-mini-icon">
								<i class="fa fa-ellipsis-h"></i>
							</span>
							
						 <script>
    'use strict';

    function sleep(delay) {
      return new Promise(resolve => {
        setTimeout(resolve, delay);
      });
    }

    function logText(message, isError) {
      if (isError)
        console.error(message);
      else
        console.log(message);

      const p = document.createElement('p');
      if (isError)
        p.setAttribute('class', 'error');
      document.querySelector('#output').appendChild(p);
      p.appendChild(document.createTextNode(message));
    }

    function logError(message) {
      logText(message, true);
    }

    function setShareButtonsEnabled(enabled) {
      document.querySelector('#share').disabled = !enabled;
     // document.querySelector('#share-no-gesture').disabled = !enabled;
    }

    function checkboxChanged(e) {
      const checkbox = e.target;
      const textfield = document.querySelector('#' + checkbox.id.split('_')[0]);

      textfield.disabled = !checkbox.checked;
      if (!checkbox.checked)
        textfield.value = '';
    }

    async function testWebShare() {
     

      const title = "Express One Day";
      const text = "Express One Day - Plateforme collaborative";
      const url = "";
      setShareButtonsEnabled(false);
      try {
        await navigator.share({title, text, url});
        logText('Successfully sent share');
      } catch (error) {
        logError('Error sharing: ' + error);
      }
      setShareButtonsEnabled(true);
    }

    async function testWebShareDelay() {
      setShareButtonsEnabled(false);
      await sleep(6000);
      testWebShare();
    }

    function onLoad() {
    

      document.querySelector('#share').addEventListener('click', testWebShare);
      //document.querySelector('#share-no-gesture').addEventListener('click',
          //testWebShareDelay);

      if (navigator.share === undefined) {
        setShareButtonsEnabled(false);
        if (window.location.protocol === 'http:') {
          // navigator.share() is only available in secure contexts.
          window.location.replace(window.location.href.replace(/^http:/, 'https:'));
        } else {
          logError('Error: You need to use a browser that supports this draft ' +
                   'proposal.');
        }
      }
    }

    window.addEventListener('load', onLoad);
    </script>
						<!--<li class="nav-item">
							<a href="#" id="share">
								<i class="fas fa-share-alt"></i>
								<p>Partager</p>
							</a>
						</li>-->
							
					</ul>
