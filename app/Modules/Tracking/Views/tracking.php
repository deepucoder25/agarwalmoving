<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Track shipment', null]],
    'heading' => 'Track your <em>shipment</em>',
    'lead'    => 'Enter the tracking ID or LR number from your receipt to see where your goods are.',
]) ?>

<section class="ag-page">
    <div class="container ag-narrow">
        <div class="ag-panel ag-block">
            <h2 class="ag-h3">Find your consignment</h2>
            <p class="ag-muted">The number is printed on the lorry receipt (LR) we give you on loading day.</p>

            <form id="trackingForm" class="ag-track-form" data-url="<?= site_url('tracking/track') ?>" novalidate>
                <?= csrf_field() ?>
                <div class="ag-field ag-field-ico">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="trackingInput" name="trackingNumber" class="ag-input" placeholder="Tracking ID or LR number" required autocomplete="off">
                </div>
                <button class="ag-btn ag-btn-red" type="submit"><span>Track</span> <i class="fa-solid fa-arrow-right"></i></button>
            </form>

            <div id="trackingLoader" class="ag-loading is-hidden" role="status">
                <span class="ag-spinner" aria-hidden="true"></span>
                <p>Looking up your shipment...</p>
            </div>
            <div id="trackingError" class="ag-alert ag-alert-err ag-track-msg is-hidden" role="alert"></div>
        </div>

        <div id="trackingResult" class="ag-block is-hidden" aria-live="polite">
            <div class="ag-panel ag-block">
                <div class="ag-track-head">
                    <div>
                        <small>Tracking number</small>
                        <p class="ag-track-no" id="resLrNo">-</p>
                    </div>
                    <span class="ag-status">In our records</span>
                </div>
                <div class="ag-facts">
                    <div><small>Customer</small><b id="resCustomer">-</b></div>
                    <div><small>From</small><b id="resFrom">-</b></div>
                    <div><small>To</small><b id="resTo">-</b></div>
                    <div><small>Expected delivery</small><b id="resDeliveryDate">-</b></div>
                </div>
            </div>

            <div class="ag-block ag-panel">
                <h2 class="ag-h3"><i class="fa-solid fa-clock-rotate-left"></i> Updates</h2>
                <ol id="timelineList" class="ag-tl"></ol>
            </div>
        </div>
    </div>
</section>
