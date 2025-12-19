<?php
require('html2pdf.php');

if(isset($_POST['text']))
{
	$pdf=new PDF_HTML();
	$pdf->SetFont('Arial','',12);
	$pdf->AddPage();
	$pdf->WriteHTML($_POST['text']);
	$pdf->Output();
	exit;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>HTML2PDF</title>
<style type="text/css">
input, textarea {
	font-family: lucida console;
	font-size: 9pt;
	border: 1px solid #B0B0B0;
}
body {
	font-family: lucida console;
	font-size: 9pt;
	background-color: #F0F0F0;
}
</style>
</head>
<body>
<h1>HTML2PDF</h1>
<div style="border: 1px solid black">
Les balises autorisées sont les suivantes :
<ul type="square">
<li>&lt;br&gt; et &lt;p&gt;</li>
<li>&lt;b&gt;, &lt;i&gt; et &lt;u&gt;</li>
<li>&lt;img&gt; (src et width (ou height) sont obligatoires)</li>
<li>&lt;a&gt; (href est obligatoire)</li>
<li>&lt;font&gt; : les attributs possibles sont
<ul>
<li>color : code hexadécimal d'une couleur</li>
<li>face : les polices disponibles sont : arial, times, courier, helvetica, symbol</li>
</ul>
</li>
</ul>
Pour afficher ces balises sans les prendre en compte, utilisez &amp;lt; et &amp;gt;
</div><br>
<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" target="_blank">
Contenu :<br>
<textarea name="text" cols="80" rows="15"></textarea><br><br>
<input type="submit" value="Générer le PDF">
</form>
</body>
</html>
