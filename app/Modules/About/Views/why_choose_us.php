<?php
$faqs = [
    ['Why is your quote higher than another company\'s?',
     'Compare what each quote includes. Differences usually come from packing material, the number of packers, a dedicated or shared truck, insurance, and taxes. A quote that leaves some of these out looks cheaper until moving day. Send us the other quote and we will tell you honestly where the difference is.'],
    ['Do you match lower prices?',
     'We do not match prices without knowing what the other quote includes. If another company is offering the same service for less, it may be the better choice for you. If it is offering less for less, we will point that out.'],
    ['What if something goes wrong during my move?',
     'Call us. Most problems, such as a delay on the road or a building refusing entry, can be sorted out quickly if we hear about them early. For damage, note it on the delivery copy and tell us within 48 hours, as set out in our terms.'],
];

ob_start();
?>
<h2 id="what-these-mean">What the six promises mean in practice</h2>
<p>Every moving company's website says it is safe, reliable and affordable. Those words are easy to write and hard to check. So instead of more adjectives, here is what each of our six promises actually means on a real move, and how you can hold us to it.</p>

<h3>Insured transit</h3>
<p>Transit insurance is available on every move and covers accidental damage, collision, overturning and fire while your goods are on the road. It is optional, and quoted as a separate line, so you can decide whether to take it.</p>
<p>What it does not cover matters just as much: internal faults in appliances that were not caused by a knock, and damage inside cartons you packed yourself. These limits are written in our <a href="<?= site_url('terms') ?>">terms</a> before you book, not explained after something breaks. If a company's insurance offer has no written terms, ask for them.</p>

<h3>Dates we actually keep</h3>
<p>The packing date you book is the date the crew arrives. For intercity moves, you get an expected delivery date in writing before loading. We give dates we can meet, not the earliest one that sounds good on the phone. If a route is likely to be slow, because of monsoon or a festival, we tell you and build that into the date.</p>
<p>Things outside anyone's control, such as floods, road closures and strikes, can still delay a truck. When that happens, you hear it from us rather than having to chase us.</p>

<h3>Prices in writing</h3>
<p>After the survey, you get the price in writing with the main parts listed: packing material, labour, transport, and any extras you asked for, such as appliance removal, storage or car transport. If something changes before moving day, the quote is revised in writing before the move.</p>
<p>On the day, the amount due is what is on the quote, unless you have added goods or work. A carry of more than 50 feet between the truck and your door, or an upper floor without a working lift, can add labour, which is why access is checked at the survey.</p>

<h3>Careful, trained crew</h3>
<p>Packing a glass top, a 55-inch TV or a three-door wardrobe properly is a skill. The crew wraps, boxes and labels room by room, uses the right material for each item, and loads heavy goods first and fragile cartons last. You can see how specific items are handled on our <a href="<?= site_url('services/fragile-item-moving') ?>">fragile item moving</a> page.</p>

<h3>Customs, sorted</h3>
<p>For moves abroad, the paperwork is as important as the packing. We prepare the packing list and inventory with you, tell you what the destination is likely to ask for, and arrange air or sea freight. Our <a href="<?= site_url('services/international-moving-services') ?>">international moving</a> page explains what to expect.</p>

<h3>A real person, at any hour</h3>
<p>The phone is answered round the clock by people who can look up your move. If your truck is on the highway at night and you want to know where it is, you can call and ask.</p>

<h2 id="compare-quotes">How to compare moving quotes</h2>
<p>Most people get two or three quotes before booking. That is sensible, but the figures are only comparable if they cover the same work. This is what to check on each one.</p>
<div class="ag-table-wrap">
    <table>
        <thead><tr><th>Check</th><th>Why it matters</th></tr></thead>
        <tbody>
            <tr><td>Was there a survey?</td><td>A quote without seeing the goods is a guess. Guesses tend to grow on moving day.</td></tr>
            <tr><td>Packing material and labour listed</td><td>Some quotes show transport only and charge for packing later.</td></tr>
            <tr><td>Dedicated or shared truck</td><td>A shared truck is cheaper but slower, with more handling. These are different services.</td></tr>
            <tr><td>Insurance</td><td>Is it included, optional, or not offered? What does it cover?</td></tr>
            <tr><td>Taxes</td><td>Is the figure with or without tax?</td></tr>
            <tr><td>Access charges</td><td>Floors, lifts and long carries can add labour. Have they been included?</td></tr>
            <tr><td>Extras</td><td>AC and TV removal, unpacking, storage, car transport: in or out?</td></tr>
            <tr><td>Payment terms</td><td>How much is paid when, and is the balance due before or after unloading?</td></tr>
        </tbody>
    </table>
</div>
<p>Once you line the quotes up like this, the cheapest one is often not the cheapest any more. And the most expensive one is sometimes the only one that includes everything.</p>

<h2 id="warning-signs">Warning signs when hiring a mover</h2>
<p>Most complaints about movers in India follow a few familiar patterns. You can avoid nearly all of them by watching for these signs, whoever you are talking to.</p>
<ul class="ag-checks">
    <li><strong>A price far below everyone else's.</strong> The gap is usually made up later, as "extra packing", "loading charges" or "toll", often when the goods are already on the truck.</li>
    <li><strong>No office address, or one that does not match.</strong> A company that cannot tell you where its office is cannot be found if something goes wrong. Search the address on a map, or visit.</li>
    <li><strong>A large advance before the survey.</strong> A token amount to confirm a date is normal. A large payment before anyone has seen your goods is not.</li>
    <li><strong>A name almost the same as a well-known company.</strong> Some operators copy the names, logos and websites of established firms. Check the phone number and address on the company's own site.</li>
    <li><strong>Blank or incomplete paperwork.</strong> Never sign a consignment note or inventory that has empty spaces. Get a copy of everything you sign.</li>
    <li><strong>Pressure to decide immediately.</strong> A real offer will still be there tomorrow.</li>
