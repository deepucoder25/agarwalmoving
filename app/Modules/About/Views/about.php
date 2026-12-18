<?php
$services = (new \Modules\Services\Models\ServiceModel())->getAll();
$telLink  = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');

$faqs = [
    ['Where is your office?',
     'Our office is at ' . ($address ?? '') . '. You are welcome to visit. Call before you come so someone who can answer your questions is there.'],
    ['How long have you been in business?',
     'We started in ' . ($startYear ?? '2007') . ' with household shifting in Mumbai and Navi Mumbai. The other services were added over the years as customers asked for them.'],
    ['Do you only work in Navi Mumbai?',
     'No. Navi Mumbai is where we are based, and most moves start in Navi Mumbai, Mumbai or Thane. Goods go from here to cities across India and abroad.'],
    ['Can I talk to someone outside office hours?',
     'Yes. The phone is answered at any hour, for new bookings and for updates on a move in progress.'],
];

ob_start();
?>
<h2 id="who-we-are">Who we are</h2>
<p><?= esc($company3 ?? '') ?> is a packing and moving company based in Airoli, Navi Mumbai. We started in <?= esc($startYear ?? '') ?> with household shifting within Mumbai and Navi Mumbai: a family moving from one flat to another, a few streets or a few suburbs away. Over the years, the families we moved asked whether we could also move their office, their car, or their whole household to another state. The service list grew from those requests, one at a time.</p>
<p>Today we do eleven kinds of work, from a single parcel to a full office floor. The common thread is the same as it was at the start: we pack things so they do not break, move them to where they need to go, and tell the customer the truth about price and timing before the work begins.</p>
<p>We are not a national chain with branches in every city. We are a Navi Mumbai company, and most of the moves we handle start within an hour's drive of our office. That is a choice, not a limitation. Knowing the buildings, the roads and the society rules in this part of the city makes the work go better.</p>

<h2 id="what-we-do">What we do</h2>
<p>Our work falls into four groups.</p>
<p><strong>Moving homes.</strong> <a href="<?= site_url('services/home-relocation') ?>">Home relocation</a> within the city, <a href="<?= site_url('services/domestic-shifting') ?>">domestic shifting</a> to other cities and states, and extra care for <a href="<?= site_url('services/fragile-item-moving') ?>">fragile items</a> and <a href="<?= site_url('services/fine-art-moving') ?>">art</a>.</p>
<p><strong>Moving businesses.</strong> <a href="<?= site_url('services/office-relocation') ?>">Office relocation</a> for offices, shops and clinics, and <a href="<?= site_url('services/corporate-shifting') ?>">corporate shifting</a> for companies moving their employees.</p>
<p><strong>Moving vehicles and goods.</strong> <a href="<?= site_url('services/car-transportation') ?>">Car and bike transport</a>, <a href="<?= site_url('services/courier-and-cargo-services') ?>">courier and cargo</a>, and <a href="<?= site_url('services/luggage-delivery') ?>">luggage delivery</a>.</p>
<p><strong>Moving abroad and storing.</strong> <a href="<?= site_url('services/international-moving-services') ?>">International moving</a> with customs paperwork and freight, and <a href="<?= site_url('services/warehouse-storage-services') ?>">warehouse storage</a> for households and businesses.</p>
<p>Each service has its own page with the details: what is included, how it works, and what affects the price.</p>

<h2 id="how-we-work">How we work</h2>
<p>A moving company is judged on moving day, but most of what decides how that day goes happens earlier. These are the habits we keep on every job.</p>
<h3>We look before we quote</h3>
<p>We do not give a final price over the phone for a house or office. Two 2 BHK flats can hold very different amounts of goods, and a price based on a guess tends to grow on the day. The survey is free, takes less than an hour for most homes, and can be done on a video call if a visit is not convenient.</p>
<h3>We write things down</h3>
<p>The quote is in writing, with what is included and what is not. The inventory lists every carton and piece, and you sign it and keep a copy. The terms for insurance, date changes and payment are on our <a href="<?= site_url('terms') ?>">terms page</a> for anyone to read before booking. When something is written down, there is much less to argue about later.</p>
<h3>We tell you when something will not work</h3>
<p>Sometimes a wardrobe will not fit in the new lift, a date is too tight, or a customer is planning to send something that cannot legally go on a truck. It is better to hear that during the survey than on moving day, so we say it early, even when it is not what the customer wants to hear.</p>
<h3>We answer the phone</h3>
<p>Moves do not keep office hours. A truck leaves at night, a customer lands in a new city early in the morning, a building secretary changes the rules the evening before. Our phone is answered at any hour, by people who can look up your move and tell you where it stands.</p>

<h2 id="local-knowledge">Moving in Navi Mumbai, Mumbai and Thane</h2>
<p>Every city has its own moving problems. These are the ones that come up most often in our part of it, and they are worth knowing whoever you book with.</p>
<h3>Housing society rules</h3>
<p>Many housing societies in Navi Mumbai and Mumbai allow shifting only at certain hours, ask for a written request to the secretary, or need the lift to be booked in advance. Some ask for a no-objection letter when a tenant moves out. Ask both societies about their rules at least a week before your date, and get the permission in writing if they give it.</p>
<h3>Older buildings and narrow lanes</h3>
<p>Older buildings in parts of Mumbai and in the older sectors of Navi Mumbai often have small lifts, narrow staircases, or no lift at all. Large sofas and wardrobes may need to be dismantled, or carried down stairs. In some lanes a large truck cannot get close, and goods have to be carried a distance or moved to a smaller vehicle. These things are checked at the survey so they do not become surprises.</p>
<h3>Traffic and timing</h3>
<p>Roads such as the Thane-Belapur Road, the Sion-Panvel Highway and the Eastern Express Highway are slow at peak hours. A move that is planned around the traffic, with loading in the morning and the truck on the road before the evening rush, finishes much sooner than one that hits the worst of it. For intercity moves, leaving the city at the right time can save several hours on the first day.</p>
<h3>The monsoon</h3>
<p>From June to September, heavy rain affects almost every move. Goods need more protection, loading needs cover where possible, and some low-lying roads can flood after a heavy spell. Moves continue through the monsoon, but they need more time and more plastic.</p>
<h3>Parking and loading</h3>
<p>Many buildings have limited space for a truck to stand while it is loaded. In busy areas, the truck may need to park on a service road or wait for a slot. Tell us if your building has a security desk that needs to know about vehicles in advance.</p>

