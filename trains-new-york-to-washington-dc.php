<?php
include_once __DIR__ . '/config.php';

$page_title = 'Trains from New York to Washington D.C. | Reservations & Tickets';
$meta_description = 'Book trains from New York to Washington D.C. Compare schedules, find cheap tickets, and reserve your seat with 24/7 customer support.';
$extra_css = array('main.css');
$show_testimonials = true;

include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/popup.php';
?>

<!-- HERO -->
<div class="hero">
  <div class="hero-content text-center">
    <h3 class="hero-title">Trains from New York to Washington D.C.</h3>
    <p class="hero-subtitle">Fast &bull; Secure &bull; Best Fare Guaranteed</p>

    <!-- BOOKING WIDGET -->
    <div class="booking-widget">
      <div class="booking-tabs">
        <button type="button" class="booking-tab active" data-trip="round">Round-Trip</button>
        <button type="button" class="booking-tab" data-trip="oneway">One-Way</button>
      </div>
      <form class="booking-form" onsubmit="searchTrains(event); return false;">
        <div class="booking-field booking-field--autocomplete">
          <label>From</label>
          <input type="text" placeholder="Departure city" autocomplete="off" data-cities value="New York · NY" required />
          <div class="ac-list"></div>
        </div>
        <div class="booking-field booking-field--autocomplete">
          <label>To</label>
          <input type="text" placeholder="Arrival city" autocomplete="off" data-cities value="Washington · DC" required />
          <div class="ac-list"></div>
        </div>
        <div class="booking-field">
          <label>Depart</label>
          <input type="date" required />
        </div>
        <div class="booking-field booking-return">
          <label>Return</label>
          <input type="date" />
        </div>
        <div class="booking-field">
          <label>Passengers</label>
          <select>
            <option>1 Passenger</option>
            <option>2 Passengers</option>
            <option>3 Passengers</option>
            <option>4 Passengers</option>
            <option>5+ Passengers</option>
          </select>
        </div>
        <button type="submit" class="booking-submit">Search Trains</button>
      </form>

      <div class="booking-loader" id="booking-loader">
        <div class="spinner"></div>
        <p>Searching the best fares for your trip...</p>
      </div>

      <div class="booking-result" id="booking-result">
        <div class="booking-result__icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <h3>We found a fare for your trip!</h3>
        <p>To confirm availability and lock in your seat, please request a call back from one of our train specialists. No hold times.</p>
        <a class="booking-result__cta" href="<?php echo PHONE_NUMBER_TEL; ?>">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px; vertical-align: middle;"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <span><?php echo PHONE_NUMBER; ?></span>
        </a>
      </div>

      <datalist id="us-ca-cities">
        <option value="New York · NY"></option>
        <option value="Washington · DC"></option>
        <option value="Boston · MA"></option>
        <option value="Philadelphia · PA"></option>
        <option value="Chicago · IL"></option>
        <option value="Los Angeles · CA"></option>
        <option value="San Francisco · CA"></option>
        <option value="Seattle · WA"></option>
      </datalist>
    </div>

    <div class="hero-chips">
      <span><i>&#10003;</i> New bookings</span>
      <span><i>&#10003;</i> Changes</span>
      <span><i>&#10003;</i> Cancellations</span>
      <span><i>&#10003;</i> Refunds</span>
      <span><i>&#10003;</i> 24/7 Support</span>
    </div>
  </div>
</div>

<div class="hero-bottom text-center">
  <p class="hero-bottom-title">Current Wait Time</p>
  <p class="hero-bottom-text">Less than 10 seconds</p>
</div>

<!-- ADVANTAGES -->
<div class="advantages">
  <div class="advantages-item">
    <div class="advantages-item__icon">
      <svg viewBox="0 0 24 24"><path d="M12 1v22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
    </div>
    <div class="advantages-item__info">
      <div class="advantages-item__heading">Best Price Guarantee</div>
      <div class="advantages-item__description">Cheap train tickets for all destinations</div>
    </div>
  </div>
  <div class="advantages-item">
    <div class="advantages-item__icon">
      <svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 0 1 18 0"/><path d="M21 14v3a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3z"/><path d="M3 14v3a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
    </div>
    <div class="advantages-item__info">
      <div class="advantages-item__heading">Excellent Customer Service</div>
      <div class="advantages-item__description">Quick changes and cancellations</div>
    </div>
  </div>
  <div class="advantages-item">
    <div class="advantages-item__icon">
      <svg viewBox="0 0 24 24"><path d="M12 2 4 6v6c0 5 3.5 9.5 8 10 4.5-.5 8-5 8-10V6l-8-4z"/><path d="m9 12 2 2 4-4"/></svg>
    </div>
    <div class="advantages-item__info">
      <div class="advantages-item__heading">Secure Booking</div>
      <div class="advantages-item__description">Your personal information is protected</div>
    </div>
  </div>
</div>

<!-- CABIN TYPES -->
<div class="cabin-types">
  <h2 class="section-title">TRAIN CABIN TYPES</h2>
  <p class="section-subtitle">Choose the experience that fits your journey</p>
  <div class="cabin-grid">
    <div class="cabin-card">
      <div class="cabin-card__image cabin-coach"></div>
      <div class="cabin-card__body">
        <h3>Coach</h3>
        <p class="cabin-card__price">From <strong>$29</strong></p>
        <p>Budget-friendly seating with reclining chairs, large windows and unlimited legroom for the everyday traveler.</p>
        <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="cabin-card__cta">Book Coach &rarr;</a>
      </div>
    </div>
    <div class="cabin-card">
      <div class="cabin-card__image cabin-business"></div>
      <div class="cabin-card__body">
        <h3>Business Class</h3>
        <p class="cabin-card__price">From <strong>$79</strong></p>
        <p>Upgraded seating, priority boarding, complimentary drinks and outlets at every seat for productive travel.</p>
        <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="cabin-card__cta">Book Business &rarr;</a>
      </div>
    </div>
    <div class="cabin-card">
      <div class="cabin-card__image cabin-private"></div>
      <div class="cabin-card__body">
        <h3>Private Room</h3>
        <p class="cabin-card__price">From <strong>$149</strong></p>
        <p>Your own private cabin with a bed for overnight journeys, included meals, and dedicated attendant service.</p>
        <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="cabin-card__cta">Book Private &rarr;</a>
      </div>
    </div>
  </div>
</div>

<!-- POPULAR ROUTES -->
<div class="routes-section">
  <h2 class="section-title">OTHER POPULAR ROUTES</h2>
  <p class="section-subtitle">Best-selling rail corridors across the United States</p>
  <div class="routes-grid">
    <a href="./trains-new-york-to-boston.php" class="route-card">
      <div class="route-card__row"><span>New York</span><span class="route-arrow">&rarr;</span><span>Boston</span></div>
      <div class="route-card__meta"><span>4h 15m &middot; Daily</span><span class="route-card__price">$39</span></div>
    </a>
    <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="route-card">
      <div class="route-card__row"><span>Los Angeles</span><span class="route-arrow">&rarr;</span><span>San Diego</span></div>
      <div class="route-card__meta"><span>2h 45m &middot; Daily</span><span class="route-card__price">$29</span></div>
    </a>
    <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="route-card">
      <div class="route-card__row"><span>Chicago</span><span class="route-arrow">&rarr;</span><span>St. Louis</span></div>
      <div class="route-card__meta"><span>5h 20m &middot; Daily</span><span class="route-card__price">$55</span></div>
    </a>
  </div>
</div>

<?php
include_once __DIR__ . '/includes/footer.php';
?>
