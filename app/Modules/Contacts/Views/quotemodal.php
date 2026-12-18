<div class="modal fade ag-modal" id="qteModal" tabindex="-1" aria-labelledby="qteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="ag-modal-head">
                <div>
                    <h2 id="qteModalTitle">Get a free quote</h2>
                    <p>We call back with questions, then send the price in writing.</p>
                </div>
                <button type="button" class="ag-modal-x" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="ag-modal-body">
                <form id="quotemodal" class="ag-form ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="resultquotemodal">
                    <?= csrf_field() ?>
                    <div class="ag-form-row">
                        <div class="ag-field ag-field-ico"><i class="fa-solid fa-user"></i><input type="text" class="ag-input" name="name" placeholder="Your name" required autocomplete="name"></div>
                        <div class="ag-field ag-field-ico"><i class="fa-solid fa-phone"></i><input type="tel" class="ag-input" name="phone" placeholder="Mobile number (10 digits)" required autocomplete="tel" inputmode="numeric"></div>
                    </div>
                    <div class="ag-field ag-field-ico"><i class="fa-solid fa-envelope"></i><input type="email" class="ag-input" name="email" placeholder="Email address" autocomplete="email"></div>
                    <div class="ag-form-row ag-form-row-keep">
                        <div class="ag-field ag-field-ico"><i class="fa-solid fa-location-dot"></i><input type="text" class="ag-input" name="mfrom" placeholder="From city"></div>
                        <div class="ag-field ag-field-ico"><i class="fa-solid fa-map-pin"></i><input type="text" class="ag-input" name="mto" placeholder="To city"></div>
                    </div>
                    <div class="ag-field ag-field-ico">
                        <i class="fa-solid fa-truck-fast"></i>
                        <select class="ag-input" name="mtype">
                            <option value="">Choose a service</option>
                            <?php foreach ((new \Modules\Services\Models\ServiceModel())->getTitles() as $svcTitle): ?>
                                <option value="<?= esc($svcTitle) ?>"><?= esc($svcTitle) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="ag-field ag-field-ico"><i class="fa-solid fa-comment-dots"></i><textarea name="message" rows="3" maxlength="180" class="ag-input" placeholder="Anything we should know (floor, lift, big items)"></textarea></div>
                    <div class="ag-modal-actions">
                        <button type="submit" class="ag-btn ag-btn-red"><span>Get my free quote</span> <i class="fa-solid fa-paper-plane"></i></button>
                        <button type="reset" class="ag-btn ag-btn-gold" data-clear-result="resultquotemodal"><span>Clear</span></button>
                    </div>
                    <div id="resultquotemodal" class="ag-form-result"></div>
                </form>
            </div>
        </div>
    </div>
</div>
