<?php
/**
 * The brands and models hub: every brand and model page that passes the
 * indexing gate, from content/catalogo.php.
 */

require __DIR__ . '/../lib/bootstrap.php';

$meta = page_meta('/motos');
$page = [
    'title'       => $meta['title'],
    'description' => $meta['description'],
    'path'        => '/motos',
    'breadcrumbs' => [['label' => 'Motos', 'path' => '/motos']],
];

require ROOT_DIR . '/partials/head.php';
require ROOT_DIR . '/partials/header.php';
?>
<main id="main">

  <section class="page-hero">
    <div class="container">
      <?php require ROOT_DIR . '/partials/breadcrumbs.php'; ?>
      <div class="page-hero__inner">
        <h1><?= e($meta['h1']) ?></h1>
        <p class="lead"><?= e($meta['lead']) ?></p>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container content-body">
      <?php foreach (marcas() as $hubSlug => $hubBrand): ?>
        <?php
        $hubModels = array_filter(
            array_keys(modelos((string) $hubSlug)),
            static fn ($hubKey) => gate_passes(path_model((string) $hubKey))
        );
        if (!gate_passes(path_brand((string) $hubSlug)) && $hubModels === []) {
            continue;
        }
        ?>
        <h2 id="<?= e((string) $hubSlug) ?>"><?php if (link_live(path_brand((string) $hubSlug))): ?><a href="<?= e(path_brand((string) $hubSlug)) ?>"><?= e((string) $hubBrand['name']) ?></a><?php else: ?><?= e((string) $hubBrand['name']) ?><?php endif; ?></h2>
        <?php if ($hubModels !== []): ?>
          <div class="table-wrap">
            <table class="data-table">
              <thead><tr><th scope="col">Modelo</th><th scope="col">Tipo</th><th scope="col">Cilindrada</th><th scope="col">Precio publicado</th></tr></thead>
              <tbody>
                <?php foreach ($hubModels as $hubKey): ?>
                  <tr><td><?= modelo_link((string) $hubKey) ?></td><td><?= e(category_label((string) modelo((string) $hubKey)['category'])) ?></td><td><?= e(modelo_cc_text((string) $hubKey) ?: '—') ?></td><td><?= price_short(modelo_lowest_price((string) $hubKey) ?? modelo_current_prices((string) $hubKey)[0] ?? null) ?></td></tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
      <?php $linkSlugs = ['precios-de-motos-0-km-en-paraguay', 'motos-baratas-en-paraguay', 'motos-electricas-en-paraguay', 'precio-de-motocarros-en-paraguay', 'precio-de-cuatriciclos-en-paraguay']; $linkTitle = ui('guide_groups.precios'); require ROOT_DIR . '/partials/guide-links.php'; ?>
    </div>
  </section>

  <?php require ROOT_DIR . '/partials/cta-band.php'; ?>
</main>
<?php require ROOT_DIR . '/partials/footer.php'; ?>
