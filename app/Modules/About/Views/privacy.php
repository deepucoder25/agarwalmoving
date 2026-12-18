<?php
$company = esc($company3 ?? '');
$telLink = 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? '');
?>
<?= view('Modules\Template\Views\page_hero', [
    'crumbs'  => [['Privacy policy', null]],
    'heading' => 'Privacy <em>policy</em>',
    'lead'    => 'What we collect when you ask for a quote or book a move, why we need it, and who gets to see it.',
]) ?>

<section class="ag-page ag-page-alt">
    <div class="container ag-narrow">
        <article class="ag-panel">
            <p class="ag-meta"><span><i class="fa-regular fa-calendar"></i>Last updated: October 2026</span></p>

            <div class="ag-prose">
                <p class="ag-doc-note">This policy covers <?= $company ?>, our website and the details you share with us by form, phone, WhatsApp or email. We only use your information to quote, plan and carry out your move.</p>

                <h2>1. What we collect</h2>
                <ul>
                    <li><strong>Contact details:</strong> your name, phone number and email address.</li>
                    <li><strong>Move details:</strong> pickup and delivery addresses, floor and lift details, and your preferred dates.</li>
                    <li><strong>Inventory:</strong> the list of goods, fragile or high-value items, and the registration number of any car or bike we transport.</li>
                    <li><strong>Billing details:</strong> GST number for business customers, payment records and invoices.</li>
                    <li><strong>Website data:</strong> browser type, IP address and basic usage logs, used to keep the site working and to block spam form entries.</li>
                </ul>

                <h2>2. How we use it</h2>
                <ul>
                    <li>To prepare your quote and arrange a survey.</li>
                    <li>To send packers, a vehicle and a move coordinator to the right address on the right day.</li>
                    <li>To arrange transit insurance when you ask for it.</li>
                    <li>To send SMS or WhatsApp updates about dispatch, tracking and delivery.</li>
                    <li>To answer your questions and handle any claim or complaint after delivery.</li>
                </ul>

                <h2>3. Who we share it with</h2>
                <p>We do not sell or rent your details, and we do not pass them to marketing companies. Inside the company, only the staff handling your move can see them.</p>
                <p>Outside the company, we share only what is needed with the people involved in your move: the driver and crew, the insurance company if you take cover, and government or police authorities when the law requires it.</p>

                <h2>4. How we protect it</h2>
                <p>Access to customer records is limited to authorised staff with their own logins. We keep the website and database updated and check them for security problems. No system is completely safe, but we take reasonable care to stop your details being lost, changed or seen by the wrong people.</p>

                <h2>5. Your choices</h2>
                <ul>
                    <li><strong>See or correct your details:</strong> ask us what we hold about you, or ask us to fix anything that is wrong.</li>
                    <li><strong>Delete your details:</strong> once your move is settled and any period we must keep records for tax or audit has passed, you can ask us to delete them.</li>
                    <li><strong>Stop messages:</strong> you can ask us to stop non-essential messages such as offers at any time.</li>
                </ul>

                <h2>6. Questions</h2>
                <p>Write or call us about anything in this policy:</p>
            </div>

            <ul class="ag-info">
                <li><span class="ag-info-ico"><i class="fa-regular fa-envelope"></i></span><div><b>Email</b><a href="<?= esc($mailhtml ?? '') ?>"><?= esc($mail ?? '') ?></a></div></li>
                <li><span class="ag-info-ico"><i class="fa-solid fa-phone"></i></span><div><b>Phone</b><a href="<?= esc($telLink) ?>"><?= esc($phone ?? '') ?></a></div></li>
                <li><span class="ag-info-ico"><i class="fa-solid fa-location-dot"></i></span><div><b>Address</b><span><?= esc($address ?? '') ?></span></div></li>
            </ul>
        </article>
    </div>
</section>
