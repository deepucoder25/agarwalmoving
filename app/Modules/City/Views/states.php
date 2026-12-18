<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Locations', null]],
    'heading' => 'Where we <em>move</em>',
    'lead'    => 'We are based in Airoli, Navi Mumbai. Choose your area in Mumbai for a local move, or a city in Maharashtra for a move within the state.',
]) ?>

<section class="ag-page">
    <div class="container">
        <?php foreach ($states as $i => $st):
            $isCity = $st['slug'] === 'mumbai';
            $word   = $isCity ? 'areas' : 'cities';
            $places = array_slice($st['places'] ?? [], 0, 10); // page par sirf 10, baaki "See all" mein
        ?>
            <section class="ag-loc<?= $i % 2 ? ' ag-loc-alt' : '' ?>" aria-labelledby="loc-<?= esc($st['slug']) ?>">
                <div class="ag-loc-head">
                    <span class="ag-loc-code"><?= esc($st['code']) ?></span>
                    <div class="ag-loc-head-text">
                        <h2 class="ag-loc-name" id="loc-<?= esc($st['slug']) ?>"><?= esc($st['name']) ?> <small><?= (int) $st['cities_count'] ?> <?= $word ?></small></h2>
                        <p><?= esc($st['blurb'] ?? '') ?></p>
                    </div>
                    <?php if ($st['cities_count'] > count($places)): ?>
                        <a href="<?= site_url('city/' . $st['slug']) ?>" class="ag-textlink ag-loc-all">See all <?= (int) $st['cities_count'] ?> <?= $word ?> <i class="fa-solid fa-arrow-right"></i></a>
                    <?php endif; ?>
                </div>

                <ul class="ag-loc-boxes">
                    <?php foreach ($places as $p): ?>
                        <li><a href="<?= site_url('city/' . $st['slug'] . '/' . city_slug($p)) ?>"><span class="ag-loc-pin"><i class="fa-solid fa-location-dot"></i></span><span class="ag-loc-txt"><?= esc($p) ?></span><i class="fa-solid fa-arrow-right ag-loc-go" aria-hidden="true"></i></a></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endforeach; ?>
    </div>
</section>
