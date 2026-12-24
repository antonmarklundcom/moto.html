<?php
/**
 * Tables generated from content/catalogo.php: price lists for guides and brand
 * hubs, and "modelos parecidos" on model pages. Every figure is a sourced fact
 * that is still current (lib/facts.php); an expired price drops out by itself.
 */

declare(strict_types=1);

const CATEGORY_LABELS = [
    'naked'           => 'Calle',
    'scooter'         => 'Scooter',
    'cub'             => 'Motoneta (cub)',
    'enduro-cross'    => 'Enduro / doble propósito',
    'touring'         => 'Touring',
    'deportiva'       => 'Deportiva',
    'custom-chopper'  => 'Custom',
    'motocarro-carga' => 'Motocarro de carga',
    'electrica'       => 'Eléctrica',
    'cuatriciclo'     => 'Cuatriciclo',
];

function category_label(string $slug): string
{
    return CATEGORY_LABELS[$slug] ?? ucfirst(str_replace('-', ' ', $slug));
}

/** The model's lowest current price in guaraníes, or null. */
function modelo_lowest_price(string $key): ?array
{
    $prices = array_filter(
        modelo_current_prices($key),
        static fn (array $p): bool => strtoupper((string) ($p['currency'] ?? 'PYG')) === 'PYG'
    );
    usort($prices, static fn (array $a, array $b): int => $a['value'] <=> $b['value']);

    return $prices[0] ?? null;
}

/** The model's displacement as text ("150 cc"), '' without a sourced figure. */
function modelo_cc_text(string $key): string
{
    $fact = modelo_sourced_specs($key)['cc'] ?? null;

    return $fact === null ? '' : fact_value_text($fact, 'cc');
}

/** A model's name, linked when it has a page. */
function modelo_link(string $key): string
{
    $name = e(modelo_name($key));

    return link_live(path_model($key)) ? '<a href="' . e(path_model($key)) . '">' . $name . '</a>' : $name;
}

/** A price without its source line: only where the source is in the next cell or on the linked page. */
function price_short(?array $fact): string
{
    return $fact === null ? '—' : '<span data-fact="price">' . e(price_text($fact)) . '</span>';
}

/**
 * Models with a current price in guaraníes, cheapest first.
 * $filter: 'max' => int, 'cat' => category slug, 'brand' => brand slug.
 */
function catalog_price_table(array $filter): string
{
    $rows = [];
    foreach (modelos($filter['brand'] ?? null, $filter['cat'] ?? null) as $key => $m) {
        $price = modelo_lowest_price((string) $key);
        if ($price !== null && (!isset($filter['max']) || $price['value'] <= (int) $filter['max'])) {
            $rows[(string) $key] = $price;
        }
    }
    if ($rows === []) {
        return '';
    }
    uksort($rows, static fn ($a, $b): int => [$rows[$a]['value'], $a] <=> [$rows[$b]['value'], $b]);

    $html = '<div class="table-wrap"><table class="data-table"><thead><tr><th scope="col">Modelo</th>'
          . '<th scope="col">Tipo</th><th scope="col">Precio publicado</th><th scope="col">Fuente y fecha</th></tr></thead><tbody>';
    foreach ($rows as $key => $price) {
        $source = fact_source($price['source']);
        $html .= '<tr><td>' . modelo_link((string) $key) . '</td><td>' . e(category_label((string) modelo((string) $key)['category']))
               . '</td><td>' . price_short($price) . '</td><td><a href="' . e($source['url']) . '" rel="nofollow noopener">'
               . e($source['label']) . '</a>, ' . e(fmt_date_short((string) $price['accessed'])) . '</td></tr>';
    }

    return $html . "</tbody></table></div>\n";
}

/** Up to $limit models of the same type and a similar displacement that have a page. */
function similar_models(string $key, int $limit = 4): array
{
    $own = modelo($key);
    $cc  = (int) (modelo_sourced_specs($key)['cc']['value'] ?? 0);
    if ($own === null || $cc === 0) {
        return [];
    }
    $found = [];
    foreach (modelos(null, (string) $own['category']) as $other => $m) {
        $otherCc = (int) (modelo_sourced_specs((string) $other)['cc']['value'] ?? 0);
        if ($other !== $key && $otherCc >= $cc * 0.7 && $otherCc <= $cc * 1.5 && link_live(path_model((string) $other))) {
            $found[(string) $other] = abs($otherCc - $cc);
        }
    }
    uksort($found, static fn ($a, $b): int => [$found[$a], $a] <=> [$found[$b], $b]);

    return array_slice(array_keys($found), 0, $limit);
}
