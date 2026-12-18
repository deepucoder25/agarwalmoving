<?php
/*
 * Home page FAQ: a few common questions. The full list is on the FAQs page (About/Views/faqs.php).
 */
$faqs = [
    ['How do I get a quote?',
     'Call or WhatsApp us, or use the quote form on any page, with what is moving, from where and to where. For a house or office we then fix a free survey, at your place or on a video call. For a few bags or a single item, photos and sizes are usually enough to give a price.'],
    ['Can the survey be done on a video call?',
     'Yes. Walk us through each room on a video call, open the cupboards and lofts, and point out anything heavy or fragile. It takes about the same time as a visit and works well for most homes.'],
    ['What decides the price of a move?',
     'Mainly the volume of goods, the distance, and access at both buildings, such as floors, lifts and how close the truck can park. Packing material, extras like appliance removal or unpacking, a car or bike, storage and insurance are added if you need them.'],
    ['How and when do I pay?',
     'A token amount confirms the booking. The balance is paid at loading or before unloading at the destination, as written in your booking. Companies paying for employee moves agree their own terms with us in writing.'],
    ['What does transit insurance cover?',
     'Accidental damage, collision, overturning or fire while the goods are on the road. It does not cover internal mechanical or electrical faults not caused by a knock, or damage inside cartons you packed yourself.'],
    ['What will you not carry?',
     'Gas cylinders, fuel, kerosene, firecrackers and other flammable or hazardous items, cash, jewellery, share certificates and important original documents, perishable food, plants with soil, animals, illegal goods and unlicensed weapons.'],
];
$telLink = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');
?>
<?php if ($faqs): ?>
<section class="ag-sec ag-faq-sec">
    <div class="container ag-faq-grid">
        <div class="ag-faq-side" data-reveal>
            <span class="ag-eyebrow">07 &mdash; FAQ</span>
            <h2>Questions people<br><em>ask before booking.</em></h2>
            <p>Short answers to what we get asked most. The FAQs page has the rest, from storage to moving a car.</p>
            <div class="ag-faq-side-btns">
                <a href="<?= site_url('faqs') ?>" class="ag-btn ag-btn-red"><span>All questions</span> <i class="bi bi-arrow-right"></i></a>
                <?php if (!empty($phone)): ?>
                    <a href="<?= esc($telLink) ?>" class="ag-phone-link">
                        <span class="ag-phone-ring"><i class="bi bi-telephone-fill"></i></span>
                        <span><small>Still not sure?</small><?= esc($phone) ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="ag-faq" data-reveal>
            <?php foreach ($faqs as $i => [$q, $a]): ?>
                <details<?= $i === 0 ? ' open' : '' ?>>
                    <summary><?= esc($q) ?></summary>
                    <div><p><?= esc($a) ?></p></div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<script type="application/ld+json"><?= json_encode([
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => [
        '@type'          => 'Question',
        'name'           => $f[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
    ], $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endif; ?>
