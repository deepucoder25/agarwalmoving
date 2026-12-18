<?php
$keyfacts = [
    ['Good for', 'Parcels, boxes and commercial cargo, within India and overseas'],
    ['Pickup', 'From your home, office, shop or warehouse'],
    ['Packing', 'Secure packing done for you, or checked if you have packed it yourself'],
];
$faqs = [
    ['What is the difference between courier and cargo?',
     'Courier usually means smaller parcels sent quickly, charged by weight per piece. Cargo means larger or heavier consignments, such as cartons of stock, furniture or machine parts, often charged by weight or volume and moved by truck, rail, sea or air freight. The line between them is not fixed. Tell us what you are sending and we suggest the better option.'],
    ['How is the charge worked out?',
     'Mostly by weight and distance, but for light, bulky boxes the volumetric weight is used instead of the actual weight. Packing, insurance and any special handling are added if needed.'],
    ['Do I need an e-way bill?',
     'For movement of goods under GST, an e-way bill is generally needed when the consignment value is above Rs 50,000, with some exceptions. Businesses usually generate it themselves from the GST portal. Personal household goods are treated differently. Ask us if you are not sure.'],
    ['Can I send personal items abroad?',
     'Yes, personal items such as clothes, books and gifts can be sent abroad. You will need to give a copy of your ID for customs, along with a list of what is inside and its value. Some items, especially food and medicines, are restricted in many countries.'],
    ['Can I track my consignment?',
     'Yes. You get a consignment number when the shipment is booked. You can check the status on our tracking page or call us for an update.'],
    ['Do you send documents?',
     'Yes. Documents can be sent within India and abroad. For important originals, use a service with tracking and proof of delivery, and keep copies of everything you send.'],
];
?>
<h2 id="what-we-send">What this service is for</h2>
<p>Not every move is a full household. Sometimes you only need to send a few boxes to a family member in another city, a cupboard to your parents' house, samples to a client, or stock from your shop to a buyer. Our courier and cargo service is for these smaller and single-item shipments, within India and abroad.</p>
<p>The way it works is simple: we pick the goods up from your door, pack them if needed, send them by the route that suits the size and urgency, and deliver them to the address you give. You get a consignment number for tracking.</p>
<p>For a full house, a full office or a vehicle, our <a href="<?= site_url('services/home-relocation') ?>">home relocation</a>, <a href="<?= site_url('services/office-relocation') ?>">office relocation</a> and <a href="<?= site_url('services/car-transportation') ?>">car transportation</a> services are the better fit. For a few suitcases going with a traveller, see <a href="<?= site_url('services/luggage-delivery') ?>">luggage delivery</a>.</p>

<h2 id="courier-vs-cargo">Courier or cargo: which one fits</h2>
<div class="ag-table-wrap">
    <table>
        <thead><tr><th></th><th>Courier</th><th>Cargo</th></tr></thead>
        <tbody>
            <tr><td>Typical size</td><td>Envelopes, parcels and a few boxes</td><td>Many cartons, furniture, machines, pallets</td></tr>
            <tr><td>Speed</td><td>Faster, with fixed delivery windows</td><td>Slower, depends on route and mode</td></tr>
            <tr><td>Charged by</td><td>Weight per piece, with minimum charges</td><td>Weight or volume of the whole consignment</td></tr>
            <tr><td>Best when</td><td>Small and urgent</td><td>Large or heavy, and the date is flexible</td></tr>
        </tbody>
    </table>
</div>
<p>For example, two boxes of books to Bengaluru is a courier job. A sofa, a fridge and twenty cartons to the same address is cargo. Somewhere in between, say five or six heavy cartons, the cheaper choice depends on weight and distance, and we can price both.</p>

<h2 id="weight">How weight is charged: actual and volumetric</h2>
<p>Most people expect to pay by the kilo, and for heavy, compact items that is how it works. But a large, light box takes up as much space in a vehicle or aircraft as a heavy one. To account for this, carriers calculate a volumetric weight from the box size, and charge on whichever is higher.</p>
<p>The usual formula is length × width × height in centimetres, divided by a fixed number. Many carriers use 5,000 for road and courier shipments and 6,000 for air freight. A box of 60 × 50 × 50 cm works out to 30 kg by volume at 5,000, even if it only holds 8 kg of pillows.</p>
<p>Two ways to keep this down: use the smallest box that fits the item safely, and do not send large boxes half empty. For bulky but light goods, cargo by road is often much cheaper than courier.</p>

<h2 id="packing">Packing a parcel so it arrives in one piece</h2>
<p>Parcels in a courier network are sorted by machine or by hand, stacked, and moved between vehicles several times. A box that would be fine on a single trip in a car will not survive that unless it is packed for it.</p>
<ul class="ag-checks">
    <li>Use a strong new box. Old boxes lose most of their strength once they have been used and dampened.</li>
    <li>Leave space for padding on every side, and fill it, so nothing moves when you shake the box.</li>
    <li>Wrap each fragile item separately. Do not let two items touch.</li>
    <li>Tape every seam with wide packing tape, using the H pattern on the top and bottom.</li>
    <li>Remove or cover old labels and barcodes, so the box is not sent to an old address.</li>
    <li>Put a slip with the sender and receiver's name and phone number inside the box as well as outside.</li>
