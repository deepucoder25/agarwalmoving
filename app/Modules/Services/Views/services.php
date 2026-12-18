<?php
$bySlug = array_column($services, null, 'slug');
$link = fn (string $slug) => '<a href="' . site_url('services/' . $slug) . '">' . esc(mb_strtolower($bySlug[$slug]['title'] ?? $slug)) . '</a>';

$faqs = [
    ['Can I book more than one service for the same move?',
     'Yes, and it is usually simpler. A house move with a car, some storage and a few bags sent ahead can be quoted as one job, with one survey, one contact person and one bill.'],
    ['Do you work outside Mumbai and Navi Mumbai?',
     'Our office is in Airoli, Navi Mumbai, and most moves start in Mumbai, Navi Mumbai or Thane. We deliver to cities and towns across India, and send shipments abroad. For moves that start in another city, call us and we will tell you how it can be arranged.'],
    ['Is the survey free for every service?',
     'Yes. Whether it is a house, an office or a storage job, the survey is free, in person or on a video call. For a single parcel or a few bags, a photo and the sizes are usually enough.'],
    ['Do you charge extra for packing material?',
     'Packing material and labour are part of the quote for moving services. They are listed in the written quote, so you can see what you are paying for.'],
    ['How do I pay?',
     'For a move, a token amount confirms the booking, and the balance is paid at loading or before unloading at the destination, as written in the booking. For companies, the payment terms are agreed in writing at the start.'],
];

ob_start();
?>
<h2 id="choose">Which service do you need?</h2>
<p>Most moves fit one service clearly. Some fall between two, and a few need three or four together. This table is a quick way to find where yours starts.</p>
<div class="ag-table-wrap">
    <table>
        <thead><tr><th>Your situation</th><th>Start with</th></tr></thead>
        <tbody>
            <tr><td>Moving house within Mumbai, Navi Mumbai or Thane</td><td><?= $link('home-relocation') ?></td></tr>
            <tr><td>Moving house to another city or state</td><td><?= $link('domestic-shifting') ?></td></tr>
            <tr><td>A lot of glass, crockery, mirrors or electronics</td><td><?= $link('fragile-item-moving') ?>, with your house move</td></tr>
            <tr><td>Paintings, sculptures or antiques</td><td><?= $link('fine-art-moving') ?></td></tr>
            <tr><td>Moving your office, shop or clinic</td><td><?= $link('office-relocation') ?></td></tr>
            <tr><td>Your company is moving employees between cities</td><td><?= $link('corporate-shifting') ?></td></tr>
            <tr><td>Sending a car or bike to another city</td><td><?= $link('car-transportation') ?></td></tr>
            <tr><td>Moving to another country, or back to India</td><td><?= $link('international-moving-services') ?></td></tr>
            <tr><td>A few boxes, one piece of furniture, or business stock</td><td><?= $link('courier-and-cargo-services') ?></td></tr>
            <tr><td>A student or new joiner with a few suitcases</td><td><?= $link('luggage-delivery') ?></td></tr>
            <tr><td>Goods that need to be kept somewhere for a while</td><td><?= $link('warehouse-storage-services') ?></td></tr>
        </tbody>
    </table>
</div>
<p>If you are not sure, call us and describe the move in a sentence or two. We will tell you which service fits, and if it is something we do not do, we will say so.</p>

<h2 id="combining">Moves that need more than one service</h2>
<p>Real moves are often a mix. A few combinations come up again and again.</p>
<h3>House move with a car</h3>
<p>A family moving from Navi Mumbai to Bengaluru usually has a household and at least one vehicle. The household goes by truck, the car goes in a covered carrier, and both are planned around the date the family needs to arrive. Booking them together means one survey and one point of contact for both.</p>
<h3>Move with a gap in between</h3>
<p>When the old flat has to be handed over before the new one is ready, the goods are packed, stored for the gap, and delivered later. Storage for a few days or weeks is common, especially at month-end when lease dates clash.</p>
<h3>Bags first, household later</h3>
<p>Someone joining a new job often goes ahead with a few bags, lives in temporary accommodation, and sends for the household once they have found a flat. That is luggage delivery now and a domestic shift later, often a month or two apart.</p>
<h3>Moving abroad, storing the rest</h3>
<p>For a posting of a year or two, people often send some things abroad, store the furniture in Navi Mumbai, and sell the rest. That is international moving and storage on the same packing day.</p>
<h3>Office move with records to archive</h3>
<p>When an office moves, old files and spare furniture can go to storage instead of the new premises, which keeps the new office uncluttered from the first day.</p>