</ul>
<p>The worst cases involve goods being held until more money is paid. Written quotes, signed inventories and a company with a real address are what protect you from this.</p>

<h2 id="check-us">How to check us</h2>
<p>We would rather you check us than take our word for it. You can:</p>
<ul class="ag-checks">
    <li>Visit our office at <?= esc($address ?? '') ?>.</li>
    <li>Read our <a href="<?= site_url('reviews') ?>">reviews</a>, including the ones with fewer stars.</li>
    <li>Read our <a href="<?= site_url('terms') ?>">terms</a> and <a href="<?= site_url('privacy') ?>">privacy policy</a> before you book.</li>
    <li>Ask us for a sample of the quote, inventory and consignment note you will sign.</li>
    <li>Call <?= esc($phone ?? '') ?> at an odd hour and see if someone answers.</li>
</ul>

<h2 id="survey-questions">Questions worth asking during the survey</h2>
<p>The survey is your best chance to find out how a company works before you trust it with your home. Whoever does the survey, these questions are worth asking, and the answers are worth writing down.</p>
<ul class="ag-checks">
    <li>How many people will come on packing day, and at what time?</li>
    <li>What size of vehicle is planned, and will it carry only my goods?</li>
    <li>Which items will be dismantled, and who puts them back together?</li>
    <li>What packing material will be used for the TV, the glass items and the sofa?</li>
    <li>What happens if my building's lift is not working on the day?</li>
    <li>When exactly do I pay the balance, and how?</li>
    <li>Who do I call during transit, and is that number answered at night?</li>
    <li>What is the process if something is damaged, and how long does it take?</li>
</ul>
<p>A company that answers these clearly and puts the answers in the quote is much less likely to surprise you on moving day.</p>

<h2 id="your-part">What helps us do a good job</h2>
<p>A move goes best when both sides know what the other is doing. These are the things we ask of customers, and they make a real difference.</p>
<p><strong>Show us everything at the survey.</strong> The loft, the balcony storage, the cupboard under the stairs. Goods found on moving day need space on a truck that may already be full.</p>
<p><strong>Tell us about valuable or delicate items.</strong> A family heirloom, an expensive painting or an old piece of furniture with loose joints gets packed differently if we know about it.</p>
<p><strong>Sort out building permissions early.</strong> Society approvals and lift bookings are easier to get a week ahead than the evening before.</p>
<p><strong>Be there at the start and the end.</strong> Someone who can make decisions should be present when packing starts and when unloading finishes, to check and sign the inventory.</p>

<h2 id="not-for-everyone">When we may not be the right choice</h2>
<p>We are not the cheapest option in every case, and it is better to say so. If you have very few goods, are fine packing everything yourself, and only need a vehicle and two people for an hour, a local tempo may cost less. If your move starts in a city far from Mumbai, a company based there may be able to do the survey more easily. And if you need something we do not offer, we will tell you rather than take the booking and pass it on.</p>
<p>Where we are a good fit is a move where things need to arrive in the condition they left: a furnished home, an office, a car, a collection, or a move to another city or country where you will not be there to watch every step.</p>

<h2 id="after">After the move</h2>
<p>A move does not end when the truck leaves. In the first few days, people find a missing screw, a carton they cannot locate, or a scratch they did not see at unloading. Call us. Missing fittings are usually in a labelled bag in one of the cartons, and a carton that seems lost is usually in the wrong room. For damage, the 48-hour window in our terms applies, so do not wait too long to open the boxes.</p>
<p>And if the move went well, a short review on our reviews page helps the next family decide. If it did not, tell us that too.</p>
<?php
$body = ob_get_clean();
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Why choose us', null]],
    'heading' => 'Why people book us <em>again</em>',
    'lead'    => 'Six things we do on every move, what each one means in practice, and how to check any mover before you hand over your home.',
]) ?>

<?= view('Modules\Home\Views\why_choose_widget') ?>

<?= view('Modules\Template\Views\article', [
    'top'          => view('Modules\Template\Views\photo', ['name' => 'bubble-wrap-rolls-and-cartons', 'alt' => 'Rolls of bubble wrap and flat cartons ready for packing', 'caption' => 'Packing material for a move: bubble wrap rolls and flat cartons.']),
    'body'         => $body,
    'faqs'         => $faqs,
    'faqTitle'     => 'Questions people ask before choosing',
    'updated'      => 'December 2026',
    'phone'        => $phone ?? '',
    'whatsapphtml' => $whatsapphtml ?? '',
    'sideTitle'    => 'About us',
    'sidenav'      => [
        ['About us', site_url('about'), 'bi-info-circle-fill', false],
        ['Why choose us', site_url('why-choose-us'), 'bi-award-fill', true],
        ['FAQs', site_url('faqs'), 'bi-chat-square-text-fill', false],
        ['Reviews', site_url('reviews'), 'bi-star-fill', false],
        ['Our services', site_url('services'), 'bi-truck', false],
    ],
]) ?>
