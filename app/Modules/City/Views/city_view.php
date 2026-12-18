<?php
$services = (new \Modules\Services\Models\ServiceModel())->getAll();
$city  = esc($cityName);
$state = esc($stateName);
$inMumbai = ($stateSlug ?? '') === 'mumbai'; // Mumbai ke areas: local move wali wording
$placeWord = $inMumbai ? 'areas' : 'cities';
$telLink = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');

$faqs = $inMumbai ? [
    ["Do you shift homes within {$cityName} or to another part of Mumbai?",
     "Yes. We do local moves within {$cityName}, to other areas of Mumbai, and to Navi Mumbai and Thane. Call us with both addresses and the date, and we will explain how the day will be planned and what it will cost."],
    ["How long does a local move from {$cityName} take?",
     "A local move in Mumbai is usually packed and delivered the same day. The time depends on how much is moving, whether both buildings have a working lift, and traffic on the way. We tell you the plan for the day when we give the quote."],
] : [
    ["Do you move goods from {$cityName} to Mumbai or Navi Mumbai?",
     "Yes. Moves between {$cityName} and Mumbai or Navi Mumbai work in both directions. Call us with both addresses and the date, and we will explain how the pickup and delivery will be arranged and what it will cost."],
    ["How long does a move between {$cityName} and Mumbai take?",
     "It depends mainly on the road distance and on whether the truck carries only your goods. You get an expected delivery date in writing before the goods are loaded, and a tracking number to check the status."],
];
$faqs = array_merge($faqs, [
    ["Can you move my car or bike to or from {$cityName}?",
     "Yes. Cars travel in covered carriers and bikes can go with your household goods. Existing scratches and the fuel level are noted on an inspection report at pickup and checked again at delivery."],
    ["Is the survey free for a move in {$cityName}?",
     "Yes. If a visit is not practical, the survey can be done on a video call. You walk us through the rooms and we give you a written price based on what we see."],
]);
?>
<section class="ag-chero">
    <span class="ag-chero-mark" aria-hidden="true"><?= $city ?></span>
    <div class="container ag-chero-grid">
        <div class="ag-chero-copy">
            <nav class="ag-chero-tag" aria-label="Breadcrumb">
                <ol>
                    <li><a href="<?= site_url('/') ?>"><i class="fa-solid fa-house"></i> Home</a></li>
                    <li><a href="<?= site_url('city') ?>">Locations</a></li>
                    <li><span class="ag-chero-crumb"><?= $state ?></span></li>
                    <li aria-current="page"><i class="fa-solid fa-location-dot"></i> <?= $city ?></li>
                </ol>
            </nav>
            <h1>Packers and movers in
                <span class="ag-scribble"><?= $city ?>
                    <svg viewBox="0 0 300 24" preserveAspectRatio="none" aria-hidden="true"><path d="M3,16 C60,6 120,4 180,10 S270,20 297,8"/></svg>
                </span>
            </h1>
            <p class="ag-chero-lead">Moving <?= $inMumbai ? 'within or out of' : 'to or from' ?> <?= $city ?>? We handle the packing, the truck and the paperwork, with a written price before anything is packed.</p>

            <ul class="ag-chero-cards">
                <li><span><i class="fa-solid fa-clipboard-list"></i></span><b>Free survey</b><small>At home or video</small></li>
                <li><span><i class="fa-solid fa-file-invoice"></i></span><b>Written quote</b><small>Every cost listed</small></li>
                <li><span><i class="fa-solid fa-shield-halved"></i></span><b>Insured transit</b><small>Optional cover</small></li>
            </ul>

            <div class="ag-chero-actions">
                <a href="<?= esc($telLink) ?>" class="ag-phone-link">
                    <span class="ag-phone-ring"><i class="fa-solid fa-phone"></i></span>
                    <span><small>Talk to a human</small><?= esc($phone ?? '') ?></span>
                </a>
                <a href="<?= esc($whatsapphtml ?? '#') ?>" target="_blank" rel="noopener" class="ag-btn ag-btn-wa"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp photos</span></a>
            </div>
        </div>
        <div class="ag-chero-form">
            <?= view('Modules\Contacts\Views\quoteform', ['city' => $cityName]) ?>
        </div>
    </div>
