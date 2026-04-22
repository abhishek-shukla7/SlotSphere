const page = document.body.dataset.page;

function initPageLoader() {
  document.body.classList.add("page-enter");
  requestAnimationFrame(() => {
    document.body.classList.add("page-enter-active");
  });
  const loader = document.getElementById("pageLoader");
  if (!loader) return;
  window.addEventListener("load", () => {
    loader.classList.add("hidden");
    setTimeout(() => loader.remove(), 500);
  });
}

function initThemeToggle() {
  const themeToggle = document.getElementById("themeToggle");
  if (!themeToggle) return;

  const saved = localStorage.getItem("parking-theme");
  if (saved === "light") document.body.classList.add("light-theme");
  themeToggle.textContent = document.body.classList.contains("light-theme") ? "Dark" : "Light";
  themeToggle.addEventListener("click", () => {
    document.body.classList.toggle("light-theme");
    const isLight = document.body.classList.contains("light-theme");
    localStorage.setItem("parking-theme", isLight ? "light" : "dark");
    themeToggle.textContent = isLight ? "Dark" : "Light";
  });
}

function initParticles() {
  const container = document.getElementById("heroParticles");
  if (!container) return;
  const count = 18;
  for (let i = 0; i < count; i += 1) {
    const particle = document.createElement("span");
    particle.className = "particle";
    const size = Math.random() * 4 + 2;
    particle.style.width = `${size}px`;
    particle.style.height = `${size}px`;
    particle.style.left = `${Math.random() * 100}%`;
    particle.style.bottom = `${Math.random() * -80}px`;
    particle.style.animationDuration = `${Math.random() * 12 + 10}s`;
    particle.style.animationDelay = `${Math.random() * 8}s`;
    container.appendChild(particle);
  }
}

function initRippleEffect() {
  document.addEventListener("click", (event) => {
    const target = event.target.closest(".ripple, .btn");
    if (!target) return;
    const rect = target.getBoundingClientRect();
    const circle = document.createElement("span");
    const size = Math.max(rect.width, rect.height);
    circle.className = "ripple-wave";
    circle.style.width = `${size}px`;
    circle.style.height = `${size}px`;
    circle.style.left = `${event.clientX - rect.left - size / 2}px`;
    circle.style.top = `${event.clientY - rect.top - size / 2}px`;
    target.appendChild(circle);
    setTimeout(() => circle.remove(), 600);
  });
}

function initMagneticButtons() {
  const magnets = document.querySelectorAll(".magnetic, .btn");
  magnets.forEach((button) => {
    button.addEventListener("mousemove", (e) => {
      const rect = button.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      button.style.transform = `translate(${x * 0.07}px, ${y * 0.07}px)`;
    });
    button.addEventListener("mouseleave", () => {
      button.style.transform = "";
    });
  });
}

function initTiltCards() {
  const cards = document.querySelectorAll(".tilt-card");
  cards.forEach((card) => {
    card.addEventListener("mousemove", (e) => {
      const rect = card.getBoundingClientRect();
      const px = (e.clientX - rect.left) / rect.width;
      const py = (e.clientY - rect.top) / rect.height;
      const rotateY = (px - 0.5) * 8;
      const rotateX = (0.5 - py) * 8;
      card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
      card.style.boxShadow = `${(px - 0.5) * 18}px ${(py - 0.5) * 18}px 36px rgba(17, 31, 79, 0.28)`;
    });
    card.addEventListener("mouseleave", () => {
      card.style.transform = "";
      card.style.boxShadow = "";
    });
  });
}

