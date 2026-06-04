// Train Booking Online - Client-side Interactive Widgets

// Support Desk Popup hide handler
function hidePopup() {
  var popup = document.getElementById("popup");
  if (popup) {
    popup.style.display = "none";
  }
}

// Simulated Train search handler
function searchTrains(e) {
  e.preventDefault();
  var form = document.querySelector(".booking-form");
  var tabs = document.querySelector(".booking-tabs");
  var loader = document.getElementById("booking-loader");
  var result = document.getElementById("booking-result");
  if (!form || !loader || !result) return;
  
  form.style.display = "none";
  if (tabs) tabs.style.display = "none";
  result.classList.remove("open");
  loader.classList.add("open");
  
  setTimeout(function () {
    loader.classList.remove("open");
    result.classList.add("open");
  }, 2000);
}

// Setup events on DOMContentLoaded
document.addEventListener("DOMContentLoaded", function () {
  // Tab controller (Round-Trip vs One-Way)
  var tabs = document.querySelectorAll(".booking-tab");
  var form = document.querySelector(".booking-form");
  var returnField = document.querySelector(".booking-return");
  if (tabs && tabs.length > 0) {
    tabs.forEach(function (tab) {
      tab.addEventListener("click", function (e) {
        e.preventDefault();
        tabs.forEach(function (t) { t.classList.remove("active"); });
        tab.classList.add("active");
        var oneway = tab.dataset.trip === "oneway";
        if (returnField) {
          returnField.style.display = oneway ? "none" : "";
        }
        if (form) {
          form.classList.toggle("booking-form--oneway", oneway);
        }
      });
    });
  }

  // Custom Autocomplete Suggestion Controller
  var dl = document.getElementById("us-ca-cities");
  var cities = dl ? Array.prototype.map.call(dl.querySelectorAll("option"), function (o) { return o.value; }) : [];
  
  document.querySelectorAll("[data-cities]").forEach(function (input) {
    var wrap = input.closest(".booking-field--autocomplete");
    if (!wrap) return;
    
    var list = wrap.querySelector(".ac-list");
    if (!list) return;
    
    var activeIndex = -1;

    function render(items) {
      list.innerHTML = "";
      if (!items.length) { 
        list.classList.remove("open"); 
        return; 
      }
      
      items.slice(0, 8).forEach(function (city, i) {
        var item = document.createElement("div");
        item.className = "ac-item" + (i === activeIndex ? " ac-item--active" : "");
        item.textContent = city;
        item.addEventListener("mousedown", function (e) {
          e.preventDefault();
          input.value = city;
          list.classList.remove("open");
        });
        list.appendChild(item);
      });
      list.classList.add("open");
    }

    function filter() {
      var q = input.value.trim().toLowerCase();
      if (!q) { 
        list.classList.remove("open"); 
        list.innerHTML = ""; 
        return; 
      }
      var matches = cities.filter(function (c) { 
        return c.toLowerCase().indexOf(q) !== -1; 
      });
      activeIndex = -1;
      render(matches);
    }

    input.addEventListener("input", filter);
    
    input.addEventListener("blur", function () {
      setTimeout(function () { 
        list.classList.remove("open"); 
      }, 120);
    });
    
    input.addEventListener("keydown", function (e) {
      var items = list.querySelectorAll(".ac-item");
      if (!items.length) return;
      if (e.key === "ArrowDown") {
        e.preventDefault();
        activeIndex = (activeIndex + 1) % items.length;
        items.forEach(function (it, i) { 
          it.classList.toggle("ac-item--active", i === activeIndex); 
        });
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        activeIndex = (activeIndex - 1 + items.length) % items.length;
        items.forEach(function (it, i) { 
          it.classList.toggle("ac-item--active", i === activeIndex); 
        });
      } else if (e.key === "Enter" && activeIndex >= 0) {
        e.preventDefault();
        input.value = items[activeIndex].textContent;
        list.classList.remove("open");
      } else if (e.key === "Escape") {
        list.classList.remove("open");
      }
    });
  });

  // Client Geolocation for Personalised Promos
  function checkCookie(name) {
    let matches = document.cookie.match(
      new RegExp(
        "(?:^|; )" +
          name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, "\\$1") +
          "=([^;]*)"
      )
    );
    return matches ? decodeURIComponent(matches[1]) : undefined;
  }

  function setLocation() {
    fetch("https://api.ipgeolocation.io/ipgeo?apiKey=ac306a64495340599347c6d3f645dab1")
      .then((response) => response.json())
      .then((data) => {
        if (data.city) {
          updateElementsText(data.city, "current_state");
          document.cookie = `userCity=${encodeURIComponent(data.city)}; max-age=86400; path=/`;
        }
      })
      .catch((err) => {
        // Fallback silently if API fails
      });
  }

  function updateElementsText(value, className) {
    var elements = document.getElementsByClassName(className);
    for (var i = 0; i < elements.length; i++) {
      elements[i].textContent = value;
    }
  }

  if (checkCookie("userCity")) {
    updateElementsText(checkCookie("userCity"), "current_state");
  } else {
    setLocation();
  }

  // Set Promotion Target Date (tomorrow's date)
  var date = new Date(Date.now() + (3600 * 1000 * 24));
  var untilDate = date.toLocaleString('en-US', {
    month: 'long',
    day: 'numeric'
  });
  updateElementsText(untilDate, "until_date");
});
