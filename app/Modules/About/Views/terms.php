<?php
$company = esc($company3 ?? '');
$telLink = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Terms & conditions', null]],
    'heading' => 'Terms &amp; <em>conditions</em>',
    'lead'    => 'The rules that apply to every quote and booking: what is included in the price, what we cannot carry, insurance claims, payment and date changes.',
]) ?>

<section class="ag-page ag-page-alt">
    <div class="container ag-narrow">
        <article class="ag-panel">
            <p class="ag-meta"><span><i class="fa-regular fa-calendar"></i>Effective from: October 2026</span></p>

            <div class="ag-prose">
                <p class="ag-doc-note">By accepting a quote, signing the consignment note (G.R. / bilty) or using any service of <?= $company ?>, you agree to the terms below.</p>

                <h2>1. Quotes and pricing</h2>
                <ul>
                    <li>Every quote is based on the list of goods noted during the survey, in person or on video.</li>
                    <li>Items added on moving day, a carry of more than 50 feet between the truck and your door, or upper floors with no working lift can add labour charges.</li>
                    <li>Removing and refitting split ACs, geysers, wall-mounted TVs and kitchen chimneys needs a technician and is charged separately.</li>
                </ul>

                <h2>2. Items we cannot carry</h2>
                <p>For safety, and because trucks are checked at state borders, we do not carry:</p>
                <ul>
                    <li>Gas cylinders, fuel, kerosene, firecrackers or other flammable or hazardous chemicals.</li>
                    <li>Cash, jewellery, share certificates and important original documents. Please carry these yourself.</li>
                    <li>Perishable food, animals, illegal goods or unlicensed weapons.</li>
                </ul>
                <p>If an item from this list is found in your goods during a check, the legal responsibility is yours.</p>

                <h2>3. Vehicles and appliances</h2>
                <ul>
                    <li><strong>Cars and bikes:</strong> the fuel tank must hold less than 5 litres. Existing dents, scratches and the fuel reading are recorded in an inspection report that both sides sign before loading.</li>
                    <li><strong>Fridge:</strong> defrost it at least 24 hours before packing.</li>
                    <li><strong>Washing machine:</strong> drain all water before packing so it does not leak in transit.</li>
                </ul>

                <h2>4. Transit insurance and claims</h2>
                <p>Transit insurance covers accidental damage, collision, overturning or fire while the goods are being transported.</p>
                <ul>
                    <li><strong>Time limit:</strong> write any visible damage on the delivery copy of the consignment note and tell us within 48 hours of delivery.</li>
                    <li><strong>Papers needed:</strong> photos of the damaged item, the original purchase invoice and the signed inventory list.</li>
                    <li><strong>Not covered:</strong> internal mechanical or electrical faults not caused by a physical knock, and damage to items in boxes you packed yourself.</li>
                </ul>

                <h2>5. Payment and date changes</h2>
                <ul>
                    <li><strong>Payment:</strong> a token amount confirms the booking. The balance is paid at loading or before unloading at the destination, as written in your booking.</li>
                    <li><strong>Changing the date:</strong> free if you tell us at least 48 hours before the packing time. A same-day cancellation can carry a minimum cancellation charge.</li>
                </ul>

                <h2>6. Delays outside our control</h2>
                <p><?= $company ?> is not responsible for delays caused by events we cannot control, such as floods, earthquakes or landslides, civil unrest, road blocks, sudden road or bridge repairs, or transport strikes. We will keep you informed and deliver as soon as the route is open.</p>

                <h2>7. Questions</h2>
                <p>If anything here is unclear, or you need a custom agreement for a business move, contact us:</p>
            </div>

            <ul class="ag-info">
                <li><span class="ag-info-ico"><i class="fa-regular fa-envelope"></i></span><div><b>Email</b><a href="<?= esc($mailhtml ?? '') ?>"><?= esc($mail ?? '') ?></a></div></li>
                <li><span class="ag-info-ico"><i class="fa-solid fa-phone"></i></span><div><b>Customer care</b><a href="<?= esc($telLink) ?>"><?= esc($phone ?? '') ?></a></div></li>
                <li><span class="ag-info-ico"><i class="fa-solid fa-location-dot"></i></span><div><b>Head office</b><span><?= esc($address ?? '') ?></span></div></li>
            </ul>
        </article>
    </div>
</section>
