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
            <h1 data-reveal style="--d:.1s">
                We move your
                <span class="ag-scribble">whole world
                    <svg viewBox="0 0 300 24" preserveAspectRatio="none" aria-hidden="true"><path d="M3,16 C60,6 120,4 180,10 S270,20 297,8"/></svg>
                </span>
                <br>with real care.
            </h1>
            <p class="ag-hero-lead" data-reveal style="--d:.2s">
                Home, office, car and international relocation from Navi Mumbai &amp; Mumbai.
                Packing, customs paperwork and doorstep delivery, handled by one team that picks up the phone.
            </p>

            <div class="ag-hero-actions" data-reveal style="--d:.3s">
                <button type="button" class="ag-btn ag-btn-red" data-bs-toggle="modal" data-bs-target="#qteModal">
                    <span>Plan my move</span> <i class="fa-solid fa-arrow-right"></i>
                </button>
                <a href="<?= esc($telLink) ?>" class="ag-phone-link">
                    <span class="ag-phone-ring"><i class="fa-solid fa-phone"></i></span>
                    <span><small>Talk to a human</small><?= esc($phone ?? '') ?></span>
                </a>
            </div>

            <ul class="ag-hero-chips" data-reveal style="--d:.4s">
                <li><i class="fa-solid fa-award"></i> Since <?= esc($startYear ?? '') ?></li>
                <li><i class="fa-solid fa-earth-asia"></i> Domestic &amp; overseas</li>
                <li><i class="fa-solid fa-shield-halved"></i> Insured transit</li>
            </ul>
        </div>

        <!-- Luggage-tag quote form -->
        <div class="ag-tag-wrap" data-reveal style="--d:.25s">
            <span class="ag-tag-string" aria-hidden="true"></span>
            <form id="heroQuote" class="ag-tag ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="resultHeroQuote" onsubmit="return false;">
                <?= csrf_field() ?>
                <span class="ag-tag-hole" aria-hidden="true"></span>
                <span class="ag-stamp" aria-hidden="true">FREE<br><small>QUOTE</small></span>

                <div class="ag-tag-head">
                    <span>MOVING PASS</span>
                    <span class="ag-tag-no">No. AM-<?= date('ymd') ?></span>
                </div>

                <div class="ag-tag-route">
                    <label class="ag-tag-field">
                        <small>FROM</small>
                        <input type="text" name="mfrom" placeholder="Navi Mumbai" autocomplete="address-level2">
                    </label>
                    <span class="ag-tag-arrow" aria-hidden="true"><i class="fa-solid fa-truck-fast"></i></span>
                    <label class="ag-tag-field">
                        <small>TO</small>
                        <input type="text" name="mto" placeholder="Anywhere" autocomplete="off">
                    </label>
                </div>

                <div class="ag-tag-rows">
                    <label class="ag-tag-field">
                        <small>PASSENGER NAME</small>
                        <input type="text" name="name" placeholder="Your full name" required autocomplete="name">
                    </label>
                    <label class="ag-tag-field">
                        <small>MOBILE</small>
                        <input type="tel" name="phone" placeholder="10 digit number" required autocomplete="tel" inputmode="numeric">
                    </label>
                    <label class="ag-tag-field">
                        <small>WHAT ARE WE MOVING?</small>
                        <select name="mtype">
                            <option value="">Choose a service</option>
                            <?php foreach ((new \Modules\Services\Models\ServiceModel())->getTitles() as $svcTitle): ?>
                                <option value="<?= esc($svcTitle) ?>"><?= esc($svcTitle) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>

                <button type="submit" class="ag-btn ag-btn-ink ag-btn-block"><span>Get my free quote</span> <i class="fa-solid fa-arrow-right"></i></button>
                <div id="resultHeroQuote" class="ag-form-result"></div>

                <div class="ag-tag-foot">
                    <span class="ag-hand">we'll call you back!</span>
                </div>
            </form>
        </div>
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
