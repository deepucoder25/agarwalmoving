<?php
$telLink = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');
$waLink  = $whatsapphtml ?? ('https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsapp ?? ''));
$ribbon  = (new \Modules\Services\Models\ServiceModel())->getAll();
?>
<section class="ag-hero">
    <!-- decorative floating items -->
    <span class="ag-float-box ag-fb2" aria-hidden="true"><i class="fa-solid fa-box-open"></i></span>
    <span class="ag-float-box ag-fb3" aria-hidden="true"><i class="fa-solid fa-couch"></i></span>

    <div class="container ag-hero-grid">
        <div class="ag-hero-copy">
            <p class="ag-hand ag-hello" data-reveal>Moving soon? You're in good hands
                <svg viewBox="0 0 60 40" aria-hidden="true"><path d="M2,6 C20,4 40,12 50,32 M50,32 l-10,-3 M50,32 l2,-10"/></svg>
            </p>
            <h1 class="ag-d1" data-reveal>
                We move your
                <span class="ag-scribble">whole world
                    <svg viewBox="0 0 300 24" preserveAspectRatio="none" aria-hidden="true"><path d="M3,16 C60,6 120,4 180,10 S270,20 297,8"/></svg>
                </span>
                <br>with real care.
            </h1>
            <p class="ag-hero-lead ag-d2" data-reveal>
                Home, office, car and international relocation from Navi Mumbai &amp; Mumbai.
                Packing, customs paperwork and doorstep delivery, handled by one team that picks up the phone.
            </p>

            <div class="ag-hero-actions ag-d3" data-reveal>
                <button type="button" class="ag-btn ag-btn-red" data-bs-toggle="modal" data-bs-target="#qteModal">
                    <span>Plan my move</span> <i class="fa-solid fa-arrow-right"></i>
                </button>
                <a href="<?= esc($telLink) ?>" class="ag-phone-link">
                    <span class="ag-phone-ring"><i class="fa-solid fa-phone"></i></span>
                    <span><small>Talk to a human</small><?= esc($phone ?? '') ?></span>
                </a>
            </div>

            <ul class="ag-hero-chips ag-d4" data-reveal>
                <li><i class="fa-solid fa-award"></i> Since <?= esc($startYear ?? '') ?></li>
                <li><i class="fa-solid fa-earth-asia"></i> Domestic &amp; overseas</li>
                <li><i class="fa-solid fa-shield-halved"></i> Insured transit</li>
            </ul>
        </div>

        <!-- Luggage-tag quote form (shared view, also used on city pages) -->
        <?= view('Modules\Contacts\Views\quoteform') ?>
    </div>
</section>

<!-- Service ribbon -->
<div class="ag-ribbons">
    <div class="ag-ribbon">
        <div class="ag-ribbon-track">
            <?php for ($k = 0; $k < 2; $k++): ?>
                <div class="ag-ribbon-set"<?= $k ? ' aria-hidden="true"' : '' ?>>
                    <?php foreach ($ribbon as $r): ?>
                        <a href="<?= site_url('services/' . $r['slug']) ?>"<?= $k ? ' tabindex="-1"' : '' ?>><span><?= esc($r['title']) ?></span></a><i class="fa-solid fa-star-of-life" aria-hidden="true"></i>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</div>
