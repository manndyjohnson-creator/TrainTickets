<?php
include_once __DIR__ . '/config.php';

$page_title = 'Train Booking Online | Cheap Train Reservations & Tickets';
$meta_description = 'Book train tickets online. Compare coach, business class, or private room fares, check routes, and lock in seats with 24/7 client support.';
$extra_css = array('main.css');
$show_testimonials = true;

include_once __DIR__ . '/includes/header.php';
include_once __DIR__ . '/includes/popup.php';
?>

<!-- HERO -->
<div class="hero">
  <div class="hero-content text-center">
    <h3 class="hero-title">Train Reservation Desk</h3>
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
          <input type="text" placeholder="Departure city" autocomplete="off" data-cities required />
          <div class="ac-list"></div>
        </div>
        <div class="booking-field booking-field--autocomplete">
          <label>To</label>
          <input type="text" placeholder="Arrival city" autocomplete="off" data-cities required />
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
        <!-- United States -->
        <option value="New York · NY"></option>
        <option value="Los Angeles · CA"></option>
        <option value="Chicago · IL"></option>
        <option value="Houston · TX"></option>
        <option value="Phoenix · AZ"></option>
        <option value="Philadelphia · PA"></option>
        <option value="San Antonio · TX"></option>
        <option value="San Diego · CA"></option>
        <option value="Dallas · TX"></option>
        <option value="Austin · TX"></option>
        <option value="San Jose · CA"></option>
        <option value="Jacksonville · FL"></option>
        <option value="Fort Worth · TX"></option>
        <option value="Columbus · OH"></option>
        <option value="Indianapolis · IN"></option>
        <option value="Charlotte · NC"></option>
        <option value="San Francisco · CA"></option>
        <option value="Seattle · WA"></option>
        <option value="Denver · CO"></option>
        <option value="Washington · DC"></option>
        <option value="Boston · MA"></option>
        <option value="El Paso · TX"></option>
        <option value="Nashville · TN"></option>
        <option value="Detroit · MI"></option>
        <option value="Oklahoma City · OK"></option>
        <option value="Portland · OR"></option>
        <option value="Las Vegas · NV"></option>
        <option value="Memphis · TN"></option>
        <option value="Louisville · KY"></option>
        <option value="Baltimore · MD"></option>
        <option value="Milwaukee · WI"></option>
        <option value="Albuquerque · NM"></option>
        <option value="Tucson · AZ"></option>
        <option value="Fresno · CA"></option>
        <option value="Sacramento · CA"></option>
        <option value="Kansas City · MO"></option>
        <option value="Mesa · AZ"></option>
        <option value="Atlanta · GA"></option>
        <option value="Omaha · NE"></option>
        <option value="Colorado Springs · CO"></option>
        <option value="Raleigh · NC"></option>
        <option value="Long Beach · CA"></option>
        <option value="Virginia Beach · VA"></option>
        <option value="Miami · FL"></option>
        <option value="Oakland · CA"></option>
        <option value="Minneapolis · MN"></option>
        <option value="Tulsa · OK"></option>
        <option value="Bakersfield · CA"></option>
        <option value="Wichita · KS"></option>
        <option value="Arlington · TX"></option>
        <option value="Aurora · CO"></option>
        <option value="Tampa · FL"></option>
        <option value="New Orleans · LA"></option>
        <option value="Cleveland · OH"></option>
        <option value="Honolulu · HI"></option>
        <option value="Anaheim · CA"></option>
        <option value="Lexington · KY"></option>
        <option value="Stockton · CA"></option>
        <option value="Corpus Christi · TX"></option>
        <option value="Henderson · NV"></option>
        <option value="Riverside · CA"></option>
        <option value="Newark · NJ"></option>
        <option value="Saint Paul · MN"></option>
        <option value="Santa Ana · CA"></option>
        <option value="Cincinnati · OH"></option>
        <option value="Irvine · CA"></option>
        <option value="Orlando · FL"></option>
        <option value="Pittsburgh · PA"></option>
        <option value="St. Louis · MO"></option>
        <option value="Greensboro · NC"></option>
        <option value="Jersey City · NJ"></option>
        <option value="Anchorage · AK"></option>
        <option value="Lincoln · NE"></option>
        <option value="Plano · TX"></option>
        <option value="Durham · NC"></option>
        <option value="Buffalo · NY"></option>
        <option value="Chandler · AZ"></option>
        <option value="Chula Vista · CA"></option>
        <option value="Toledo · OH"></option>
        <option value="Madison · WI"></option>
        <option value="Gilbert · AZ"></option>
        <option value="Reno · NV"></option>
        <option value="Hialeah · FL"></option>
        <option value="Garland · TX"></option>
        <option value="Chesapeake · VA"></option>
        <option value="Irving · TX"></option>
        <option value="North Las Vegas · NV"></option>
        <option value="Scottsdale · AZ"></option>
        <option value="Baton Rouge · LA"></option>
        <option value="Fremont · CA"></option>
        <option value="Richmond · VA"></option>
        <option value="Boise · ID"></option>
        <option value="San Bernardino · CA"></option>
        <option value="Spokane · WA"></option>
        <option value="Des Moines · IA"></option>
        <option value="Modesto · CA"></option>
        <option value="Birmingham · AL"></option>
        <option value="Tacoma · WA"></option>
        <option value="Fontana · CA"></option>
        <option value="Rochester · NY"></option>
        <option value="Oxnard · CA"></option>
        <option value="Moreno Valley · CA"></option>
        <option value="Fayetteville · NC"></option>
        <option value="Aurora · IL"></option>
        <option value="Glendale · AZ"></option>
        <option value="Yonkers · NY"></option>
        <option value="Huntington Beach · CA"></option>
        <option value="Montgomery · AL"></option>
        <option value="Amarillo · TX"></option>
        <option value="Little Rock · AR"></option>
        <option value="Akron · OH"></option>
        <option value="Columbus · GA"></option>
        <option value="Augusta · GA"></option>
        <option value="Grand Rapids · MI"></option>
        <option value="Shreveport · LA"></option>
        <option value="Salt Lake City · UT"></option>
        <option value="Tallahassee · FL"></option>
        <option value="Huntsville · AL"></option>
        <option value="Mobile · AL"></option>
        <option value="Knoxville · TN"></option>
        <option value="Worcester · MA"></option>
        <option value="Newport News · VA"></option>
        <option value="Brownsville · TX"></option>
        <option value="Overland Park · KS"></option>
        <option value="Santa Clarita · CA"></option>
        <option value="Providence · RI"></option>
        <option value="Garden Grove · CA"></option>
        <option value="Chattanooga · TN"></option>
        <option value="Oceanside · CA"></option>
        <option value="Jackson · MS"></option>
        <option value="Fort Lauderdale · FL"></option>
        <option value="Rancho Cucamonga · CA"></option>
        <option value="Santa Rosa · CA"></option>
        <option value="Port St. Lucie · FL"></option>
        <option value="Ontario · CA"></option>
        <option value="Vancouver · WA"></option>
        <option value="Tempe · AZ"></option>
        <option value="Springfield · MO"></option>
        <option value="Lancaster · CA"></option>
        <option value="Eugene · OR"></option>
        <option value="Pembroke Pines · FL"></option>
        <option value="Salem · OR"></option>
        <option value="Cape Coral · FL"></option>
        <option value="Peoria · AZ"></option>
        <option value="Sioux Falls · SD"></option>
        <option value="Springfield · MA"></option>
        <option value="Elk Grove · CA"></option>
        <option value="Rockford · IL"></option>
        <option value="Palmdale · CA"></option>
        <option value="Corona · CA"></option>
        <option value="Salinas · CA"></option>
        <option value="Pomona · CA"></option>
        <option value="Hayward · CA"></option>
        <option value="Joliet · IL"></option>
        <option value="Lakewood · CO"></option>
        <option value="Pasadena · CA"></option>
        <option value="Hartford · CT"></option>
        <option value="Charleston · SC"></option>
        <option value="Savannah · GA"></option>
        <option value="Albany · NY"></option>
        <option value="Syracuse · NY"></option>
        <option value="Wilmington · DE"></option>
        <option value="Trenton · NJ"></option>
        <option value="Burlington · VT"></option>
        <option value="Manchester · NH"></option>
        <option value="Portland · ME"></option>

        <!-- Canada -->
        <option value="Toronto · ON"></option>
        <option value="Montreal · QC"></option>
        <option value="Vancouver · BC"></option>
        <option value="Calgary · AB"></option>
        <option value="Edmonton · AB"></option>
        <option value="Ottawa · ON"></option>
        <option value="Winnipeg · MB"></option>
        <option value="Quebec City · QC"></option>
        <option value="Hamilton · ON"></option>
        <option value="Kitchener · ON"></option>
        <option value="London · ON"></option>
        <option value="Victoria · BC"></option>
        <option value="Halifax · NS"></option>
        <option value="Oshawa · ON"></option>
        <option value="Windsor · ON"></option>
        <option value="Saskatoon · SK"></option>
        <option value="St. Catharines · ON"></option>
        <option value="Regina · SK"></option>
        <option value="St. John's · NL"></option>
        <option value="Kelowna · BC"></option>
        <option value="Barrie · ON"></option>
        <option value="Sherbrooke · QC"></option>
        <option value="Guelph · ON"></option>
        <option value="Kanata · ON"></option>
        <option value="Abbotsford · BC"></option>
        <option value="Trois-Rivières · QC"></option>
        <option value="Kingston · ON"></option>
        <option value="Moncton · NB"></option>
        <option value="Saguenay · QC"></option>
        <option value="Brantford · ON"></option>
        <option value="Saint John · NB"></option>
        <option value="Thunder Bay · ON"></option>
        <option value="Sudbury · ON"></option>
        <option value="Lethbridge · AB"></option>
        <option value="Nanaimo · BC"></option>
        <option value="Niagara Falls · ON"></option>
        <option value="Red Deer · AB"></option>
        <option value="Sault Ste. Marie · ON"></option>
        <option value="Sarnia · ON"></option>
        <option value="Peterborough · ON"></option>
        <option value="Mississauga · ON"></option>
        <option value="Brampton · ON"></option>
        <option value="Surrey · BC"></option>
        <option value="Markham · ON"></option>
        <option value="Vaughan · ON"></option>
        <option value="Gatineau · QC"></option>
        <option value="Longueuil · QC"></option>
        <option value="Burnaby · BC"></option>
        <option value="Richmond · BC"></option>
        <option value="Laval · QC"></option>
        <option value="Charlottetown · PE"></option>
        <option value="Fredericton · NB"></option>
        <option value="Whitehorse · YT"></option>
        <option value="Yellowknife · NT"></option>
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

