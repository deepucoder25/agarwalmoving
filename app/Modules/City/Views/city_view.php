<?php
$services = (new \Modules\Services\Models\ServiceModel())->getAll();
$city  = esc($cityName);
$state = esc($stateName);
$telLink = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');

$faqs = [
    ["Do you move goods from {$cityName} to Mumbai or Navi Mumbai?",
     "Yes. Moves between {$cityName} and Mumbai or Navi Mumbai work in both directions. Call us with both addresses and the date, and we will explain how the pickup and delivery will be arranged and what it will cost."],
    ["How long does a move between {$cityName} and Mumbai take?",
     "It depends mainly on the road distance and on whether the truck carries only your goods. You get an expected delivery date in writing before the goods are loaded, and a tracking number to check the status."],
    ["Can you move my car or bike to or from {$cityName}?",
     "Yes. Cars travel in covered carriers and bikes can go with your household goods. Existing scratches and the fuel level are noted on an inspection report at pickup and checked again at delivery."],
    ["Is the survey free for a move in {$cityName}?",
     "Yes. If a visit is not practical, the survey can be done on a video call. You walk us through the rooms and we give you a written price based on what we see."],
];
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Locations', site_url('city')], [$stateName, site_url('city/' . $stateSlug)], [$cityName, null]],
    'heading' => 'Packers and movers in <em>' . $city . '</em>',
    'lead'    => 'Moving to or from ' . $cityName . ', ' . $stateName . '? We handle the packing, the truck and the paperwork, with a written price before anything is packed.',
]) ?>

