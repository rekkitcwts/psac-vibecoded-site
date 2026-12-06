<?php
declare(strict_types=1);

define('APP_RUNNING', true);

require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';

$pageTitle = 'Guarding';

require __DIR__ . '/includes/header.php';
?>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">Our Service</p>
            <h1>Security Guarding</h1>
            <p>Professional, trained security guards for establishments and warehouses. Licensed personnel, shift coverage, post supervision, and daily incident reporting.</p>
        </div>
    </section>

    <section class="site-types">
        <div class="container">
            <h2>What We Cover</h2>
            <div class="site-types-grid">
                <article class="site-card">
                    <h3>Warehouses &amp; Logistics</h3>
                    <p>Guarding for storage facilities, distribution centers, and logistics hubs with access control and perimeter patrols.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
                <article class="site-card">
                    <h3>Office Buildings</h3>
                    <p>Professional guards for corporate offices and commercial towers, managing lobby access and building patrols.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
                <article class="site-card">
                    <h3>Retail &amp; Commercial</h3>
                    <p>Loss prevention and site protection for shops and commercial spaces, deterring theft and ensuring customer safety.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
                <article class="site-card">
                    <h3>Subdivisions &amp; Residential</h3>
                    <p>Access control and perimeter security for residential communities, monitoring entry points and common areas.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
                <article class="site-card">
                    <h3>Construction Sites</h3>
                    <p>Site protection and equipment guarding for active construction zones, preventing theft and vandalism after hours.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
                <article class="site-card">
                    <h3>Industrial Facilities</h3>
                    <p>Industrial plant and factory perimeter and interior guarding for critical infrastructure and assets.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
            </div>
        </div>
    </section>

    <section class="what-included">
        <div class="container">
            <h2>What&rsquo;s Included</h2>
            <div class="included-list">
                <div class="included-item"><strong>Uniformed guards</strong> — professionally dressed, licensed security personnel on post.</div>
                <div class="included-item"><strong>Shift coverage</strong> — 24/7 availability with rotating shift schedules to match your operations.</div>
                <div class="included-item"><strong>Post orders</strong> — customized instructions for each post, reviewed and acknowledged by every guard.</div>
                <div class="included-item"><strong>Daily reports</strong> — shift activity logs and incident reports submitted at the end of every tour.</div>
                <div class="included-item"><strong>Replacement guards</strong> — immediate replacement for absent or unavailable guards to maintain coverage.</div>
                <div class="included-item"><strong>Post supervision</strong> — regular supervisor checks to verify guard performance and protocol compliance.</div>
            </div>
        </div>
    </section>

    <section class="how-we-work" data-section-variant="light">
        <div class="container">
            <h2>How We Work</h2>
            <div class="steps-grid">
                <div class="step">
                    <span class="step-number">01</span>
                    <h3>Recruitment &amp; Vetting</h3>
                    <p>Guards are carefully screened, background-checked, and licensed before assignment.</p>
                </div>
                <div class="step">
                    <span class="step-number">02</span>
                    <h3>Training</h3>
                    <p>Every guard completes standardized training in access control, patrol, and emergency response.</p>
                </div>
                <div class="step">
                    <span class="step-number">03</span>
                    <h3>Post Supervision</h3>
                    <p>Supervisors conduct regular post checks to maintain consistent guard performance.</p>
                </div>
                <div class="step">
                    <span class="step-number">04</span>
                    <h3>Incident Reporting</h3>
                    <p>Daily logs and incident reports are submitted for every shift.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container">
            <p>Ready to secure your establishment or warehouse?</p>
            <a href="<?= e(BASE_URL) ?>/contact.php" class="btn btn-primary">Request a Quote</a>
        </div>
    </section>

<?php
require __DIR__ . '/includes/footer.php';