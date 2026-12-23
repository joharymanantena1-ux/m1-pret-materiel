<?php
// Actions provisoires : elles affichent seulement leur nom et le paramètre reçu

function action_accueil(): void
{
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'action_accueil';
}

function action_liste(): void
{
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'action_liste';
}

function action_detail(int $id): void
{
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'action_detail : id = ' . $id;
}

function action_formulaire(): void
{
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'action_formulaire';
}

function action_enregistrer(): void
{
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'action_enregistrer';
}

function action_retour(int $id): void
{
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'action_retour : id = ' . $id;
}
