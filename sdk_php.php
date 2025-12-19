<?php


// SEO referencement du site sur tous les moteurs de recherche et reseaux sociaux
$req_seo=$con->query("SELECT * FROM seo");
$data_seo=$req_seo->fetch_assoc();
$seo_site_name=$data_seo['site_name']??"";
$seo_title=$data_seo['title']??"";
$seo_description=$data_seo['description']??"";
$seo_image=$data_seo['image']??"";
$seo_url=$data_seo['url']??"";
// SEO ...


// Contacts 
$req_contact=$con->query("SELECT * FROM contact");
$data_contact=$req_contact->fetch_assoc();
$contact_tel=$data_contact['tel']??"";
$contact_email=$data_contact['email']??"";
$contact_whatsapp=$data_contact['whatsapp']??"";
$contact_facebook=$data_contact['facebook']??"";
// Contact ...


// Clé paiement en ligne
$req_cle=$con->query("SELECT * FROM cle");
$data_cle=$req_cle->fetch_assoc();
$cle_publicApiKey=$data_cle['publicApiKey']??"";
$cle_secretApiKey=$data_cle['secretApiKey']??"";
// Clé ...



 ?>