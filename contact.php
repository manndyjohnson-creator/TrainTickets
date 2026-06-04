<?php
include_once __DIR__ . '/config.php';

$page_title = 'Contact Us | ' . SITE_NAME;
$meta_description = 'Get in touch with ' . SITE_NAME . ' specialists. Call us 24/7 with no hold times for train bookings, modifications, or refunds.';
$extra_css = array('info.css', 'page.css');
$show_testimonials = false;

include_once __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="page-hero">
  <div class="page-hero__inner">
    <p class="page-hero__eyebrow">Contact Us</p>
    <h1 class="page-hero__title">We&rsquo;re Here to Help, 24/7</h1>
    <p class="page-hero__subtitle">Real travel specialists. No hold times. The fastest way to book, change, or cancel your train trip.</p>
  </div>
</section>

<!-- CONTACT METHODS -->
<section class="contact-section">
  <div class="contact-section__inner">
    <p class="content-section__eyebrow text-center">Reach Us</p>
    <h2 class="content-section__title text-center">Three Easy Ways to Get In Touch</h2>

    <div class="contact-cards">
      <div class="contact-card contact-card--featured">
        <div class="contact-card__icon">
          <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        </div>
        <h3>Call Us 24/7</h3>
        <p>The fastest way. Real specialists pick up in under 10 seconds.</p>
        <span class="contact-card__value"><?php echo PHONE_NUMBER; ?></span>
        <a class="contact-card__btn" href="<?php echo PHONE_NUMBER_TEL; ?>">Call Now</a>
      </div>
      <div class="contact-card">
        <div class="contact-card__icon">
          <svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
        <h3>Email Us</h3>
        <p>For non-urgent questions and documentation. Replies within 24 hours.</p>
        <a class="contact-card__value" href="<?php echo COMPANY_EMAIL_MAILTO; ?>"><?php echo COMPANY_EMAIL; ?></a>
      </div>
      <div class="contact-card">
        <div class="contact-card__icon">
          <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <h3>Mailing Address</h3>
        <p>Corporate office. Please do not mail tickets or refund requests here.</p>
        <span class="contact-card__value"><?php echo COMPANY_ADDRESS; ?></span>
      </div>
    </div>
  </div>
</section>

<!-- FORM -->
<section class="contact-section contact-section--alt">
  <div class="contact-section__inner">
    <p class="content-section__eyebrow text-center">Send a Message</p>
    <h2 class="content-section__title text-center">Prefer to Write?</h2>

    <div class="contact-form-wrap">
      <div class="contact-form-info">
        <h3>We&rsquo;ll get back to you fast.</h3>
        <p>For urgent travel changes, same-day departures, missed connections, or last-minute cancellations, please call us instead. We&rsquo;ll resolve it on the spot.</p>
        <ul>
          <li>Replies within 24 hours</li>
          <li>Specialists, not bots</li>
          <li>Refund &amp; rebooking support</li>
          <li>Group &amp; multi-city travel</li>
        </ul>
      </div>

      <form class="contact-form" onsubmit="event.preventDefault(); this.style.display='none'; document.getElementById('form-success').style.display='block';">
        <div class="row two">
          <div>
            <label for="cf-name">Full Name</label>
            <input id="cf-name" type="text" required placeholder="Jane Doe" />
          </div>
          <div>
            <label for="cf-email">Email Address</label>
            <input id="cf-email" type="email" required placeholder="you@example.com" />
          </div>
        </div>
        <div class="row two">
          <div>
            <label for="cf-phone">Phone (optional)</label>
            <input id="cf-phone" type="tel" placeholder="(555) 123-4567" />
          </div>
          <div>
            <label for="cf-topic">Topic</label>
            <select id="cf-topic">
              <option>New Booking</option>
              <option>Change or Rebooking</option>
              <option>Cancellation</option>
              <option>Refund Request</option>
              <option>Group Travel</option>
              <option>Other</option>
            </select>
          </div>
        </div>
        <div class="row">
          <div>
            <label for="cf-message">Message</label>
            <textarea id="cf-message" required placeholder="Tell us about your trip or question..."></textarea>
          </div>
        </div>
        <button type="submit">Send Message</button>
      </form>
      <div id="form-success" class="form-success">
        <strong>Thanks!</strong> Your message has been received. For faster assistance, call <a href="<?php echo PHONE_NUMBER_TEL; ?>"><?php echo PHONE_NUMBER; ?></a>.
      </div>
    </div>
  </div>
</section>

<!-- HOURS / CTA -->
<section class="cta-band">
  <div class="cta-band__inner">
    <div>
      <h2 class="cta-band__title">Open 24 hours a day, 7 days a week</h2>
      <p class="cta-band__subtitle">Including weekends and holidays. Average answer time under 10 seconds.</p>
    </div>
    <a class="cta-band__btn" href="<?php echo PHONE_NUMBER_TEL; ?>"><?php echo PHONE_NUMBER; ?></a>
  </div>
</section>

<?php
include_once __DIR__ . '/includes/footer.php';
?>
