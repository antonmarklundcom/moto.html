<?php
/**
 * Body of a brand hub: H1, intro, the sourced distributor, the brand's models
 * (generated, not counted as words), sections, FAQ.
 *
 *   $key  brand slug
 */

declare(strict_types=1);

/** @var string $key */
$b = marca($key);
if ($b === null) {
    return;
}
$edit   = content('marcas')[$key] ?? [];
$models = modelos($key);
$dist   = $b['distributor'] ?? null;
$distOk = is_array($dist) && !empty($dist['name']) && fact_ok(['value' => $dist['name']] + $dist);
?>
<header class="content-head">
  <h1><?= e(sprintf(ui('brand.h1'), (string) $b['name'])) ?></h1>
  <?php if (!empty($edit['intro'])): ?>
    <div class="prose"><?= render_blocks((array) $edit['intro']) ?></div>
  <?php endif; ?>
  <?php if ($distOk): ?>
    <p><strong><?= e(ui('brand.distributor')) ?>:</strong> <?= fact_html(['value' => $dist['name']] + $dist) ?></p>
  <?php endif; ?>
</header>

<section id="modelos">
  <h2><?= e(sprintf(ui('brand.models'), (string) $b['name'])) ?></h2>
  <?php
  /* Only models with a confirmed figure: a row of dashes tells nobody anything. */
  $models = array_filter($models, static fn ($mr, $mk) => modelo_cc_text((string) $mk) !== ''
      || modelo_current_prices((string) $mk) !== [], ARRAY_FILTER_USE_BOTH);
  ?>
  <?php if ($models !== []): ?>
    <div class="table-wrap" data-nocount>
      <table class="data-table">
        <thead><tr><th scope="col">Modelo</th><th scope="col">Tipo</th><th scope="col">Cilindrada</th><th scope="col">Precio publicado</th></tr></thead>
        <tbody>
          <?php foreach ($models as $mKey => $mRecord): ?>
            <?php $mPrice = modelo_lowest_price((string) $mKey) ?? modelo_current_prices((string) $mKey)[0] ?? null; ?>
            <tr><td><?= modelo_link((string) $mKey) ?></td><td><?= e(category_label((string) $mRecord['category'])) ?></td><td><?= e(modelo_cc_text((string) $mKey) ?: '—') ?></td><td><?php if ($mPrice === null): ?>—<?php else: ?><?= price_short($mPrice) ?> <span class="fact__src">(<a href="<?= e(fact_source($mPrice['source'])['url']) ?>" rel="nofollow noopener"><?= e(fact_source($mPrice['source'])['label']) ?></a>, <?= e(fmt_date_short((string) $mPrice['accessed'])) ?>)</span><?php endif; ?></td></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p data-nocount><?= e(ui('brand.no_models')) ?></p>
  <?php endif; ?>
</section>

<?= render_sections((array) ($edit['sections'] ?? [])) ?>

<?php $faqItems = (array) ($edit['faq'] ?? []); require ROOT_DIR . '/partials/faq.php'; ?>

<?php $sourcesList = (array) ($b['sources'] ?? []); require ROOT_DIR . '/partials/sources.php'; ?>
