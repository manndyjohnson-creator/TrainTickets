<?php
if (!defined('SITE_NAME')) {
    include_once __DIR__ . '/../config.php';
}
?>

    <?php if (isset($show_testimonials) && $show_testimonials): ?>
    <!-- CUSTOMER TESTIMONIALS -->
    <section class="testimonials">
      <h2 class="section-title">CUSTOMER TESTIMONIALS</h2>
      <p class="section-subtitle">What our customers are saying about us</p>
      <div class="testimonial-grid">
        <div class="testimonial-card">
          <div class="testimonial-card__stars">★★★★★</div>
          <p class="testimonial-card__quote">&ldquo;Fast, friendly service. Booking was easy and the agent answered all my questions. Highly recommended!&rdquo;</p>
          <div class="testimonial-card__author">
            <div class="testimonial-card__avatar">SM</div>
            <div>
              <strong>Sarah M.</strong>
              <span>Verified Customer</span>
            </div>
          </div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-card__stars">★★★★★</div>
          <p class="testimonial-card__quote">&ldquo;Saved me both time and money. The support team helped me change my dates with zero hassle.&rdquo;</p>
          <div class="testimonial-card__author">
            <div class="testimonial-card__avatar">JT</div>
            <div>
              <strong>James T.</strong>
              <span>Verified Customer</span>
            </div>
          </div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-card__stars">★★★★★</div>
          <p class="testimonial-card__quote">&ldquo;Great prices and excellent 24/7 customer support. I&rsquo;ll definitely book again for my next trip.&rdquo;</p>
          <div class="testimonial-card__author">
            <div class="testimonial-card__avatar">LR</div>
            <div>
              <strong>Linda R.</strong>
              <span>Verified Customer</span>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <!-- FOOTER -->
    <footer class="site-footer">
      <div class="site-footer__inner">
        <div class="site-footer__col">
          <h4 class="site-footer__heading"><?php echo SITE_NAME; ?></h4>
          <p class="site-footer__text">
            Independent travel agency helping travelers book, change, and manage train reservations across the United States. Available 24/7 with no hold times.
          </p>
          <a class="site-footer__call" href="<?php echo PHONE_NUMBER_TEL; ?>">
            <svg class="phone-svg-animated" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span><?php echo PHONE_NUMBER; ?></span>
          </a>
        </div>

        <div class="site-footer__col">
          <h4 class="site-footer__heading">Company</h4>
          <ul class="site-footer__list">
            <li><a href="./about.php">About Us</a></li>
            <li><a href="./contact.php">Contact Us</a></li>
            <li><a href="./privacy.php">Privacy Policy</a></li>
            <li><a href="./terms.php">Terms &amp; Conditions</a></li>
          </ul>
        </div>

        <div class="site-footer__col">
          <h4 class="site-footer__heading">Popular Routes</h4>
          <ul class="site-footer__list">
            <li><a href="./trains-new-york-to-boston.php">New York &rarr; Boston</a></li>
            <li><a href="./trains-new-york-to-washington-dc.php">New York &rarr; Washington D.C.</a></li>
            <li><a href="<?php echo PHONE_NUMBER_TEL; ?>">Los Angeles &rarr; San Diego</a></li>
            <li><a href="<?php echo PHONE_NUMBER_TEL; ?>">Chicago &rarr; St. Louis</a></li>
            <li><a href="<?php echo PHONE_NUMBER_TEL; ?>">Seattle &rarr; Portland</a></li>
            <li><a href="<?php echo PHONE_NUMBER_TEL; ?>">Miami &rarr; Orlando</a></li>
          </ul>
        </div>

        <div class="site-footer__col">
          <h4 class="site-footer__heading">Get in Touch</h4>
          <ul class="site-footer__list site-footer__list--plain">
            <li>
              <strong>Phone</strong><br/>
              <a href="<?php echo PHONE_NUMBER_TEL; ?>" style="color: inherit;"><?php echo PHONE_NUMBER; ?></a>
            </li>
            <li>
              <strong>Email</strong><br/>
              <a href="<?php echo COMPANY_EMAIL_MAILTO; ?>" style="color: inherit;"><?php echo COMPANY_EMAIL; ?></a>
            </li>
            <li>
              <strong>Address</strong><br/>
              <span><?php echo COMPANY_ADDRESS; ?></span>
            </li>
            <li>
              <strong>Hours</strong><br/>
              24 hours a day, 7 days a week
            </li>
          </ul>
        </div>
      </div>

      <div class="site-footer__disclaimer">
        <h5>Important Disclaimer</h5>
        <p>
          <?php echo SITE_NAME; ?> is an independent travel agency owned and operated by <?php echo COMPANY_NAME; ?>. We are <strong>not</strong> a rail carrier and we are <strong>not</strong> owned by, operated by, managed by, or affiliated with any rail line, airline, cruise line, hotel chain, or any government agency.
        </p>
        <p>
          We act as a third-party travel agent partner, selling travel-related products on behalf of independent transport and accommodation service providers. We do not own, operate, manage, or control these suppliers and are not liable for their acts or omissions. All bookings are subject to the terms, conditions, and limitations of liability imposed by the underlying carrier or service provider. Schedules, fares, availability, and routes are subject to change without notice. Promotional pricing and discounts are subject to availability and applicable terms. Your legal recourse for any service issue is against the specific carrier, not <?php echo COMPANY_NAME; ?>.
        </p>
        <p>
          It is the traveler&rsquo;s responsibility to verify identification, ticketing, and travel-advisory requirements for their journey at
          <a href="https://travel.state.gov/content/travel.html" target="_blank" rel="noopener">travel.state.gov</a>.
        </p>
      </div>

      <div class="site-footer__bar">
        <p class="copyright"><?php echo COPYRIGHT_TEXT; ?></p>
      </div>
    </footer>

    <!-- STICKY BOTTOM BANNER FOR MOBILE -->
    <a class="link-neutral banner-link" href="<?php echo PHONE_NUMBER_TEL; ?>">
      <div class="banner" id="banner">
        <button class="banner-close" onclick="event.preventDefault(); document.getElementById('banner').style.display='none';">&times;</button>
        <div class="banner-content">
          <h3 class="banner-title">NO HOLD TIMES : CALL NOW</h3>
          <svg class="phone-svg-animated" viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 6px;"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <span style="font-size: 24px; font-weight: bold;"><?php echo PHONE_NUMBER; ?></span>
        </div>
      </div>
    </a>
</body>
</html>
