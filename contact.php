<?php
declare(strict_types=1);

define('APP_RUNNING', true);

require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';

$pageTitle = 'Contact';

require __DIR__ . '/includes/header.php';
?>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">Contact</p>
            <h1>Get a Quote</h1>
            <p>Request a quote for professional security guarding services for your establishment or warehouse.</p>
        </div>
    </section>

    <section class="contact-layout">
        <div class="container">
            <div class="contact-form-col">
                <!-- Phase 3: wire to backend -->
                <form action="#" method="post" novalidate>
                    <div class="field">
                        <label for="name">Name <span class="req">*</span></label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="field">
                        <label for="email">Email <span class="req">*</span></label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="field">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                    <div class="field">
                        <label for="company">Company / Establishment</label>
                        <input type="text" id="company" name="company">
                    </div>
                    <div class="field">
                        <label for="site-type">Site Type</label>
                        <select id="site-type" name="site-type">
                            <option value="">Select site type</option>
                            <option value="warehouse">Warehouse &amp; Logistics</option>
                            <option value="office">Office Building</option>
                            <option value="retail">Retail &amp; Commercial</option>
                            <option value="residential">Subdivision &amp; Residential</option>
                            <option value="construction">Construction Site</option>
                            <option value="industrial">Industrial Facility</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="4"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
            <div class="contact-details-col">
                <h2>Contact Details</h2>
                <p class="detail-item"><strong>Phone:</strong> <?= e(CONTACT_PHONE) ?></p>
                <p class="detail-item"><strong>Email:</strong> <?= e(CONTACT_EMAIL) ?></p>
                <p class="detail-item"><strong>Office:</strong> <?= e(CONTACT_ADDRESS) ?></p>
            </div>
        </div>
    </section>
<?php
require __DIR__ . '/includes/footer.php';