(() => {
  "use strict";

  const page = document.querySelector(".page-shell")?.dataset.page || "";

  const feedback = (element, text, isError = false) => {
    if (!element) return;
    element.textContent = text;
    element.classList.toggle("is-error", isError);
    element.hidden = false;
  };

  const mobileMenu = document.querySelector(".menu-toggle");
  mobileMenu?.addEventListener("click", () => {
    const nav = document.querySelector(".site-nav");
    const isOpen = mobileMenu.getAttribute("aria-expanded") === "true";
    mobileMenu.setAttribute("aria-expanded", String(!isOpen));
    mobileMenu.setAttribute("aria-label", isOpen ? "Menu openen" : "Menu sluiten");
    nav?.classList.toggle("is-open", !isOpen);
  });

  document.querySelectorAll(".delete-game-form").forEach((form) => {
    form.addEventListener("submit", (event) => {
      const title = form.dataset.gameTitle || "deze game";
      if (!window.confirm(`Weet je zeker dat je "${title}" uit de gedeelde bibliotheek wilt verwijderen?`)) {
        event.preventDefault();
      }
    });
  });

  if (page === "contact") {
    const form = document.getElementById("contact-form");
    const message = document.getElementById("contact-feedback");
    form?.addEventListener("submit", (event) => {
      event.preventDefault();
      message.hidden = true;
      if (!form.reportValidity()) return;
      const details = new FormData(form);
      const subject = `[GameSpark] ${details.get("subject")}`;
      const body = `Naam: ${details.get("name")}\nE-mailadres: ${details.get("email")}\n\n${details.get("message")}`;
      feedback(message, "Je e-mailprogramma wordt geopend. Verstuur het bericht daar om het naar ons te verzenden.");
      window.location.href = `mailto:info@gamespark.nl?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    });
  }
})();
