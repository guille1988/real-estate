<?php

declare(strict_types=1);

return [
    '403' => [
        'title' => 'Accès interdit',
        'description' => "Désolé, vous n'avez pas l'autorisation d'accéder à cette page.",
    ],
    '404' => [
        'title' => 'Page introuvable',
        'description' => 'Désolé, la page que vous cherchez est introuvable.',
    ],
    '500' => [
        'title' => 'Erreur du serveur',
        'description' => 'Oups, un problème est survenu sur nos serveurs.',
    ],
    '503' => [
        'title' => 'Service indisponible',
        'description' => 'Désolé, nous effectuons une maintenance. Revenez bientôt.',
    ],
    'label' => 'Erreur :status',
    'home' => "Aller à l'accueil",
    'back' => 'Retour',
];
