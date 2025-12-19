<?php 
function sender_mail($destinateur, $objet,$message)
{
$entete="From:contact@sygie.net";
$entete="cc:contact@sygie.net";
$entete.="bcc:".$destinateur;
$entete.="Reply-To:contact@sygie.net";
$entete.="X-Mailer:PHP".phpversion();
$entete.="Date:".date("D, j M Y H:i:s +0100");
mail($destinateur, $objet, $message);
}
function sender_sms($tel, $message)
{
header("location: tel://$tel/?message=$message?id=");
}
function sender_whatsapp($tel, $message)
{
	
	header("location: https://wa.me/$tel/?message=$message");
}
?>