<section class="ag-page">
    <div class="container ag-layout">
        <div class="ag-article">
            <div class="ag-prose ag-article-body">
                <h2 id="moving">Moving to or from <?= $city ?></h2>
                <p><?= esc($company3 ?? '') ?> is a packing and moving company based in Airoli, Navi Mumbai, working since <?= esc($startYear ?? '') ?>. We move homes, offices and vehicles between <?= $city ?> and Mumbai, Navi Mumbai, Thane and other cities in India. The way a move is done is the same wherever it starts or ends: we look at the goods first, give the price in writing, pack everything properly, and deliver to your door.</p>
                <p>If your move starts in <?= $city ?>, call us with the addresses and the date. We will tell you plainly how the pickup will be arranged, what the price includes, and how long the goods are likely to take on the road.</p>

                <h2 id="how">How a move from <?= $city ?> works</h2>
                <ol class="ag-steps">
                    <li><b>Tell us about the move</b>What is moving, from where in <?= $city ?>, to where, and when. Photos on WhatsApp help.</li>
                    <li><b>Free survey and written quote</b>In person or on a video call. The quote lists packing material, labour, transport and any extras.</li>
                    <li><b>Packing and loading</b>Each carton is numbered and listed on an inventory you sign. Furniture is wrapped and dismantled where needed.</li>
                    <li><b>Transport and tracking</b>For moves out of <?= $city ?>, you get an expected delivery date and a tracking number.</li>
                    <li><b>Delivery</b>Goods are unloaded, furniture is placed and put back together, and you check everything against the inventory.</li>
                </ol>

                <h2 id="local-or-long">Local and long-distance moves</h2>
                <p>A move within <?= $city ?> is usually packed and delivered in a day, depending on the amount of goods and the buildings at both ends. A move between <?= $city ?> and another city, or another state, takes longer because the goods spend time on the road. For those, the packing is stronger, the load is tied down for the journey, and the paperwork travels with the truck: a consignment note and the inventory list.</p>
                <p>Transit insurance is available for every move and covers accidental damage, collision, overturning or fire on the road. It is optional and quoted separately. Our <a href="<?= site_url('services/domestic-shifting') ?>">domestic shifting</a> page explains intercity moves in more detail.</p>

                <h2 id="before">Before moving day</h2>
                <ul class="ag-checks">
                    <li>Ask your housing society in <?= $city ?>, and at the new address, about shifting hours, lift booking and any permission letter.</li>
                    <li>Arrange the transfer of your gas connection. Gas cylinders cannot travel in the truck.</li>
                    <li>Defrost the fridge 24 hours ahead and drain the washing machine.</li>
                    <li>Keep cash, jewellery, documents and medicines with you, not on the truck.</li>
                    <li>If a car or bike is going too, keep the fuel under 5 litres and copies of the RC and insurance ready.</li>
                </ul>
            </div>

            <div class="ag-block">
                <h2 class="ag-h2">Services in <em><?= $city ?></em></h2>
                <div class="ag-grid ag-grid-2">
                    <?php foreach ($services as $svc): ?>
                        <a href="<?= site_url('services/' . $svc['slug']) ?>" class="ag-card">
                            <span class="ag-card-ico"><i class="fa-solid <?= esc($svc['icon']) ?>"></i></span>
                            <h3 class="ag-h3"><?= esc($svc['title']) ?></h3>
                            <p><?= esc($svc['blurb']) ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <section class="ag-article-faq" id="faq" aria-labelledby="faq-title">
                <h2 class="ag-h2" id="faq-title">Questions about moving in <?= $city ?></h2>
                <div class="ag-faq">
                    <?php foreach ($faqs as $i => [$q, $a]): ?>
                        <details<?= $i === 0 ? ' open' : '' ?>>
                            <summary><?= esc($q) ?></summary>
                            <div><p><?= esc($a) ?></p></div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </section>

            <?php if (!empty($nearbyCities)): ?>
                <div class="ag-block ag-panel ag-panel-paper ag-panel-flat">
                    <h2 class="ag-h3">Other cities in <?= $state ?></h2>
                    <ul class="ag-chips">
                        <?php foreach ($nearbyCities as $nc):
                            $nName = is_array($nc) ? ($nc['nm'] ?? 'City') : (string) $nc;
                        ?>
                            <li><a href="<?= site_url('city/' . $stateSlug . '/' . city_slug($nName)) ?>" class="ag-chip"><i class="fa-solid fa-location-dot"></i> <?= esc($nName) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="ag-muted"><a href="<?= site_url('city/' . $stateSlug) ?>" class="ag-textlink">All cities in <?= $state ?> <i class="fa-solid fa-arrow-right"></i></a></p>
                </div>
            <?php endif; ?>
        </div>

        <aside class="ag-aside">
            <div class="ag-panel">
                <h2 class="ag-h3">Quote for <?= $city ?></h2>
                <p class="ag-muted">Leave your number and we will call you back with questions and a price.</p>
                <form class="ag-form ajax-form" data-url="<?= site_url('contacts/booking') ?>" data-result="cityquoteresult">
                    <?= csrf_field() ?>
                    <input type="hidden" name="mtype" value="Shifting in <?= esc(mb_substr($cityName, 0, 30)) ?>">
                    <div class="ag-field"><input type="text" name="name" required placeholder="Your name" class="ag-input" autocomplete="name"></div>
                    <div class="ag-field"><input type="tel" name="phone" required placeholder="Mobile number" class="ag-input" autocomplete="tel" inputmode="numeric"></div>
                    <div class="ag-form-row ag-form-row-keep">
                        <div class="ag-field"><input type="text" name="mfrom" value="<?= $city ?>" placeholder="Moving from" class="ag-input"></div>
                        <div class="ag-field"><input type="text" name="mto" placeholder="Moving to" class="ag-input"></div>
                    </div>
                    <div class="ag-field"><textarea name="message" rows="3" maxlength="180" placeholder="What are you moving? (1BHK, 2BHK, car, bike...)" class="ag-input"></textarea></div>
                    <button type="submit" class="ag-btn ag-btn-red"><span>Get free quote</span> <i class="fa-solid fa-arrow-right"></i></button>
                    <div id="cityquoteresult" class="ag-form-result"></div>
                </form>
            </div>
            <div class="ag-cta-card">
                <h2 class="ag-h3">Prefer to talk?</h2>
                <p>Call or send photos of your goods on WhatsApp.</p>
                <a href="<?= esc($telLink) ?>" class="ag-btn ag-btn-gold"><i class="fa-solid fa-phone"></i> <span><?= esc($phone ?? '') ?></span></a>
                <a href="<?= esc($whatsapphtml ?? '#') ?>" target="_blank" rel="noopener" class="ag-btn ag-btn-wa"><i class="fa-brands fa-whatsapp"></i> <span>Ask on WhatsApp</span></a>
            </div>
        </aside>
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
