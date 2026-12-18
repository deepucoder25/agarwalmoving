<?php
$telLink = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Contact', null]],
    'heading' => 'Tell us about <em>your move</em>',
    'lead'    => 'Send the details below, or call. We will ask a few questions about your goods, arrange a survey and send you a written price.',
]) ?>

<section class="ag-page">
    <div class="container">
        <?php if (!empty($success)): ?>
            <div class="ag-alert ag-alert-ok"><i class="fa-solid fa-circle-check"></i><div><?= esc($success) ?></div></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="ag-alert ag-alert-err"><i class="fa-solid fa-triangle-exclamation"></i><div><?= esc($error) ?></div></div>
        <?php endif; ?>

        <div class="ag-split">
            <div class="ag-panel">
                <h2 class="ag-h2">Send an enquiry</h2>
                <p class="ag-muted">Fields marked * are needed. The more you tell us, the closer the first estimate will be.</p>

                <form id="contactform" class="ag-form ajax-form" data-url="<?= site_url('contacts/contact') ?>" data-result="contactformresults">
                    <?= csrf_field() ?>
                    <div class="ag-form-row">
                        <div class="ag-field"><input type="text" name="name" required placeholder="Your name *" class="ag-input" autocomplete="name"></div>
                        <div class="ag-field"><input type="tel" name="phone" required placeholder="Mobile number (10 digits) *" class="ag-input" autocomplete="tel" inputmode="numeric"></div>
                    </div>
                    <div class="ag-form-row">
                        <div class="ag-field"><input type="email" name="email" placeholder="Email address" class="ag-input" autocomplete="email"></div>
                        <div class="ag-field">
                            <select name="service" class="ag-input">
                                <option value="">Service you need</option>
                                <?php foreach ((new \Modules\Services\Models\ServiceModel())->getTitles() as $svcTitle): ?>
                                    <option value="<?= esc($svcTitle) ?>"><?= esc($svcTitle) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="ag-field">
                        <textarea name="message" rows="4" maxlength="180" placeholder="From and to city, date, rough list of items" class="ag-input"></textarea>
                    </div>
                    <button type="submit" class="ag-btn ag-btn-red"><span>Send enquiry</span> <i class="fa-solid fa-paper-plane"></i></button>
                    <div id="contactformresults" class="ag-form-result"></div>
                </form>
            </div>

            <div class="ag-aside">
                <div class="ag-panel ag-panel-paper">
                    <h2 class="ag-h3">Office and phone</h2>
                    <ul class="ag-info">
                        <li><span class="ag-info-ico"><i class="fa-solid fa-location-dot"></i></span><div><b>Address</b><span><?= esc($address ?? '') ?></span></div></li>
                        <li><span class="ag-info-ico"><i class="fa-solid fa-phone"></i></span><div><b>Phone</b><a href="<?= esc($telLink) ?>"><?= esc($phone ?? '') ?></a></div></li>
                        <li><span class="ag-info-ico"><i class="fa-regular fa-envelope"></i></span><div><b>Email</b><a href="<?= esc($mailhtml ?? '') ?>"><?= esc($mail ?? '') ?></a></div></li>
                        <li><span class="ag-info-ico"><i class="fa-regular fa-clock"></i></span><div><b>Hours</b><span><?= esc($workingHours ?? '') ?></span></div></li>
                    </ul>
                </div>

                <div class="ag-cta-card">
                    <h2 class="ag-h3">Prefer WhatsApp?</h2>
                    <p>Send your moving date and a few photos of your goods. It is often the quickest way to get a first estimate.</p>
                    <a href="<?= esc($whatsapphtml ?? '#') ?>" target="_blank" rel="noopener" class="ag-btn ag-btn-wa"><i class="fa-brands fa-whatsapp"></i> <span>Start a WhatsApp chat</span></a>
                </div>
            </div>
        </div>
    </div>
</section>
