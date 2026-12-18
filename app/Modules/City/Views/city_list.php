<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Locations', site_url('city')], [$stateName, null]],
    'heading' => 'Packers and movers in <em>' . esc($stateName) . '</em>',
    'lead'    => 'House shifting, office moves and vehicle transport to and from ' . ($stateSlug === 'mumbai' ? 'areas' : 'cities') . ' in ' . $stateName . '. Choose your ' . ($stateSlug === 'mumbai' ? 'area' : 'city') . ' to see the services and ask for a quote.',
]) ?>

<section class="ag-page">
    <div class="container">
        <h2 class="ag-h2"><?= $stateSlug === 'mumbai' ? 'Areas' : 'Cities' ?> in <?= esc($stateName) ?></h2>
        <?php // Same small boxes as the Locations page: Mumbai red, everything else gold ?>
        <div class="ag-loc<?= $stateSlug === 'mumbai' ? '' : ' ag-loc-alt' ?>">
            <ul class="ag-loc-boxes">
                <?php foreach ($cities as $c):
                    $cityName = is_array($c) ? ($c['nm'] ?? 'City') : (string) $c;
                ?>
                    <li><a href="<?= site_url('city/' . $stateSlug . '/' . city_slug($cityName)) ?>"><span class="ag-loc-pin"><i class="fa-solid fa-location-dot"></i></span><span class="ag-loc-txt"><?= esc($cityName) ?></span><i class="fa-solid fa-arrow-right ag-loc-go" aria-hidden="true"></i></a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="ag-block ag-panel ag-panel-paper ag-panel-flat">
            <h2 class="ag-h3">Other locations</h2>
            <ul class="ag-chips">
                <?php foreach ($allStates as $st): ?>
                    <li><a href="<?= site_url('city/' . $st['slug']) ?>" class="ag-chip<?= $st['slug'] === $stateSlug ? ' is-active" aria-current="page' : '' ?>"><?= esc($st['name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