</section>
<?php // Breadcrumb trail for search engines only (no visible breadcrumb on this page) ?>
<script type="application/ld+json"><?= json_encode([
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => site_url('city')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $stateName, 'item' => site_url('city/' . $stateSlug)],
        ['@type' => 'ListItem', 'position' => 4, 'name' => $cityName, 'item' => (string) current_url()],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>

<?php /* ---------- 1. Intro + what the price covers ---------- */ ?>
<section class="ag-cv ag-cv-intro">
    <div class="container ag-cv-split">
        <div class="ag-cv-copy">
            <span class="ag-eyebrow">About the move</span>
            <h2 class="ag-cv-title" id="moving">Moving <?= $inMumbai ? 'within or out of' : 'to or from' ?> <em><?= $city ?></em></h2>
            <p><?= esc($company3 ?? '') ?> is a packing and moving company based in Airoli, Navi Mumbai, working since <?= esc($startYear ?? '') ?>. <?php if ($inMumbai): ?>We shift homes and offices within <?= $city ?>, to other parts of Mumbai, and to Navi Mumbai, Thane and other cities in India.<?php else: ?>We move homes, offices and vehicles between <?= $city ?> and Mumbai, Navi Mumbai, Thane and other cities in India.<?php endif; ?></p>
            <p>The way a move is done is the same wherever it starts or ends: we look at the goods first, give the price in writing, pack everything properly, and deliver to your door. Call us with the addresses and the date, and we will tell you plainly how the pickup will be arranged and what the price includes.</p>
        </div>
        <div class="ag-cv-card">
            <h3 class="ag-h3"><i class="fa-solid fa-file-invoice"></i> What the written quote covers</h3>
            <ul class="ag-checks">
                <li>Packing material: cartons, bubble wrap, stretch film</li>
                <li>Packing at <?= $city ?> and unpacking at the new place</li>
                <li>Loading, transport and unloading</li>
                <li>Furniture taken apart and put back together</li>
                <li>A numbered inventory list you sign at loading</li>
            </ul>
            <p class="ag-cv-note"><i class="fa-solid fa-circle-info"></i> Transit insurance is optional and quoted separately.</p>
        </div>
    </div>
</section>

<?php /* ---------- Numbers band ---------- */ ?>
<section class="ag-cv-stats" aria-label="About us in numbers">
    <div class="container">
        <ul>
            <li><b><?= esc($startYear ?? '') ?></b><span>Working since</span></li>
            <li><b><?= esc($experience ?? '') ?></b><span>Years of moving</span></li>
            <li><b><?= count($services) ?></b><span>Services</span></li>
            <li><b>24x7</b><span>Open for calls</span></li>
        </ul>
    </div>
</section>

<?php /* ---------- 2. Steps ---------- */ ?>
<section class="ag-cv ag-cv-steps">
    <div class="container">
        <div class="ag-cv-head">
            <span class="ag-eyebrow">Step by step</span>
            <h2 class="ag-cv-title" id="how">How a move from <em><?= $city ?></em> works</h2>
        </div>
        <ol class="ag-cv-timeline">
            <li><span class="ag-cv-num">01</span><b>Tell us about the move</b><p>What is moving, from where in <?= $city ?>, to where, and when. Photos on WhatsApp help.</p></li>
            <li><span class="ag-cv-num">02</span><b>Free survey and quote</b><p>In person or on a video call. The quote lists packing material, labour, transport and any extras.</p></li>
            <li><span class="ag-cv-num">03</span><b>Packing and loading</b><p>Each carton is numbered and listed on an inventory you sign. Furniture is wrapped.</p></li>
            <li><span class="ag-cv-num">04</span><b>Transport and tracking</b><p>For moves out of <?= $city ?>, you get an expected delivery date and a tracking number.</p></li>
            <li><span class="ag-cv-num">05</span><b>Delivery</b><p>Goods are unloaded and placed, and you check everything against the inventory.</p></li>
        </ol>
    </div>
</section>

<?php /* ---------- Photos from our moves ---------- */ ?>
<section class="ag-cv">
    <div class="container">
        <div class="ag-cv-head">
            <span class="ag-eyebrow">Photos</span>
            <h2 class="ag-cv-title">From our moves</h2>
        </div>
        <div class="ag-cv-photos">
            <?= view('Modules\Template\Views\photo', ['name' => 'fridge-and-wrapped-furniture-in-truck', 'alt' => 'Refrigerator carton and wrapped furniture loaded side by side in a truck', 'caption' => 'Fridge and furniture loaded upright', 'class' => 'ag-photo-tall']) ?>
            <?= view('Modules\Template\Views\photo', ['name' => 'packed-cartons-ready-at-home', 'alt' => 'Labelled cartons stacked in a home before loading', 'caption' => 'Cartons labelled and stacked', 'class' => 'ag-photo-tall']) ?>
            <?= view('Modules\Template\Views\photo', ['name' => 'wrapped-goods-and-bubble-wrap-in-truck', 'alt' => 'Wrapped bundles and rolls of bubble wrap inside a truck', 'caption' => 'Wrapped goods in the truck', 'class' => 'ag-photo-tall']) ?>
            <?= view('Modules\Template\Views\photo', ['name' => 'furniture-wrapped-in-stretch-film', 'alt' => 'A piece of furniture wrapped in corrugated sheet and stretch film', 'caption' => 'Furniture wrapped in stretch film', 'class' => 'ag-photo-tall']) ?>
        </div>
    </div>
</section>

<?php /* ---------- 3. Services ---------- */ ?>
<section class="ag-cv">
    <div class="container">
        <div class="ag-cv-head ag-cv-head-row">
            <div>
                <span class="ag-eyebrow">What we do</span>
                <h2 class="ag-cv-title">Services in <em><?= $city ?></em></h2>
            </div>
            <a href="<?= site_url('services') ?>" class="ag-textlink">All services <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="ag-cv-services">
            <?php foreach ($services as $svc): ?>
                <a href="<?= site_url('services/' . $svc['slug']) ?>" class="ag-cv-svc">
                    <span class="ag-cv-svc-ico"><i class="fa-solid <?= esc($svc['icon']) ?>"></i></span>
                    <span class="ag-cv-svc-txt"><b><?= esc($svc['title']) ?></b><small><?= esc($svc['blurb']) ?></small></span>
                    <i class="fa-solid fa-arrow-right ag-cv-svc-go" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php /* ---------- Content: what decides the price ---------- */ ?>
<section class="ag-cv">
    <div class="container ag-cv-prose">
        <div class="ag-cv-prose-side">
            <span class="ag-eyebrow">Pricing</span>
            <h2 class="ag-cv-title" id="price">What decides the price of a move from <em><?= $city ?></em></h2>
            <div class="ag-cv-tip">
                <i class="fa-solid fa-circle-info"></i>
                <p>Send photos of each room on WhatsApp before the survey. It gives a closer first estimate.</p>
            </div>
        </div>
        <div class="ag-cv-prose-body">
            <p>There is no fixed rate for a move. Two families leaving the same building in <?= $city ?> on the same day can get very different quotes, and both can be fair. The price comes from a few things we can see during the survey.</p>
            <p>The biggest one is how much is moving. A 1BHK with a bed, a fridge, a washing machine and twenty cartons fits in a small truck, and a crew can pack it in a few hours. A 3BHK with wardrobes, a dining set and a full kitchen needs a bigger truck, more packing material and more people.</p>
            <?php if ($inMumbai): ?>
                <p>Distance comes next. Shifting from <?= $city ?> to another part of Mumbai is priced as a local move and is usually done in a day. Going to Pune or Nashik adds fuel, tolls and the driver's time, and a move to another state adds days on the road.</p>
            <?php else: ?>
                <p>Distance comes next. A move from <?= $city ?> to Mumbai or Pune is priced on the road distance, the tolls on the way and the time the truck and driver are away. A move to another state adds more days on the road.</p>
            <?php endif; ?>
            <p>Then there are the buildings at both ends. If the lift is small or not working, the crew carries furniture down the stairs, and that takes longer. The same happens when the truck has to park far from the gate. Tell us about this before the survey, so it goes into the quote and does not come up on the day.</p>
            <p>A few costs are kept separate because not everyone needs them: a technician to take down and refit an AC or a wall-mounted TV, transit insurance, storage if the new home is not ready, and carrying a car or bike. Each one is its own line in the written quote, so you can see what you are paying for and leave out what you do not need.</p>
        </div>
    </div>
</section>

<?php /* ---------- Why us (shared widget) ---------- */ ?>
<?= view('Modules\Home\Views\why_choose_widget', ['eyebrow' => 'Why us']) ?>

<?php /* ---------- 4. Local vs long distance + checklist ---------- */ ?>
<section class="ag-cv ag-cv-tint">
    <div class="container ag-cv-duo">
        <div class="ag-cv-dark" id="local-or-long">
            <span class="ag-eyebrow ag-eyebrow-gold">Distance</span>
            <h2 class="ag-cv-title">Local and long-distance moves</h2>
            <p>A move within <?= $city ?> is usually packed and delivered in a day, depending on the amount of goods and the buildings at both ends.</p>
            <p>A move to another city or state takes longer because the goods spend time on the road. The packing is stronger, the load is tied down for the journey, and the paperwork travels with the truck: a consignment note and the inventory list.</p>
            <a href="<?= site_url('services/domestic-shifting') ?>" class="ag-textlink">About domestic shifting <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="ag-cv-card ag-cv-list" id="before">
            <span class="ag-eyebrow">Checklist</span>
            <h2 class="ag-cv-title">Before moving day</h2>
            <ul class="ag-checks">
                <li>Ask your housing society in <?= $city ?>, and at the new address, about shifting hours, lift booking and any permission letter.</li>
                <li>Arrange the transfer of your gas connection. Gas cylinders cannot travel in the truck.</li>
                <li>Defrost the fridge 24 hours ahead and drain the washing machine.</li>
                <li>Keep cash, jewellery, documents and medicines with you, not on the truck.</li>
                <li>If a car or bike is going too, keep the fuel under 5 litres and copies of the RC and insurance ready.</li>
            </ul>
        </div>
    </div>
</section>

<?php /* ---------- Content: moving in the monsoon ---------- */ ?>
<section class="ag-cv">
    <div class="container ag-cv-media">
        <div class="ag-cv-prose-body">
            <span class="ag-eyebrow">Monsoon</span>
            <h2 class="ag-cv-title" id="monsoon">Shifting in <em><?= $city ?></em> during the rains</h2>
            <p>The monsoon in Maharashtra usually runs from June to September. People still move in those months, but the move needs a little more planning.</p>
            <p>Rain is hardest on cardboard. A carton left in the rain for a few minutes goes soft at the corners and can give way once other cartons are stacked on it. In the wet months, mattresses and sofas should go into plastic covers, and cartons with clothes, books or electronics need an extra layer of stretch film. Ask for a closed truck. A tarpaulin on an open truck can work loose on the way.</p>
            <p>Wooden furniture needs the opposite care. If it is already damp, wrapping it tightly in plastic traps the moisture and mould can start. It should be wiped dry before it is wrapped, and unwrapped soon after it reaches the new home.</p>
            <p>Keep a back-up date. If the India Meteorological Department puts your area on an orange or red alert for moving day, it is usually better to move the date. With 48 hours' notice, the date can be changed at no charge.</p>
            <a href="<?= site_url('blog/moving-house-in-the-mumbai-monsoon') ?>" class="ag-textlink">Read our monsoon moving guide <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <figure class="ag-cv-figure">
            <picture>
                <source media="(max-width: 575px)" srcset="<?= base_url('assets/uploads/blog/monsoon-move-goods-wrapped-in-plastic-in-truck-sm.webp') ?>" width="600" height="315">
                <img src="<?= base_url('assets/uploads/blog/monsoon-move-goods-wrapped-in-plastic-in-truck.webp') ?>" alt="Bundles wrapped in plastic and a roll of bubble wrap loaded in a closed truck" width="1200" height="630" loading="lazy" decoding="async">
            </picture>
        </figure>
    </div>
</section>

<?php /* ---------- Reviews (shared widget, hides itself when there are none) ---------- */ ?>
<?= view('Modules\Home\Views\reviews_widget', ['reviews' => $reviews ?? [], 'eyebrow' => 'Reviews']) ?>

<?php /* ---------- 5. FAQ ---------- */ ?>
<section class="ag-cv" id="faq">
    <div class="container ag-cv-faq">
        <div class="ag-cv-faq-side">
            <span class="ag-eyebrow">FAQ</span>
            <h2 class="ag-cv-title" id="faq-title">Questions about moving in <em><?= $city ?></em></h2>
            <p>Not answered here? Call us or send a message on WhatsApp.</p>
            <div class="ag-cv-faq-btns">
                <a href="<?= esc($telLink) ?>" class="ag-btn ag-btn-red"><i class="fa-solid fa-phone"></i> <span><?= esc($phone ?? '') ?></span></a>
                <a href="<?= esc($whatsapphtml ?? '#') ?>" target="_blank" rel="noopener" class="ag-btn ag-btn-wa"><i class="fa-brands fa-whatsapp"></i> <span>WhatsApp</span></a>
            </div>
        </div>
        <div class="ag-faq">
            <?php foreach ($faqs as $i => [$q, $a]): ?>
                <details<?= $i === 0 ? ' open' : '' ?>>
                    <summary><?= esc($q) ?></summary>
                    <div><p><?= esc($a) ?></p></div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php /* ---------- 6. Other areas ---------- */ ?>
<?php if (!empty($nearbyCities)): ?>
    <section class="ag-cv ag-cv-tint ag-cv-last">
        <div class="container">
            <div class="ag-cv-head ag-cv-head-row">
                <div>
                    <span class="ag-eyebrow">Nearby</span>
                    <h2 class="ag-cv-title">Other <?= $placeWord ?> in <em><?= $state ?></em></h2>
                </div>
                <a href="<?= site_url('city/' . $stateSlug) ?>" class="ag-textlink">All <?= $placeWord ?> in <?= $state ?> <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="ag-loc<?= $inMumbai ? '' : ' ag-loc-alt' ?>">
                <ul class="ag-loc-boxes">
                    <?php foreach ($nearbyCities as $nc):
                        $nName = is_array($nc) ? ($nc['nm'] ?? 'City') : (string) $nc;
                    ?>
                        <li><a href="<?= site_url('city/' . $stateSlug . '/' . city_slug($nName)) ?>"><span class="ag-loc-pin"><i class="fa-solid fa-location-dot"></i></span><span class="ag-loc-txt"><?= esc($nName) ?></span><i class="fa-solid fa-arrow-right ag-loc-go" aria-hidden="true"></i></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>
<?php endif; ?>

<script type="application/ld+json"><?= json_encode([
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => [
        '@type'          => 'Question',
        'name'           => $f[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
    ], $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
