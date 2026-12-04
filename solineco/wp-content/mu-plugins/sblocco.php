<?php
require_once( dirname(__FILE__) . '/../../wp-load.php' );

$user = 'adminemergenza';
$pass = 'NuovaPass2026!';
$email = 'adminemergenza@esempio.it';

if ( !username_exists($user) && !email_exists($email) ) {
    $id = wp_create_user($user, $pass, $email);
    if ( !is_wp_error($id) ) {
        $u = new WP_User($id);
        $u->set_role('administrator');
        echo "UTENTE CREATO CON SUCCESSO! Ora puoi cancellare questo file.";
    } else {
        echo "Errore WordPress: " . $id->get_error_message();
    }
} else {
    echo "L'utente esiste già nel database!";
}