<h2 id="same-process">What stays the same, whichever service you book</h2>
<p>Each service has its own details, explained on its page. But a few things are the same for every booking, and they are the parts that decide whether a move feels under control.</p>
<ol class="ag-steps">
    <li><b>A free survey</b>We look at what is moving before giving a price, in person or on a video call. Quotes based on a phone call alone are guesses, and guesses tend to grow on moving day.</li>
    <li><b>The price in writing</b>The quote lists what is included and what is not. If something changes, the quote is revised before the move, not at unloading.</li>
    <li><b>An inventory you sign</b>Every carton and piece is numbered and listed. You keep a copy. It is how you check at delivery that everything arrived.</li>
    <li><b>A tracking number</b>For anything leaving the city, you get a consignment number to check on the <a href="<?= site_url('tracking') ?>">tracking page</a>, and you can always call for an update.</li>
    <li><b>A clear claims process</b>If something is damaged, note it on the delivery copy and tell us within 48 hours. The rules are written in our <a href="<?= site_url('terms') ?>">terms</a>, not decided after the fact.</li>
</ol>

<h2 id="pricing">How pricing works across services</h2>
<p>Every service is priced from the same few things, in different proportions.</p>
<div class="ag-table-wrap">
    <table>
        <thead><tr><th>Service</th><th>What mostly drives the price</th></tr></thead>
        <tbody>
            <tr><td>Home and domestic moves</td><td>Volume of goods, distance, floor and lift access, extras such as appliance removal</td></tr>
            <tr><td>Fragile and fine art</td><td>Number of pieces, packing material, crating</td></tr>
            <tr><td>Office and corporate</td><td>Workstations and equipment, timing (nights and weekends), building access</td></tr>
            <tr><td>Car and bike transport</td><td>Distance, vehicle size, covered carrier</td></tr>
            <tr><td>International</td><td>Volume, sea or air, destination, what is included at the other end</td></tr>
            <tr><td>Courier, cargo and luggage</td><td>Weight or size, distance, speed</td></tr>
            <tr><td>Storage</td><td>Space used, length of storage, handling in and out</td></tr>
        </tbody>
    </table>
</div>
<p>Insurance is optional for every service and quoted separately. Taxes are shown on the quote. The home page has a <a href="<?= site_url('/') ?>">rough price table</a> for house moves to give you a sense of the range, but your own figure comes from the survey.</p>

<h2 id="not-carried">What we do not carry, in any service</h2>
<p>Some items are not carried in any of our services, for safety and because vehicles are checked at state borders:</p>
<ul class="ag-checks">
    <li>Gas cylinders, fuel, kerosene, firecrackers and other flammable or hazardous items.</li>
    <li>Cash, jewellery, share certificates and important original documents.</li>
    <li>Perishable food, plants with soil, animals, illegal goods and unlicensed weapons.</li>
</ul>
<p>Keep valuables and important papers with you on moving day. For anything else you are unsure about, ask at the survey.</p>

<h2 id="where">Where we work</h2>
<p>Our office is at Sector 20 B, Airoli, Navi Mumbai. Most of our moves start in Navi Mumbai, Mumbai and Thane, and go to other parts of the same cities or to cities across India. We also send household goods, cargo and luggage abroad, and handle moves back to India.</p>
<p>The <a href="<?= site_url('city') ?>">locations page</a> lists the states and cities we deliver to. If your city is not listed, ask anyway.</p>

