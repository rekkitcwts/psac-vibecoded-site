<?php
declare(strict_types=1);

define('APP_RUNNING', true);

require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';

require __DIR__ . '/includes/header.php';
?>
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <p class="eyebrow">Guarding &middot; Establishments &middot; Warehouses</p>
                <h1>Professional Security Guarding You Can Trust</h1>
                <p>Trained, licensed security guards for establishments and warehouses across Metro Manila. Reliable protection for your property, your people, and your peace of mind.</p>
                <div class="hero-actions">
                    <a href="<?= e(BASE_URL) ?>/contact.php" class="btn btn-primary">Request a Quote</a>
                    <a href="<?= e(BASE_URL) ?>/guarding.php" class="btn btn-secondary">Our Guarding Service</a>
                </div>
            </div>
            <div class="hero-image">
                <!-- TODO: replace with real agency photo -->
                <div class="photo-placeholder" aria-label="Photo: guards at warehouse gate">Photo: guards at warehouse gate</div>
            </div>
        </div>
    </section>
    <!-- Credential strip — placeholder items pending verification -->
    <section class="credential-strip">
        <div class="container">
            <div class="credential-item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2L1 21h22L12 2zm0 4.46L6.69 16.81l-1.22-1.22L12 5.38l6.53 10.21-1.22 1.22L12 7.78z" fill="currentColor"/></svg>
                <span>PNP-SOSIA Licensed</span>
            </div>
            <div class="credential-item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2L1 21h22L12 2zm0 4.46L6.69 16.81l-1.22-1.22L12 5.38l6.53 10.21-1.22 1.22L12 7.78z" fill="currentColor"/></svg>
                <span>Fully Insured</span>
            </div>
            <div class="credential-item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2L1 21h22L12 2zm0 4.46L6.69 16.81l-1.22-1.22L12 5.38l6.53 10.21-1.22 1.22L12 7.78z" fill="currentColor"/></svg>
                <span>Metro Manila Coverage</span>
            </div>
            <div class="credential-item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2L1 21h22L12 2zm0 4.46L6.69 16.81l-1.22-1.22L12 5.38l6.53 10.21-1.22 1.22L12 7.78z" fill="currentColor"/></svg>
                <span>24/7 Post Supervision</span>
            </div>
        </div>
    </section>
    <section class="site-types">
        <div class="container">
            <h2>We Secure Every Kind of Site</h2>
            <div class="site-types-grid">
                <article class="site-card">
                    <h3>Warehouses &amp; Logistics</h3>
                    <p>Guarding for storage facilities, distribution centers, and logistics hubs.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
                <article class="site-card">
                    <h3>Office Buildings</h3>
                    <p>Professional guards for corporate offices and commercial towers.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
                <article class="site-card">
                    <h3>Retail &amp; Commercial</h3>
                    <p>Loss prevention and site protection for shops and commercial spaces.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
                <article class="site-card">
                    <h3>Subdivisions &amp; Residential</h3>
                    <p>Access control and perimeter security for residential communities.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
                <article class="site-card">
                    <h3>Construction Sites</h3>
                    <p>Site protection and equipment guarding for active construction zones.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
                <article class="site-card">
                    <h3>Industrial Facilities</h3>
                    <p>Industrial plant and factory perimeter and interior guarding.</p>
                    <a href="<?= e(BASE_URL) ?>/guarding.php">Learn more</a>
                </article>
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
    <section class="why-us">
        <div class="container">
            <div class="why-us-content">
                <h2>Why Choose Us</h2>
                <p>We provide trained, licensed security guards focused on one thing: protecting your establishment or warehouse with professional, reliable guarding services.</p>
            </div>
            <div class="why-us-image">
                <!-- TODO: replace with real agency photo -->
                <div class="photo-placeholder" aria-label="Photo: security guard on post">Photo: security guard on post</div>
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