<h2 id="nodes">Moving within and between the three cities</h2>
<p>A lot of our local moves cross from one of the three cities into another: Mumbai to Navi Mumbai, Thane to Navi Mumbai, or the other way round. These moves are short in kilometres but can be long in hours, because they cross the creek and pass through some of the busiest roads in the region.</p>
<p><strong>Within Navi Mumbai</strong>, the nodes such as Airoli, Ghansoli, Kopar Khairane, Vashi, Sanpada, Nerul, Seawoods, Belapur, Kharghar and Panvel are planned sectors with wide internal roads, which makes truck access easier than in much of Mumbai. The older sectors have many low-rise buildings, some without lifts. Newer areas such as Kharghar, Ulwe and parts of Panvel have tall towers with booked service lifts and strict security at the gate.</p>
<p><strong>In Thane</strong>, many newer homes are in large gated complexes along Ghodbunder Road and nearby, where the society usually controls the timing of moves and the use of the service lift. The older parts of the city have more narrow lanes.</p>
<p><strong>In Mumbai</strong>, buildings range from old structures with tiny lifts and steep stairs to new towers. Parking a truck near the building is often the hardest part, especially in the island city and the older suburbs.</p>
<p>For a move between two of the cities, the crossing itself is planned like a short intercity trip: loading timed to avoid the worst traffic, and the unloading crew ready at the other end when the truck arrives. Done this way, most such moves still finish in a day.</p>

<h2 id="what-we-wont-do">What we will not do</h2>
<p>It is sometimes as useful to know what a company will not do as what it will. These are things we will not do on any job.</p>
<ul class="ag-checks">
    <li><strong>Ask you to sign a blank form.</strong> Every consignment note and inventory is filled in before you sign it.</li>
    <li><strong>Add charges at unloading that were not in the quote</strong>, unless items were added or extra work was asked for and agreed.</li>
    <li><strong>Carry items that are unsafe or illegal to transport</strong>, such as gas cylinders, fuel and firecrackers, even if a customer asks us to.</li>
    <li><strong>Promise a delivery date we cannot keep</strong> just to win the booking. If a date is tight, we say so.</li>
    <li><strong>Hide reviews</strong> because they are not flattering.</li>
</ul>
<p>If anyone working on your move asks you to do any of these, call our office number directly.</p>

<h2 id="who-we-move">Who we move</h2>
<p>Most of our customers are families moving house, either within the city or to another city for a job. Many others are students and young professionals with a room's worth of goods, people moving abroad or returning to India, small offices and shops, and companies that pay for their employees' moves.</p>
<p>The size of a job does not change how it is handled. A single bag and a full house both get a written price, a list of what is being moved, and someone to call if anything goes wrong.</p>

<h2 id="reviews">What customers say</h2>
<p>Reviews from people we have moved are on our <a href="<?= site_url('reviews') ?>">reviews page</a>. We publish them as they come in, including those with fewer stars, because a page with only perfect reviews is not useful to anyone deciding whether to trust a mover. If you have moved with us, we would be glad to hear how it went, good or bad.</p>

<h2 id="visit">Visit or contact us</h2>
<p>Our office is at <?= esc($address ?? '') ?>. You can visit to talk about a move, see how we work, or ask questions. Call ahead so someone who can help is there when you arrive.</p>
<p>For a quote, call or WhatsApp <a href="<?= esc($telLink) ?>"><?= esc($phone ?? '') ?></a>, email <a href="<?= esc($mailhtml ?? '#') ?>"><?= esc($mail ?? '') ?></a>, or use the quote form on any page. Tell us what is moving, from where and to where, and we will take it from there.</p>
<?php
$body = ob_get_clean();
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['About us', null]],
    'heading' => 'A moving company from <em>Navi Mumbai</em>, on the road since ' . esc($startYear ?? ''),
    'lead'    => 'We pack, move and store household goods, office equipment and vehicles. Most of our moves start in Mumbai or Navi Mumbai and end anywhere in India, or abroad.',
]) ?>

<?= view('Modules\Template\Views\article', [
    'top'          => view('Modules\Template\Views\photo', ['name' => 'crew-loading-packed-furniture-into-truck', 'alt' => 'Crew member loading packed furniture into a container truck', 'caption' => 'Loading packed furniture into the truck outside a customer\'s building.']),
    'body'         => $body,
    'faqs'         => $faqs,
    'faqTitle'     => 'Questions about us',
    'updated'      => 'December 2026',
    'phone'        => $phone ?? '',
    'whatsapphtml' => $whatsapphtml ?? '',
    'sideTitle'    => 'About us',
    'sidenav'      => [
        ['About us', site_url('about'), 'bi-info-circle-fill', true],
        ['Why choose us', site_url('why-choose-us'), 'bi-award-fill', false],
        ['FAQs', site_url('faqs'), 'bi-chat-square-text-fill', false],
        ['Reviews', site_url('reviews'), 'bi-star-fill', false],
        ['Our services', site_url('services'), 'bi-truck', false],
    ],
]) ?>