<h2 id="timing">Picking a moving date</h2>
<p>The date you choose affects how easy the move is, and sometimes the price. A few patterns hold every year in Mumbai and Navi Mumbai.</p>
<p><strong>Month-end is the busiest time.</strong> Most leases start and end on the 1st, and many job transfers take effect at the start of a month, so the last week of every month is crowded. If your dates are flexible, the middle of the month is easier to book and less rushed.</p>
<p><strong>The monsoon needs more planning.</strong> From June to September, heavy rain can flood roads, slow down traffic and make loading harder. Moves still happen, but packing needs extra protection against water, and it is wise to keep a day in hand for intercity deliveries. Mattresses, sofas and cartons are sealed more carefully, and loading happens under cover where possible.</p>
<p><strong>School admission season fills up early.</strong> April to June is busy with families moving before the new school year. Book a few weeks ahead if your move falls in this period.</p>
<p><strong>Festival weeks are short on time.</strong> Around Diwali, Ganesh Chaturthi and other major festivals, roads are crowded in some areas, and some housing societies restrict shifting. Check with your building before fixing a date near a festival.</p>
<p><strong>Weekends suit offices, weekdays suit homes.</strong> Offices often prefer weekends so work is not disrupted. For homes, weekdays are often easier because lifts and parking are less busy, though it depends on your building's rules.</p>

<h2 id="before-you-call">What to have ready before you call</h2>
<p>You do not need everything sorted to ask for a quote, but a few details help us give you a useful answer in the first conversation:</p>
<ul class="ag-checks">
    <li>The pickup and delivery addresses, at least the area and city.</li>
    <li>The floor at both ends, and whether there is a working lift big enough for furniture.</li>
    <li>A rough idea of what is moving, such as "2 BHK, fully furnished" or "three suitcases and a box of books".</li>
    <li>Your preferred date, and whether it is fixed or flexible.</li>
    <li>Anything unusual: a piano, a large aquarium, a heavy safe, very large paintings, a car or bike.</li>
    <li>Any rules you already know about at either building, such as shifting hours.</li>
</ul>
<p>With these, we can usually tell you on the first call which service fits, what the survey will need to look at, and when we can do it.</p>

<h2 id="get-quote">Getting a quote</h2>
<p>The quickest way is to call or WhatsApp us with three things: what is moving, from where, and to where. Photos of the rooms or items help a lot. For a house or office, we then fix a time for the survey. For smaller shipments, a price can often be given the same day from the photos and sizes.</p>
<p>You can also use the quote form on any page. We call back to understand the move, and then send the price in writing.</p>
<?php
$body = ob_get_clean();
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Services', null]],
    'heading' => 'Packing, moving and storage <em>services</em>',
    'lead'    => 'Eleven services for homes, offices, vehicles and businesses, from Navi Mumbai to anywhere in India and abroad. Pick the one closest to your move, or read on to see how they fit together.',
]) ?>

<section class="ag-page ag-page-top">
    <div class="container">
        <div class="ag-grid ag-grid-3 ag-article-lead-grid">
            <?php foreach ($services as $srv): ?>
                <article class="ag-card">
                    <span class="ag-card-ico"><i class="fa-solid <?= esc($srv['icon']) ?>"></i></span>
                    <h2 class="ag-h3"><a href="<?= site_url('services/' . $srv['slug']) ?>"><?= esc($srv['title']) ?></a></h2>
                    <p><?= esc($srv['desc']) ?></p>
                    <ul class="ag-checks">
                        <?php foreach ($srv['features'] as $f): ?>
                            <li><?= esc($f) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="ag-card-foot">
                        <a href="<?= site_url('services/' . $srv['slug']) ?>" class="ag-btn ag-btn-ghost ag-btn-sm"><span>Read more</span></a>
                        <button type="button" class="ag-btn ag-btn-red ag-btn-sm" data-bs-toggle="modal" data-bs-target="#qteModal"><span>Get a quote</span> <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= view('Modules\Template\Views\article', [
    'top'          => view('Modules\Template\Views\photo', ['name' => 'crew-with-packed-furniture-and-paperwork', 'alt' => 'Crew member and customer with packed furniture and the move paperwork', 'caption' => 'Going through the paperwork with the customer before loading.']),
    'body'         => $body,
    'faqs'         => $faqs,
    'faqTitle'     => 'Questions about our services',
    'updated'      => 'December 2026',
    'phone'        => $phone ?? '',
    'whatsapphtml' => $whatsapphtml ?? '',
]) ?>