function initCustomCursor() {
  const dot = document.getElementById("cursorDot");
  const ring = document.getElementById("cursorRing");
  if (!dot || !ring || window.matchMedia("(max-width: 700px)").matches) return;

  let mouseX = 0;
  let mouseY = 0;
  let ringX = 0;
  let ringY = 0;

  document.addEventListener("mousemove", (e) => {
    mouseX = e.clientX;
    mouseY = e.clientY;
    dot.style.opacity = "1";
    ring.style.opacity = "1";
    dot.style.left = `${mouseX}px`;
    dot.style.top = `${mouseY}px`;
  });

  function animateRing() {
    ringX += (mouseX - ringX) * 0.2;
    ringY += (mouseY - ringY) * 0.2;
    ring.style.left = `${ringX}px`;
    ring.style.top = `${ringY}px`;
    requestAnimationFrame(animateRing);
  }
  requestAnimationFrame(animateRing);

  document.querySelectorAll("a, button, .btn, input, select").forEach((el) => {
    el.addEventListener("mouseenter", () => ring.classList.add("active"));
    el.addEventListener("mouseleave", () => ring.classList.remove("active"));
  });
}

function initRevealOnScroll() {
  const revealEls = document.querySelectorAll(".reveal");
  if (!revealEls.length) return;
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) entry.target.classList.add("visible");
      });
    },
    { threshold: 0.15 }
  );
  revealEls.forEach((el) => observer.observe(el));
}

function initClickFeedback() {
  document.querySelectorAll("button, .btn").forEach((el) => {
    el.addEventListener("click", () => {
      if (navigator.vibrate) navigator.vibrate(15);
    });
  });
}

initPageLoader();
initThemeToggle();
initParticles();
initRippleEffect();
initMagneticButtons();
initTiltCards();
initCustomCursor();
initRevealOnScroll();
initClickFeedback();

