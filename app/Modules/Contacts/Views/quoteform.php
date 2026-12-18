<div class="ag-panel ag-quote-card">
    <h2 class="ag-h3">Get a free quote</h2>
    <p class="ag-muted">Tell us where you are moving. We call back with questions and send the price in writing.</p>
    <form id="quoteform" class="ag-form ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="quoteformresults">
        <?= csrf_field() ?>
        <div class="ag-form-row ag-form-row-keep">
            <div class="ag-field ag-field-ico"><i class="fa-solid fa-user"></i><input type="text" name="name" class="ag-input" placeholder="Your name" required autocomplete="name"></div>
            <div class="ag-field ag-field-ico"><i class="fa-solid fa-phone"></i><input type="tel" name="phone" class="ag-input" placeholder="Mobile number" required autocomplete="tel" inputmode="numeric"></div>
        </div>
        <div class="ag-field ag-field-ico"><i class="fa-solid fa-envelope"></i><input type="email" name="email" class="ag-input" placeholder="Email address" autocomplete="email"></div>
        <div class="ag-field ag-field-ico">
            <i class="fa-solid fa-truck-fast"></i>
            <select name="mtype" class="ag-input">
                <option value="">Choose a service</option>
                <?php foreach ((new \Modules\Services\Models\ServiceModel())->getTitles() as $svcTitle): ?>
                    <option value="<?= esc($svcTitle) ?>"><?= esc($svcTitle) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="ag-form-row ag-form-row-keep">
            <div class="ag-field ag-field-ico"><i class="fa-solid fa-location-dot"></i><input type="text" name="mfrom" class="ag-input" value="<?= esc($city ?? '') ?>" placeholder="From city"></div>
            <div class="ag-field ag-field-ico"><i class="fa-solid fa-map-pin"></i><input type="text" name="mto" class="ag-input" placeholder="To city"></div>
        </div>
        <button type="submit" class="ag-btn ag-btn-red"><span>Get my quote</span> <i class="fa-solid fa-paper-plane"></i></button>
        <p class="ag-form-note"><i class="fa-solid fa-lock"></i> We use your number only to talk about this move.</p>
        <div id="quoteformresults" class="ag-form-result"></div>
    </form>
</div>