<!-- FEATURED DESTINATIONS -->
<div class="destinations">
  <h2 class="section-title">FEATURED DESTINATIONS</h2>
  <p class="section-subtitle">Compare &amp; book the best fares to America's top cities</p>
  <div class="destination-grid">
    <div class="destination-card">
      <div class="destination-card__image dest-nyc"></div>
      <div class="destination-card__body">
        <h3>New York City</h3>
        <p class="destination-card__price">from <strong>$49</strong></p>
        <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="destination-card__cta">Book Now</a>
      </div>
    </div>
    <div class="destination-card">
      <div class="destination-card__image dest-la"></div>
      <div class="destination-card__body">
        <h3>Los Angeles</h3>
        <p class="destination-card__price">from <strong>$69</strong></p>
        <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="destination-card__cta">Book Now</a>
      </div>
    </div>
    <div class="destination-card">
      <div class="destination-card__image dest-chicago"></div>
      <div class="destination-card__body">
        <h3>Chicago</h3>
        <p class="destination-card__price">from <strong>$59</strong></p>
        <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="destination-card__cta">Book Now</a>
      </div>
    </div>
    <div class="destination-card">
      <div class="destination-card__image dest-boston"></div>
      <div class="destination-card__body">
        <h3>Boston</h3>
        <p class="destination-card__price">from <strong>$39</strong></p>
        <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="destination-card__cta">Book Now</a>
      </div>
    </div>
    <div class="destination-card">
      <div class="destination-card__image dest-dc"></div>
      <div class="destination-card__body">
        <h3>Washington D.C.</h3>
        <p class="destination-card__price">from <strong>$45</strong></p>
        <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="destination-card__cta">Book Now</a>
      </div>
    </div>
    <div class="destination-card">
      <div class="destination-card__image dest-sf"></div>
      <div class="destination-card__body">
        <h3>San Francisco</h3>
        <p class="destination-card__price">from <strong>$89</strong></p>
        <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="destination-card__cta">Book Now</a>
      </div>
    </div>
  </div>