if (page === "user-dashboard") {
  const slotGrid = document.getElementById("slotGrid");
  const totalSlots = document.getElementById("totalSlots");
  const availableSlots = document.getElementById("availableSlots");
  const occupiedSlots = document.getElementById("occupiedSlots");
  const mySlot = document.getElementById("mySlot");
  const cancelBookingBtn = document.getElementById("cancelBookingBtn");
  const payNowBtn = document.getElementById("payNowBtn");
  const paymentBadge = document.getElementById("paymentBadge");
  const historyBody = document.getElementById("historyBody");
  const bookingMessage = document.getElementById("bookingMessage");
  const slotSearch = document.getElementById("slotSearch");
  let cachedSlots = [];
  let vehicleNo = "";

  function notify(message, type = "success") {
    bookingMessage.innerHTML = `<div class="alert ${type}">${message}</div>`;
    setTimeout(() => {
      bookingMessage.innerHTML = "";
    }, 3000);
  }

  async function loadSlots() {
    try {
      const res = await fetch("api/slots.php", { cache: "no-store" });
      const data = await res.json();
      if (!data.ok) return;
      cachedSlots = data.slots || [];
      vehicleNo = data.vehicleNo || "";
      totalSlots.textContent = data.stats.total ?? 0;
      availableSlots.textContent = data.stats.available ?? 0;
      occupiedSlots.textContent = data.stats.occupied ?? 0;
      mySlot.textContent = data.mySlot || "-";
      if (cancelBookingBtn) {
        cancelBookingBtn.style.display = data.mySlot ? "inline-block" : "none";
      }
      if (payNowBtn && paymentBadge) {
        if (data.mySlot) {
            paymentBadge.style.display = "inline-block";
            const isPaid = data.myPaymentStatus === 'paid';
            paymentBadge.textContent = isPaid ? "Paid" : "Unpaid";
            paymentBadge.style.background = isPaid ? "rgba(46, 213, 115, 0.2)" : "rgba(255, 71, 87, 0.2)";
            paymentBadge.style.color = isPaid ? "#2ed573" : "#ff4757";
            payNowBtn.style.display = isPaid ? "none" : "inline-block";
        } else {
            paymentBadge.style.display = "none";
            payNowBtn.style.display = "none";
        }
      }
      renderSlots(slotSearch.value.trim());
      renderHistory(data.history || []);
    } catch (error) {
      notify("Live update failed. Retrying...", "error");
    }
  }

  function renderSlots(filter = "") {
    const normalized = filter.toLowerCase();
    const view = cachedSlots.filter((slot) =>
      slot.slot_number.toLowerCase().includes(normalized)
    );

    slotGrid.innerHTML = "";
    if (!view.length) {
      slotGrid.innerHTML = `<p class="muted">No slots found.</p>`;
      return;
    }

    view.forEach((slot) => {
      const isAvailable = slot.status === "available";
      const card = document.createElement("div");
      card.className = `slot-card tilt-card ${isAvailable ? "available" : "occupied"}`;
      card.innerHTML = `
        <h4>${slot.slot_number}</h4>
        <p>Status: ${slot.status.toUpperCase()}</p>
        <p>Vehicle: ${slot.vehicle_assigned ?? "-"}</p>
        <button ${!isAvailable ? "disabled" : ""} class="btn small ripple magnetic ${
        isAvailable ? "primary" : ""
      }" data-id="${slot.id}">
          ${isAvailable ? "Book Slot" : "Unavailable"}
        </button>
      `;
      slotGrid.appendChild(card);
    });
    initTiltCards();
  }

  function renderHistory(history) {
    historyBody.innerHTML = "";
    if (!history.length) {
      historyBody.innerHTML = `<tr><td colspan="5">No parking history yet.</td></tr>`;
      return;
    }
    history.forEach((item) => {
      const tr = document.createElement("tr");
      const payStatus = item.payment_status ? (item.payment_status.charAt(0).toUpperCase() + item.payment_status.slice(1)) : 'Unpaid';
      tr.innerHTML = `
        <td>${item.slot_number}</td>
        <td>${item.vehicle_no}</td>
        <td>${item.date}</td>
        <td>${item.time}</td>
        <td><span class="text-${payStatus === 'Paid' ? 'success' : 'danger'}">${payStatus}</span></td>
      `;
      historyBody.appendChild(tr);
    });
  }

  slotGrid.addEventListener("click", async (event) => {
    const button = event.target.closest("button[data-id]");
    if (!button) return;
    const slotId = button.getAttribute("data-id");
    button.disabled = true;
    try {
      const fd = new FormData();
      fd.append("slot_id", slotId);
      fd.append("vehicle_no", vehicleNo);
      const res = await fetch("book.php", { method: "POST", body: fd });
      const data = await res.json();
      if (data.ok) {
        notify(data.message, "success");
        await loadSlots();
      } else {
        notify(data.message || "Booking failed", "error");
      }
    } catch (error) {
      notify("Unable to book slot right now.", "error");
    } finally {
      button.disabled = false;
    }
  });

  slotSearch.addEventListener("input", (e) => {
    renderSlots(e.target.value.trim());
  });

  if (payNowBtn) {
    payNowBtn.addEventListener("click", async () => {
      payNowBtn.disabled = true;
      try {
        const res = await fetch("pay.php", { method: "POST" });
        const data = await res.json();
        if (data.ok) {
          notify(data.message, "success");
          await loadSlots();
        } else {
          notify(data.message || "Payment failed", "error");
        }
      } catch (error) {
        notify("Unable to process payment right now.", "error");
      } finally {
        payNowBtn.disabled = false;
      }
    });
  }

  if (cancelBookingBtn) {
    cancelBookingBtn.addEventListener("click", async () => {
      if (!confirm("Are you sure you want to cancel your booking?")) return;
      cancelBookingBtn.disabled = true;
      try {
        const res = await fetch("cancel.php", { method: "POST" });
        const data = await res.json();
        if (data.ok) {
          notify(data.message, "success");
          await loadSlots();
        } else {
          notify(data.message || "Cancellation failed", "error");
        }
      } catch (error) {
        notify("Unable to cancel booking right now.", "error");
      } finally {
        cancelBookingBtn.disabled = false;
      }
    });
  }

  loadSlots();
  setInterval(loadSlots, 5000);
}

