<?php 
// Contacts 
$req_contact=$con->query("SELECT * FROM contact");
$data_contact=$req_contact->fetch_assoc();
$contact_tel=$data_contact['tel']??"";
$contact_email=$data_contact['email']??"";
$contact_whatsapp=$data_contact['whatsapp']??"";
$contact_facebook=$data_contact['facebook']??"";
// Contact ...


?>