</div>

<!-- POPULAR ROUTES -->
<div class="routes-section">
  <h2 class="section-title">POPULAR ROUTES</h2>
  <p class="section-subtitle">Best-selling rail corridors across the United States</p>
  <div class="routes-grid">
    <a href="./trains-new-york-to-boston.php" class="route-card">
      <div class="route-card__row"><span>New York</span><span class="route-arrow">&rarr;</span><span>Boston</span></div>
      <div class="route-card__meta"><span>4h 15m &middot; Daily</span><span class="route-card__price">$39</span></div>
    </a>
    <a href="./trains-new-york-to-washington-dc.php" class="route-card">
      <div class="route-card__row"><span>New York</span><span class="route-arrow">&rarr;</span><span>Washington D.C.</span></div>
      <div class="route-card__meta"><span>3h 30m &middot; Daily</span><span class="route-card__price">$45</span></div>
    </a>
    <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="route-card">
      <div class="route-card__row"><span>Los Angeles</span><span class="route-arrow">&rarr;</span><span>San Diego</span></div>
      <div class="route-card__meta"><span>2h 45m &middot; Daily</span><span class="route-card__price">$29</span></div>
    </a>
    <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="route-card">
      <div class="route-card__row"><span>Chicago</span><span class="route-arrow">&rarr;</span><span>St. Louis</span></div>
      <div class="route-card__meta"><span>5h 20m &middot; Daily</span><span class="route-card__price">$55</span></div>
    </a>
    <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="route-card">
      <div class="route-card__row"><span>Seattle</span><span class="route-arrow">&rarr;</span><span>Portland</span></div>
      <div class="route-card__meta"><span>3h 50m &middot; Daily</span><span class="route-card__price">$35</span></div>
    </a>
    <a href="<?php echo PHONE_NUMBER_TEL; ?>" class="route-card">
      <div class="route-card__row"><span>Miami</span><span class="route-arrow">&rarr;</span><span>Orlando</span></div>
      <div class="route-card__meta"><span>3h 30m &middot; Daily</span><span class="route-card__price">$49</span></div>
    </a>
  </div>
