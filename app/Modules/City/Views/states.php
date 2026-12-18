<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Locations', null]],
    'heading' => 'Where we <em>move to</em>',
    'lead'    => 'Our trucks leave from Navi Mumbai and Mumbai for every state on this list. Pick a state to see the cities we cover there.',
]) ?>

<section class="ag-page">
    <div class="container">
        <div class="ag-grid ag-grid-3">
            <?php foreach ($states as $st): ?>
                <a href="<?= site_url('city/' . $st['slug']) ?>" class="ag-tile">
                    <span class="ag-tile-code"><?= esc($st['code']) ?></span>
                    <span class="ag-tile-text">
                        <b><?= esc($st['name']) ?></b>
                        <small><?= esc($st['cities_count']) ?> cities</small>
                    </span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
