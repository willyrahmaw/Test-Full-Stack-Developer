document.addEventListener("DOMContentLoaded", function () {
  // 1. Mobile navigation toggle
  var navToggle = document.getElementById("fc-nav-toggle");
  var navMenu = document.getElementById("fc-nav-menu");
  if (navToggle && navMenu) {
    navToggle.addEventListener("click", function () {
      var isOpen = navMenu.classList.toggle("open");
      navToggle.setAttribute("aria-expanded", String(isOpen));
    });
  }

  // 2. Floating toast notification helper
  function showToast(message, type) {
    var existing = document.querySelector(".fc-toast");
    if (existing) existing.remove();

    var toast = document.createElement("div");
    toast.className = "fc-toast " + (type || "success");
    toast.setAttribute("role", "status");
    toast.innerHTML =
      "<span>" +
      message +
      '</span><button type="button" aria-label="Tutup">&times;</button>';

    document.body.appendChild(toast);
    requestAnimationFrame(function () {
      toast.classList.add("show");
    });

    var closeBtn = toast.querySelector("button");
    function dismiss() {
      toast.classList.remove("show");
      setTimeout(function () {
        toast.remove();
      }, 260);
    }
    closeBtn.addEventListener("click", dismiss);
    setTimeout(dismiss, 5000);
  }

  // 3. Scroll reveal animation
  var revealTargets = document.querySelectorAll(".card, .box, .reg, .top");
  if ("IntersectionObserver" in window && revealTargets.length) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08 }
    );
    revealTargets.forEach(function (el) {
      el.classList.add("fc-reveal");
      observer.observe(el);
    });
  }

  // 4. Static search filter on index.html
  var searchForm = document.getElementById("fc-search-form");
  var searchInput = document.getElementById("fc-search-input");
  if (searchForm && searchInput) {
    function runSearch() {
      var q = searchInput.value.trim().toLowerCase();
      var cards = document.querySelectorAll(".card");
      var visibleCount = 0;
      cards.forEach(function (card) {
        var text = card.textContent.toLowerCase();
        var match = !q || text.indexOf(q) !== -1;
        card.style.display = match ? "" : "none";
        if (match) visibleCount++;
      });
      if (q && visibleCount === 0) {
        showToast('Pelatihan untuk "' + searchInput.value.trim() + '" tidak ditemukan.', "error");
      }
    }
    searchForm.addEventListener("submit", function (e) {
      e.preventDefault();
      runSearch();
    });
    searchInput.addEventListener("input", runSearch);
  }

  // 5. Detail page tab active state + smooth scroll
  var tabLinks = document.querySelectorAll(".tabs a");
  tabLinks.forEach(function (link) {
    link.addEventListener("click", function (e) {
      var targetId = link.getAttribute("href");
      if (targetId && targetId.startsWith("#")) {
        var el = document.querySelector(targetId);
        if (el) {
          e.preventDefault();
          el.scrollIntoView({ behavior: "smooth", block: "start" });
          tabLinks.forEach(function (l) {
            l.classList.remove("a");
          });
          link.classList.add("a");
        }
      }
    });
  });

  // 6. Accordion toggle on curriculum boxes
  document.querySelectorAll(".box .hd").forEach(function (header) {
    header.addEventListener("click", function () {
      var box = header.closest(".box");
      if (box) {
        box.classList.toggle("collapsed");
      }
    });
  });

  // 7. Field validation helper
  function validateField(field) {
    var value = field.value.trim();
    var errorMsg = "";

    if (field.hasAttribute("required") && !value) {
      errorMsg = "Kolom ini wajib diisi.";
    } else if (field.type === "email" && value) {
      var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(value)) {
        errorMsg = "Format email tidak valid.";
      }
    } else if (field.type === "tel" && value) {
      var phoneRegex = /^[0-9+\-\s()]{8,20}$/;
      if (!phoneRegex.test(value)) {
        errorMsg = "Nomor HP minimal 8 digit angka yang valid.";
      }
    }

    var nextEl = field.nextElementSibling;
    if (nextEl && nextEl.classList.contains("field-error")) {
      nextEl.remove();
    }

    if (errorMsg) {
      field.classList.add("is-invalid");
      var span = document.createElement("span");
      span.className = "field-error";
      span.textContent = errorMsg;
      field.insertAdjacentElement("afterend", span);
      return false;
    }

    field.classList.remove("is-invalid");
    return true;
  }

  function validateContainer(container) {
    var fields = container.querySelectorAll("input, textarea, select");
    var valid = true;
    var firstInvalid = null;
    fields.forEach(function (field) {
      if (field.type === "hidden") return;
      if (!validateField(field)) {
        valid = false;
        if (!firstInvalid) firstInvalid = field;
      }
    });
    if (firstInvalid) firstInvalid.focus();
    return valid;
  }

  function showInlineNotice(formEl, message, type) {
    var existing = formEl.querySelector(".notice");
    if (existing) existing.remove();
    var notice = document.createElement("div");
    notice.className = "notice notice-" + type;
    notice.textContent = message;
    formEl.insertBefore(notice, formEl.firstChild);
  }

  document.querySelectorAll("form input, form textarea").forEach(function (el) {
    el.addEventListener("input", function () {
      if (el.classList.contains("is-invalid")) {
        validateField(el);
      }
    });
  });

  // 8. Quick registration form (detail.html)
  var quickForm = document.getElementById("form-daftar");
  if (quickForm) {
    quickForm.setAttribute("novalidate", "novalidate");
    quickForm.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!validateContainer(quickForm)) {
        showToast("Mohon lengkapi semua kolom wajib dengan benar.", "error");
        return;
      }
      showInlineNotice(
        quickForm,
        "Pendaftaran Anda berhasil dikirim! Tim Fresh Consultant akan segera menghubungi Anda.",
        "success"
      );
      showToast("Pendaftaran pelatihan berhasil dikirim!", "success");
      quickForm.reset();
    });
  }

  // 9. Multi-step registration form wizard (daftar.html)
  var multiForm = document.getElementById("fc-multistep-form");
  if (!multiForm) return;

  multiForm.setAttribute("novalidate", "novalidate");
  var panels = multiForm.querySelectorAll(".step-panel");
  var bars = document.querySelectorAll("#fc-step-bars i");
  var counter = document.getElementById("fc-step-counter");
  var label = document.getElementById("fc-step-label");

  function showStep(stepNumber) {
    panels.forEach(function (panel) {
      var isTarget = Number(panel.dataset.step) === stepNumber;
      panel.classList.toggle("active", isTarget);
      if (isTarget && label) {
        label.textContent = panel.dataset.label || "";
      }
    });
    bars.forEach(function (bar, idx) {
      bar.classList.toggle("active", idx < stepNumber);
    });
    if (counter) {
      counter.textContent = "Langkah " + stepNumber + " dari " + panels.length;
    }
  }

  multiForm.querySelectorAll("[data-next]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var currentPanel = btn.closest(".step-panel");
      if (!validateContainer(currentPanel)) {
        showToast("Mohon lengkapi data pada langkah ini terlebih dahulu.", "error");
        return;
      }
      showStep(Number(btn.dataset.next));
    });
  });

  multiForm.querySelectorAll("[data-prev]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      showStep(Number(btn.dataset.prev));
    });
  });

  multiForm.addEventListener("submit", function (e) {
    e.preventDefault();
    if (!validateContainer(multiForm)) {
      showToast("Mohon periksa kembali data pendaftaran Anda.", "error");
      return;
    }
    showInlineNotice(
      multiForm,
      "Terima kasih! Pendaftaran pelatihan Anda berhasil dikirim. Tim kami akan segera menghubungi Anda.",
      "success"
    );
    showToast("Pendaftaran berhasil dikirim!", "success");
    multiForm.reset();
    showStep(1);
  });
});
