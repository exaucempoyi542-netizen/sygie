<ul class="nav nav-primary">
					<li class="nav-item active">
							<a href="pool_primaire.php">
								<i class="fas fa-home"></i>
								<p>Accueil</p>
							</a>
						</li>

						
						</li>
							<li class="nav-item">
							<a href="">
								<i class="fas fa-info"></i>
								<p>Ecoles</p>
							</a>
						</li>
						
							
						
							<li class="nav-item">
							<a href="">
								<i class="icon-picture"></i>
								<p>Paiement</p>
							</a>
						</li>
							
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
