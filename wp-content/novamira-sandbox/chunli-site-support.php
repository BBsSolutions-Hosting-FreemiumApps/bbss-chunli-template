<?php
/**
 * Plugin Name: Chunli Site Support
 * Description: Fase 1 - sitetaal, paginatitel, meta description. Conversie chunli.nl naar Novamira/CrocoBuilder.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// 1. Sitetaal: forceer het exacte lang-attribuut.
add_filter( 'language_attributes', function ( $output ) {
    return preg_replace( '~lang="[^"]*"~', 'lang="nl-NL"', $output );
} );

// 2. Paginatitel: scheidingsteken tussen sitenaam en sitebeschrijving.
add_filter( 'document_title_separator', function () {
    return '—';
} );

// 3. Meta description: exacte tekst uit de bronsite, vóór alle andere head-uitvoer.
add_action( 'wp_head', function () {
    echo '<meta name="description" content="Doorbreek oude patronen. Omarm jouw heelheid. Geen pleisters plakken, maar wortels aanpakken. Voor kritische denkers die klaar zijn om écht te helen – emotioneel, mentaal en fysiek.">' . "\n";
}, 2 );

// Fase 1-installatie (uitvoeren op de nieuwe WP-omgeving):
//   wp option update blogname "Chunli"
//   wp option update blogdescription "Traditionele Chinese Geneeskunst, Nancy Lee Wong"
