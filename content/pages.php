<?php
/**
 * The static pages, keyed by path (NO trailing slash, PLAN D3). Everything
 * with a URL that is not a brand, model, type, city, guide or comparison.
 * Phases add their own keys at the end of this file; nobody renames one.
 *
 *   title        string   <title>; the ' | moto.com.py' suffix is added only if
 *                          the whole stays <= 60 chars
 *   description  string   120–160 chars, unique across the whole site
 *   h1           string   visible heading ('' → the title)
 *   lead         string   one-line intro under the H1
 *   sections     array    optional prose for templates/page.php:
 *                          [['h2' => …, 'id' => ?, 'body' => blocks], …]
 *   gate         string   'static' (default): always indexable once SITE_NOINDEX
 *                          allows it; 'never': never indexable, never in the
 *                          sitemap, never in the main nav (/gracias, legal)
 *   leadSlug     ?string  lead source in content/lead-values.php 'sources'
 *                          ('consulta' | 'comercial'); default: the neutral default
 *   stub         bool     true while a page is a placeholder: not indexable
 *   updated      ?string  YYYY-MM-DD → sitemap lastmod (omitted when absent)
 *
 * Every key needs a route file (<path>/index.php) except '/404', which 404.php
 * serves. verify.sh checks both directions.
 */

declare(strict_types=1);

return [
    '/' => [
        'title'       => 'Motos en Paraguay: precios, modelos y guías',
        'description' => 'Motos en Paraguay: precios 0 km publicados con fuente y fecha, fichas técnicas por '
                       . 'marca y guías para comprar, mantener y tener los papeles al día.',
        'h1'          => '',
        'lead'        => '',
        'leadSlug'    => 'consulta',
    ],

    '/motos' => [
        'title'       => 'Marcas y modelos de motos en Paraguay',
        'description' => 'Marcas y modelos de motos que se venden en Paraguay: Kenton, Honda, Yamaha, Star, TVS y '
                       . 'más, con ficha técnica y precios publicados con fuente.',
        'h1'          => 'Marcas y modelos de motos en Paraguay',
        'lead'        => 'Elegí una marca para ver sus motos, o entrá directo a un modelo. Cada dato dice quién lo '
                       . 'publicó y cuándo lo consultamos.',
        'updated'     => '2026-12-23',
    ],

    '/guias' => [
        'title'       => 'Guías de motos: precios, compra, papeles y fallas',
        'description' => 'Guías para comprar, mantener y arreglar tu moto en Paraguay, y para hacer '
                       . 'los trámites del registro y la chapa, paso a paso.',
        'h1'          => 'Guías',
        'lead'        => 'Cómo comprar, mantener y arreglar tu moto, paso a paso.',
    ],

    '/contacto' => [
        'title'       => 'Contacto',
        'description' => 'Dejanos tus datos para consultar por una moto, un modelo o un trámite en Paraguay: '
                       . 'te respondemos por WhatsApp o por teléfono.',
        'h1'          => '',
        'lead'        => '',
        'leadSlug'    => 'consulta',
    ],

    /* Confirmation after a lead (PLAN §2.1): noindex, out of the sitemap. */
    '/gracias' => [
        'title'       => 'Recibimos tu consulta',
        'description' => 'Recibimos tu consulta en moto.com.py. Te respondemos por WhatsApp o por teléfono.',
        'h1'          => 'Recibimos tu consulta',
        'lead'        => '',
        'gate'        => 'never',
    ],

    /* Marcador literal (PLAN D15): ninguna sesión escribe texto legal. */
    '/privacidad' => [
        'title'       => 'Política de privacidad',
        'description' => 'Política de privacidad de moto.com.py. El texto está en revisión legal.',
        'h1'          => 'Política de privacidad',
        'lead'        => 'Texto en revisión legal. Lo publicamos apenas esté listo.',
        'sections'    => [],
        'gate'        => 'never',
    ],

    '/terminos' => [
        'title'       => 'Términos y condiciones',
        'description' => 'Términos y condiciones de moto.com.py. El texto está en revisión legal.',
        'h1'          => 'Términos y condiciones',
        'lead'        => 'Texto en revisión legal. Lo publicamos apenas esté listo.',
        'sections'    => [],
        'gate'        => 'never',
    ],

    // Served by 404.php: no URL of its own, no route file.
    '/404' => [
        'title'       => 'Página no encontrada',
        'description' => 'No encontramos la página que buscabas. Mirá las guías o escribinos y te '
                       . 'indicamos dónde está lo que necesitás.',
        'h1'          => 'No encontramos esta página',
        'lead'        => '',
        'gate'        => 'never',
    ],
];
