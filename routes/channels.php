<?php

use Illuminate\Support\Facades\Broadcast;

// Canaux publics (pas de données patient sensibles dedans, seulement doigt/main/timing).
// Le canal clavier.commandes est écouté par le service pont ET par la page de séance.
// Le canal clavier.evenements est écouté par la page de séance.
Broadcast::channel('clavier.commandes', fn () => true);
Broadcast::channel('clavier.evenements', fn () => true);
