<?php
/**
 * Inner-page header.
 * $crumbs  array of [label, url|null]; "Home" is added first automatically.
 * $heading page <h1>; may contain <em> for the red accent (pass trusted markup only).
 * $lead    optional intro line (plain text).
 */
$crumbs = $crumbs ?? [];
?>
<header class="ag-phero">
    <div class="container">
        <nav aria-label="Breadcrumb">
            <ol class="ag-crumbs">
                <li><a href="<?= site_url('/') ?>">Home</a></li>
                <?php foreach ($crumbs as $c): ?>
                    <?php if (!empty($c[1])): ?>
                        <li><a href="<?= esc($c[1]) ?>"><?= esc($c[0]) ?></a></li>
                    <?php else: ?>
                        <li aria-current="page"><?= esc($c[0]) ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </nav>
        <h1><?= $heading ?? '' ?></h1>
        <?php if (!empty($lead)): ?>
            <p class="ag-phero-lead"><?= esc($lead) ?></p>
        <?php endif; ?>
    </div>
</header>
<?php
// Breadcrumb trail for search engines (same items as above)
$trail = [['Home', site_url('/')]];
foreach ($crumbs as $c) {
    $trail[] = [$c[0], $c[1] ?: (string) current_url()];
}
?>
<script type="application/ld+json"><?= json_encode([
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => array_map(fn ($c, $i) => [
        '@type'    => 'ListItem',
        'position' => $i + 1,
        'name'     => $c[0],
        'item'     => $c[1],
    ], $trail, array_keys($trail)),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
