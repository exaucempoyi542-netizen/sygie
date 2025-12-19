<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Scanner une carte</title>
</head>
<body>
	<script src="js.js"></script>
	<script src="qrcode.js"></script>

<script type="text/javascript">
                      function loadScan() {
                        // body...
                         var lastResult, countResults = 0;
                         function onScanSuccess(decodedText, decodedResult) {
            if (decodedText !== lastResult) {
                ++countResults;
                lastResult = decodedText;
                // Handle on success condition with the decoded message.
                console.log('Scan result ${decodedText}', decodedResult);
               window.location.href='resultat_scan.php?id='+lastResult;
            }
        }
                        var html5QrcodeScanner = new Html5QrcodeScanner(
            "qr-reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
                      }
                     window.addEventListener('load', ()=>{
		loadScan();
	});
                    </script>
                  

  <div id="qr-reader" style="width:400px"></div>
</body>
</html>