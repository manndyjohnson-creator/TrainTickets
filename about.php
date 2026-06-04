<?php
include_once __DIR__ . '/config.php';

$page_title = 'About Us | ' . SITE_NAME;
$meta_description = 'Learn about ' . SITE_NAME . ', an independent travel agency helping passengers book, change, and manage train tickets across the US.';
$extra_css = array('info.css', 'page.css');
$show_testimonials = false;

include_once __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="page-hero">
  <div class="page-hero__inner">
    <p class="page-hero__eyebrow">About Us</p>
    <h1 class="page-hero__title">Helping America Travel by Rail</h1>
    <p class="page-hero__subtitle">An independent travel agency built around real travel specialists, fair fares, and zero wait times.</p>
  </div>
</section>

<!-- STATS -->
<section class="stats">
  <div class="stats__grid">
    <div class="stats__item">
      <div class="stats__number">24/7</div>
      <div class="stats__label">Always Open</div>
    </div>
    <div class="stats__item">
      <div class="stats__number">&lt;10s</div>
      <div class="stats__label">Avg Answer Time</div>
    </div>
    <div class="stats__item">
      <div class="stats__number">500k+</div>
      <div class="stats__label">Travelers Helped</div>
    </div>
    <div class="stats__item">
      <div class="stats__number">100%</div>
      <div class="stats__label">Secure Booking</div>
    </div>
  </div>
</section>

<!-- MISSION -->
<section class="content-section content-section--split">
  <div class="content-section__inner">
    <div class="content-section__col">
      <p class="content-section__eyebrow">Our Mission</p>
      <h2 class="content-section__title">Make rail travel effortless for every traveler.</h2>
    </div>
    <div class="content-section__col">
      <p>Welcome to <strong><?php echo SITE_NAME; ?></strong>, your trusted partner for hassle-free train travel across the United States. We are an independent travel agency dedicated to helping passengers find the best fares, the most convenient schedules, and the right onboard experience for every type of journey.</p>
      <p>We believe rail travel is one of the most scenic, comfortable, and sustainable ways to explore the country, and our team of specialists works around the clock to make sure every traveler can take advantage of it without the headaches of comparing fares, decoding timetables, or sorting out changes.</p>
    </div>
  </div>
</section>

<!-- WHAT WE DO -->
<section class="content-section content-section--alt">
  <div class="content-section__inner">
    <p class="content-section__eyebrow text-center">What We Do</p>
    <h2 class="content-section__title text-center">Full-Service Rail Travel Support</h2>
    <div class="feature-grid">
      <div class="feature-card">
        <div class="feature-card__icon">
          <svg viewBox="0 0 24 24"><path d="M3 9V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4z"/><path d="M9 7v10"/></svg>
        </div>
        <h3>New Reservations</h3>
        <p>One-way, round-trip, multi-city, and group bookings on major U.S. corridors.</p>
      </div>
      <div class="feature-card">
        <div class="feature-card__icon">
          <svg viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10"/><path d="M20.49 15a9 9 0 0 1-14.85 3.36L1 14"/></svg>
        </div>
        <h3>Changes &amp; Rebooking</h3>
        <p>Need a different date or itinerary? We&rsquo;ll handle the change without the hold time.</p>
      </div>
      <div class="feature-card">
        <div class="feature-card__icon">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><line x1="12" y1="7" x2="12" y2="13"/><line x1="12" y1="17" x2="12" y2="17.01"/></svg>
        </div>
        <h3>Cancellations &amp; Refunds</h3>
        <p>We process cancellation and refund requests directly with the underlying carrier.</p>
      </div>
      <div class="feature-card">
        <div class="feature-card__icon">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <h3>Group &amp; Family Travel</h3>
        <p>Coordinated multi-passenger bookings with seats together and group discounts.</p>
      </div>
      <div class="feature-card">
        <div class="feature-card__icon">
          <svg viewBox="0 0 24 24"><path d="M2 17v-5a3 3 0 0 1 3-3h14a3 3 0 0 1 3 3v5"/><line x1="2" y1="17" x2="22" y2="17"/><line x1="4" y1="17" x2="4" y2="20"/><line x1="20" y1="17" x2="20" y2="20"/><path d="M7 9V7a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/></svg>
        </div>
        <h3>Cabin Selection</h3>
        <p>Pick the right experience, Coach, Business, or Private Room overnight.</p>
      </div>
      <div class="feature-card">
        <div class="feature-card__icon">
          <svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 0 1 18 0"/><path d="M21 14v3a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3z"/><path d="M3 14v3a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
        </div>
        <h3>24/7 Customer Service</h3>
        <p>Real specialists on the phone any hour of any day, including holidays.</p>
      </div>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="content-section">
  <div class="content-section__inner">
    <p class="content-section__eyebrow text-center">Why Travelers Choose Us</p>
    <h2 class="content-section__title text-center">Three Promises We Stand By</h2>
    <div class="value-grid">
      <div class="value-card">
        <span class="value-card__num">01</span>
        <h3>Best Price Guarantee</h3>
        <p>Our specialists compare fares across providers to surface the lowest published rates and unpublished partner deals.</p>
      </div>
      <div class="value-card">
        <span class="value-card__num">02</span>
        <h3>No Hold Times</h3>
        <p>Our average call answer time is under 10 seconds. A real travel specialist picks up, not a machine.</p>
      </div>
      <div class="value-card">
        <span class="value-card__num">03</span>
        <h3>Secure Booking</h3>
        <p>Every reservation is processed through encrypted, PCI-compliant infrastructure that protects your details end-to-end.</p>
      </div>
    </div>
  </div>
</section>

<!-- INDEPENDENT NOTICE -->
<section class="notice">
  <div class="notice__inner">
    <p class="notice__eyebrow">Independent Travel Agency</p>
    <p><strong><?php echo SITE_NAME; ?></strong> is an independently operated travel agency. We are not owned by, operated by, or affiliated with any rail carrier, airline, or government agency. We act as an intermediary connecting travelers with the best available fares and itineraries from our network of transport and accommodation partners.</p>
  </div>
</section>

<!-- CTA -->
<section class="cta-band">
  <div class="cta-band__inner">
    <div>
      <h2 class="cta-band__title">Ready to plan your next train trip?</h2>
      <p class="cta-band__subtitle">Specialists standing by 24/7. Average wait time under 10 seconds.</p>
    </div>
    <a class="cta-band__btn" href="<?php echo PHONE_NUMBER_TEL; ?>"><?php echo PHONE_NUMBER; ?></a>
  </div>
</section>

<?php
include_once __DIR__ . '/includes/footer.php';
?>
