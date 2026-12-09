<?php

class ControleurContact
{
    public function __construct()
    {
    }

    public function afficher()
    {
        require Chemins::VUES . 'v_contact.inc.php';
    }

    public function envoyer()
    {
        $nom = isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '';
        $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
        $message = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';

        // Simulation d'envoi
        $messageContact = "Merci $nom ! Votre message a bien été envoyé. Nous vous répondrons à $email dans les plus brefs délais.";
        require Chemins::VUES . 'v_contact.inc.php';
    }
}
