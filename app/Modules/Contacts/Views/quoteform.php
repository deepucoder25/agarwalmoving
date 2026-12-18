<?php
/**
 * Luggage-tag quote form ("Moving pass").
 * Used on the home page hero (slider.php) and on every city page (city_view.php).
 * $city  optional: pre-fills the FROM field, e.g. "Bandra".
 */
?>
<div class="ag-tag-wrap ag-d25" data-reveal>
    <span class="ag-tag-string" aria-hidden="true"></span>
    <form id="heroQuote" class="ag-tag ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="resultHeroQuote">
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
                <input type="text" name="mfrom"<?= !empty($city) ? ' value="' . esc($city) . '"' : '' ?> placeholder="Navi Mumbai" autocomplete="address-level2">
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