</div>

<!-- OUR RESERVATIONS DESK -->
<section class="desk-section">
  <div class="desk-section__inner">
    <div class="desk-section__intro">
      <p class="desk-section__eyebrow">Our Reservations Desk</p>
      <h2 class="desk-section__title">Specialists on the line, 24 hours a day.</h2>
      <p class="desk-section__lead">
        <?php echo SITE_NAME; ?> has a specialized staff of train experts standing by around the clock to help with new reservations, date changes, ticket cancellations, and refund requests, making your trip as easy and enjoyable as possible.
      </p>
      <a class="desk-section__cta" href="<?php echo PHONE_NUMBER_TEL; ?>">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px; vertical-align: middle;"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <span><?php echo PHONE_NUMBER; ?></span>
      </a>
    </div>

    <div class="desk-section__cards">
      <div class="desk-card">
        <div class="desk-card__icon">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
        </div>
        <h3>24/7 Customer Support</h3>
        <p>Experienced specialists are ready to assist with new reservations, changes, and cancellations 24 hours a day, 7 days a week. <strong>No wait times.</strong> A real person picks up.</p>
      </div>
      <div class="desk-card">
        <div class="desk-card__icon">
          <svg viewBox="0 0 24 24"><line x1="6" y1="3" x2="6" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/></svg>
        </div>
        <h3>Compare Train Costs</h3>
        <p>Find the best train deals available. Our team helps you navigate every journey&rsquo;s terms before you book, so you get peace of mind and the right fare.</p>
      </div>
    </div>
  </div>
</section>

<?php
include_once __DIR__ . '/includes/footer.php';
?>
