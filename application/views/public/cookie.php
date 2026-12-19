<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Jobs — Bootstrap Replica (Single File)</title>
  <meta name="description" content="Bootstrap-styled jobs listing with embedded mock API (single-file)." />
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<style>
  /* =====================
   COOKIE BANNER (bottom)
   ===================== */
.cookie-banner {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  background: #1e1e2f;
  color: #fff;
  padding: 18px 20px;
  font-family: Arial, sans-serif;
  box-shadow: 0 -4px 12px rgba(0,0,0,.25);
  z-index: 9999;
  display: none;
  animation: slideUp .4s ease;
}
.cookie-banner .cookie-inner {
  max-width: 1100px;
  margin: auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
}
.cookie-banner .cookie-text {
  flex: 1 1 50%;
  font-size: 14px;
  line-height: 1.4;
}
.cookie-banner .cookie-actions {
  flex: 1 1 auto;
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}
.cookie-btn {
  border: none;
  padding: 10px 18px;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
  font-size: 14px;
  transition: background .2s;
}
.cookie-btn.accept { background: #5b8cff; color:#fff; }
.cookie-btn.accept:hover { background:#4674d6; }
.cookie-btn.reject { background:#444; color:#fff; }
.cookie-btn.reject:hover { background:#333; }
.cookie-btn.customize { background:#2b2b3d; color:#fff; }
.cookie-btn.customize:hover { background:#1f1f2f; }

@keyframes slideUp {
  from { transform: translateY(100%); }
  to   { transform: translateY(0); }
}

/* =====================
   COOKIE MODAL (overlay)
   ===================== */
.cookie-modal {
  display: none;
  position: fixed;
  z-index: 10000;
  left: 0; top: 0; width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  display: flex; align-items: center; justify-content: center;
}
.cookie-modal-content {
  background: #fff;
  width: 600px;
  max-width: 95%;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.3);
  font-family: Arial, sans-serif;
  animation: fadeIn .3s ease;
}
.cookie-modal-header {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 15px;
}
.cookie-option {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: #f5f5f5;
  border-radius: 8px;
  padding: 12px 15px;
  margin-bottom: 12px;
}
.cookie-option .text {
  max-width: 80%;
}
.cookie-option .text span {
  display: block;
  font-weight: 600;
  margin-bottom: 4px;
}
.cookie-option .text p {
  font-size: 13px;
  color: #555;
  margin: 0;
  line-height: 1.4;
}
.cookie-actions {
  text-align: right;
}
.cookie-btn.save { background:#2b2b3d; color:#fff; }
.cookie-btn.save:hover { background:#1f1f2f; }

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* =====================
   CAPSULE TOGGLE SWITCH
   ===================== */
.switch {
  position: relative;
  display: inline-block;
  width: 46px;
  height: 24px;
  flex-shrink: 0;
}
.switch input { opacity: 0; width: 0; height: 0; }
.slider {
  position: absolute;
  cursor: pointer;
  top: 0; left: 0; right: 0; bottom: 0;
  background-color: #ccc;
  transition: .3s;
  border-radius: 34px;
}
.slider:before {
  position: absolute; content: "";
  height: 18px; width: 18px;
  left: 3px; bottom: 3px;
  background: #fff;
  transition: .3s;
  border-radius: 50%;
}
input:checked + .slider { background-color: #5b8cff; }
input:checked + .slider:before { transform: translateX(22px); }

</style>

<!-- ===================== -->
<!-- COOKIE BANNER (bottom) -->
<!-- ===================== -->
<div id="cookie-banner" class="cookie-banner">
  <div class="cookie-inner">
    <div class="cookie-text">
      We use cookies to improve your browsing experience, provide analytics and deliver personalized marketing. 
      Manage your preferences below:
    </div>
    <div class="cookie-actions">
      <button id="cc-necessary" class="cookie-btn reject">Necessary Only</button>
      <button id="cc-accept" class="cookie-btn accept">Accept All</button>
      <button id="cc-customize" class="cookie-btn customize">Customize</button>
    </div>
  </div>
</div>

<!-- ===================== -->
<!-- COOKIE MODAL (center) -->
<!-- ===================== -->
<div id="cookie-modal" class="cookie-modal">
  <div class="cookie-modal-content">
    <div class="cookie-modal-header">Manage Cookie Preferences</div>
    
    <div class="cookie-option">
      <div class="text">
        <span>Necessary</span>
        <p>These cookies enable core functionality such as security, verification of identity and network management. These cookies can’t be disabled.</p>
      </div>
      <label class="switch">
        <input type="checkbox" disabled checked>
        <span class="slider"></span>
      </label>
    </div>
    
    <div class="cookie-option">
      <div class="text">
        <span>Analytics</span>
        <p>These cookies help us to understand how visitors interact with our website, discover errors and provide a better overall analytics.</p>
      </div>
      <label class="switch">
        <input type="checkbox" id="cc-analytics">
        <span class="slider"></span>
      </label>
    </div>
    
    <div class="cookie-option">
      <div class="text">
        <span>Marketing</span>
        <p>These cookies are used to track advertising effectiveness to provide a more relevant service and deliver better ads to suit your interests.</p>
      </div>
      <label class="switch">
        <input type="checkbox" id="cc-marketing">
        <span class="slider"></span>
      </label>
    </div>
    
    <div class="cookie-option">
      <div class="text">
        <span>Functional</span>
        <p>These cookies allow enhanced functionality and personalization, such as remembering your preferences or enabling chat support.</p>
      </div>
      <label class="switch">
        <input type="checkbox" id="cc-functional">
        <span class="slider"></span>
      </label>
    </div>

    <div class="cookie-actions">
      <button class="cookie-btn accept" id="cc-accept-all">Accept All</button>
      <button class="cookie-btn save" id="cc-save">Save Preferences</button>
    </div>
  </div>
</div>




<script>
  const BASE_URL = "<?= base_url() ?>"; // automatically gives http://localhost/... or https://atlantasys.com/ in production

document.addEventListener("DOMContentLoaded", function () {
    const banner = document.getElementById("cookie-banner");
    const modal = document.getElementById("cookie-modal");

    // Banner buttons
    const btnNecessary = document.getElementById("cc-necessary");
    const btnAccept = document.getElementById("cc-accept");
    const btnCustomize = document.getElementById("cc-customize");

    // Modal buttons
    const btnAcceptAll = document.getElementById("cc-accept-all");
    const btnSave = document.getElementById("cc-save");

    // Toggles
    const chkAnalytics = document.getElementById("cc-analytics");
    const chkMarketing = document.getElementById("cc-marketing");
    const chkFunctional = document.getElementById("cc-functional");

    // Show banner if no consent saved
    if (!localStorage.getItem("cookieConsent")) {
        banner.style.display = "block";    // ✅ show banner
        modal.style.display = "none";      // ✅ keep modal hidden
    } else {
        banner.style.display = "none";
        modal.style.display = "none";
    }

    // Necessary only
    btnNecessary.addEventListener("click", () => {
        saveConsent({analytics: 0, marketing: 0, functional: 0});
    });

    // Accept All
    btnAccept.addEventListener("click", () => {
        saveConsent({analytics: 1, marketing: 1, functional: 1});
    });

   // Customize button opens modal
    document.getElementById("cc-customize").addEventListener("click", () => {
        modal.style.display = "flex";      // ✅ open modal on demand
    });

    // Close modal on background click
    modal.addEventListener("click", (e) => {
        if (e.target === modal) modal.style.display = "none";
    });

    // Accept All (inside modal)
    btnAcceptAll.addEventListener("click", () => {
        saveConsent({analytics: 1, marketing: 1, functional: 1});
    });

    // Save Preferences (inside modal)
    btnSave.addEventListener("click", () => {
        saveConsent({
            analytics: chkAnalytics.checked ? 1 : 0,
            marketing: chkMarketing.checked ? 1 : 0,
            functional: chkFunctional.checked ? 1 : 0
        });
    });

    // Save function
    function saveConsent(preferences) {
        localStorage.setItem("cookieConsent", JSON.stringify(preferences));
        banner.style.display = "none";
        modal.style.display = "none";

        // Send to backend
        fetch(BASE_URL + "cookieconsent/save", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({
                consentId: Date.now(),
                url: window.location.href,
                referrer: document.referrer,
                analytics: preferences.analytics,
                marketing: preferences.marketing,
                functional: preferences.functional
            })
        }).then(r => console.log("Consent saved"))
          .catch(err => console.error("Save failed", err));
    }
});
</script>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
