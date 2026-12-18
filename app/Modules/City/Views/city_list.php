<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Locations', site_url('city')], [$stateName, null]],
    'heading' => 'Packers and movers in <em>' . esc($stateName) . '</em>',
    'lead'    => 'House shifting, office moves and vehicle transport to and from cities in ' . $stateName . '. Choose your city to see the services and ask for a quote.',
]) ?>

<section class="ag-page">
    <div class="container">
        <h2 class="ag-h2">Cities in <?= esc($stateName) ?></h2>
        <div class="ag-grid ag-grid-4">
            <?php foreach ($cities as $c):
                $cityName = is_array($c) ? ($c['nm'] ?? 'City') : (string) $c;
            ?>
                <a href="<?= site_url('city/' . $stateSlug . '/' . city_slug($cityName)) ?>" class="ag-tile">
                    <span class="ag-tile-text"><b><?= esc($cityName) ?></b></span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="ag-block ag-panel ag-panel-paper ag-panel-flat">
            <h2 class="ag-h3">Other states</h2>
            <ul class="ag-chips">
                <?php foreach ($allStates as $st): ?>
                    <li><a href="<?= site_url('city/' . $st['slug']) ?>" class="ag-chip<?= $st['slug'] === $stateSlug ? ' is-active' : '' ?>"><?= esc($st['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
