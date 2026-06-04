<?php
if (!defined('SITE_NAME')) {
    include_once __DIR__ . '/../config.php';
}
?>
<!-- POPUP -->
<div class="popup" id="popup">
  <button onClick="hidePopup()" class="popup-close">&times;</button>

  <a class="popup-inner link-neutral" href="<?php echo PHONE_NUMBER_TEL; ?>">
    <div class="popup-content">
      <div class="popup-title text-center">Online Support Desk</div>
      <div class="popup-customer-rep text-center">
        <img src="./resources/images/customer-rep.png" alt="Customer Representatives">
      </div>
      
      <div class="popup-service">
          <button>Booking, Changes &amp; Cancellation</button>
      </div>

      <p class="popup-text text-center">No Hold - Call Answered in 5 Sec</p>
      <div class="popup-call">
        <div class="popup-phone-circle"></div>
        <h4><div class="phone-num-large"><?php echo PHONE_NUMBER; ?></div></h4>
      </div>
      <p class="popup-text text-center">24/7 Helpline</p>
    </div>

    <div class="popup-bottom text-center">
      <svg class="phone-svg-animated" viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; margin-right: 6px;"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
      <div style="display: inline-block; font-size: 24px; font-weight: bold;"><?php echo PHONE_NUMBER; ?></div>
    </div>
  </a>
</div>