</ul>
<p>If you would rather not pack it yourself, we pack at pickup using cartons, bubble wrap and tape suitable for the item. For glass and electronics, see <a href="<?= site_url('services/fragile-item-moving') ?>">fragile item moving</a>.</p>

<h2 id="not-allowed">Items that cannot be sent, or need special handling</h2>
<p>Carriers and airlines have strict rules on dangerous and restricted goods. The common ones:</p>
<ul class="ag-checks">
    <li>Anything flammable or under pressure: gas cylinders, fuel, aerosols, paint, thinners, firecrackers, matchboxes.</li>
    <li>Loose lithium batteries and power banks are restricted, especially by air. Batteries fitted inside a device are treated differently.</li>
    <li>Cash, gold, jewellery and other valuables.</li>
    <li>Perishable food and anything that leaks or smells.</li>
    <li>Liquids, unless sealed and packed to stop leaks, and never by air without checking first.</li>
    <li>Weapons, drugs and anything illegal.</li>
</ul>
<p>If you are not sure about an item, ask before you pack it. A shipment with a restricted item can be stopped, returned or held, and the delay affects everything else in the box.</p>

<h2 id="business">For shops and businesses</h2>
<p>Businesses use cargo services to send stock to buyers, move goods between branches, send samples, or return goods to a supplier. For commercial goods, the paperwork matters as much as the packing.</p>
<p><strong>Invoice or delivery challan.</strong> Commercial goods should travel with a tax invoice or delivery challan that matches what is in the boxes.</p>
<p><strong>E-way bill.</strong> Under GST, an e-way bill is generally required for moving goods when the consignment value is above Rs 50,000, with some exceptions. It is usually generated by the business from the GST portal before the goods move. Check with your accountant for your type of goods.</p>
<p><strong>Regular pickups.</strong> If you ship often, tell us your usual volume and destinations. Pickups can be planned on fixed days, which is easier for your team and keeps the cost steady.</p>

<h2 id="international">Sending parcels and cargo abroad</h2>
<p>International shipments go through customs at both ends, so they need more information than a domestic parcel. For personal shipments, you will usually be asked for a copy of your ID for customs, a list of what is inside, and the value of each item. Gifts, used clothes and personal effects are treated differently from new goods for sale in most countries.</p>
<p>Be accurate with descriptions and values. A shipment described as "gift" with no list, or with a value that looks wrong, is more likely to be opened and held. Food, medicines and anything with batteries need extra care, because many countries restrict them.</p>
<p>For commercial exports, a commercial invoice and packing list are needed, and depending on the goods and the country, other documents may apply. Tell us what you are sending and to where, and we will tell you what is needed before pickup.</p>
<p>For a whole household going abroad, see <a href="<?= site_url('services/international-moving-services') ?>">international moving</a>.</p>

<h2 id="single-items">Sending one large item</h2>
<p>Some of the most common requests are for a single big item: a fridge for a relative in Pune, a cupboard to a hometown, a treadmill sold online, a bike for a son or daughter at college. These are too big for a normal courier and too small to book a whole truck for.</p>
<p>For these, the item is packed at pickup with the same materials used in a house move: blankets and stretch film for furniture, corrugated sheets for glass and screens, and padding for appliances. It then travels with other goods going the same way. Because it shares space, the cost is much lower than booking a truck, but the delivery date depends on when a vehicle is going that way. If you need it by a fixed date, tell us at booking so we can say honestly whether that date is possible.</p>
<p>Prepare appliances the same way as for a house move: a fridge defrosted and dried, a washing machine drained, and loose shelves and trays removed or taped.</p>

<h2 id="speed-cost">Choosing between speed and cost</h2>
<p>For most shipments there is a faster option and a cheaper one, and the difference can be large. Air is faster than road. A dedicated vehicle is faster than a shared one. Express courier is faster than standard.</p>
<p>Before choosing, ask yourself when the goods are actually needed. Stock for a sale next week needs speed. A box of winter clothes for a family member who is moving north in two months does not. Telling us the real deadline, rather than "as soon as possible", usually brings the price down, because we can choose the route that meets it without paying for speed you do not need.</p>

<h2 id="value">Declared value and insurance</h2>
<p>Every shipment is booked with a declared value. If something is lost or damaged, the declared value is the basis for any claim, so it should be the real value of the goods, supported by an invoice where possible. Insurance can be added for valuable shipments. If you see damage at delivery, the receiver should note it on the delivery copy, take photos, and tell us within 48 hours.</p>

<h2 id="tracking">Tracking and delivery</h2>
<p>When the shipment is booked, you get a consignment number. You can check the status on our <a href="<?= site_url('tracking') ?>">tracking page</a> or call us. Make sure the receiver's phone number is correct and that someone will be available at the address, because a failed delivery attempt adds days.</p>
