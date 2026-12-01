<?php

declare(strict_types=1);

return [
    '403' => [
        'title' => 'Accesso negato',
        'description' => "Spiacenti, non hai l'autorizzazione per accedere a questa pagina.",
    ],
    '404' => [
        'title' => 'Pagina non trovata',
        'description' => 'Spiacenti, la pagina che cerchi non è stata trovata.',
    ],
    '500' => [
        'title' => 'Errore del server',
        'description' => 'Ops, qualcosa è andato storto sui nostri server.',
    ],
    '503' => [
        'title' => 'Servizio non disponibile',
        'description' => 'Spiacenti, stiamo facendo manutenzione. Torna a trovarci presto.',
    ],
    'label' => 'Errore :status',
    'home' => 'Vai alla home',
    'back' => 'Torna indietro',
];
