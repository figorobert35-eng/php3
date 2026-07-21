<?php
// ================================================================
//  Library/helpers.php
//  Fonctions utilitaires globales disponibles dans toute l'appli.
// ================================================================

/**
 * Construit une URL vers une action du projet.
 * Exemple : urlFor('Etudiant', 'detail', 5)
 *        → index.php?module=Etudiant&action=detail&id=5
 */
function urlFor(string $module = 'Index', string $action = 'index', ?int $id = null): string
{
    $url = "index.php?module=$module&action=$action";
    if (!is_null($id)) {
        $url .= "&id=$id";
    }
    return $url;
}

/**
 * Affiche la date complète dans la langue choisie.
 * Langues supportées : 'FR', 'EN', 'AR'
 */
function afficherDate(string $lang = 'FR'): string
{
    $jours = [
        'FR' => ['Dimanche','Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'],
        'EN' => ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
        'AR' => ['الأحد','الإثنين','الثلاثاء','الأربعاء','الخميس','الجمعة','السبت'],
    ];
    $mois = [
        'FR' => ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'],
        'EN' => ['January','February','March','April','May','June','July','August','September','October','November','December'],
        'AR' => ['يناير','فبراير','مارس','أبريل','ماي','يونيو','يوليوز','غشت','شتنبر','أكتوبر','نونبر','دجنبر'],
    ];

    $d = getdate();
    return $jours[$lang][$d['wday']] . ' ' . $d['mday'] . ' ' . $mois[$lang][$d['mon'] - 1] . ' ' . $d['year'];
}
