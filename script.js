const menuToggle = document.querySelector(".menu-toggle");
const navigation = document.querySelector("#site-navigation");
const mobileNavigation = window.matchMedia("(max-width: 540px)");

function setMenu(open) {
  navigation.classList.toggle("is-open", open);
  menuToggle.setAttribute("aria-expanded", String(open));
  menuToggle.setAttribute("aria-label", open ? "Tutup navigasi" : "Buka navigasi");
}

menuToggle.addEventListener("click", () => {
  setMenu(menuToggle.getAttribute("aria-expanded") !== "true");
});
navigation.addEventListener("click", (event) => {
  const link = event.target.closest("a");
  if (!link || !mobileNavigation.matches) return;

  setMenu(false);
  const destination = document.querySelector(link.hash);
  if (destination) {
    destination.tabIndex = -1;
    destination.focus({ preventScroll: true });
  }
});
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape" && menuToggle.getAttribute("aria-expanded") === "true") {
    setMenu(false);
    menuToggle.focus();
  }
});
document.addEventListener("click", (event) => {
  if (!event.target.closest(".header-inner")) setMenu(false);
});
mobileNavigation.addEventListener("change", () => setMenu(false));

const dialog = document.querySelector("#project-dialog");
const dialogImage = document.querySelector("#dialog-image");
const dialogCategory = document.querySelector("#dialog-category");
const dialogTitle = document.querySelector("#dialog-title");
const dialogDescription = document.querySelector("#dialog-description");
const dialogDetails = document.querySelector("#dialog-details");
const dialogStack = document.querySelector("#dialog-stack");
const dialogProjectLink = document.querySelector("#dialog-project-link");
const dialogProjectLinkLabel = document.querySelector("#dialog-project-link-label");
const dialogSample = document.querySelector("#dialog-sample");
const dialogScreenshots = document.querySelector("#dialog-screenshots");

document.querySelectorAll("button.project-link[data-description]").forEach((button) => {
  button.addEventListener("click", () => {
    const card = button.closest(".project-card");
    const screenshots = JSON.parse(button.dataset.screenshots);
    dialog.classList.toggle("project-dialog--screenshots", screenshots.length > 0);
    dialogImage.hidden = screenshots.length > 0;
    dialogScreenshots.hidden = screenshots.length === 0;
    dialogScreenshots.replaceChildren();

    if (screenshots.length === 0) {
      dialogImage.src = button.querySelector("img").src;
    }
    screenshots.forEach(({ src, caption }) => {
      const figure = document.createElement("figure");
      const link = document.createElement("a");
      const image = document.createElement("img");
      const label = document.createElement("figcaption");

      link.href = src;
      link.target = "_blank";
      link.rel = "noopener noreferrer";
      image.src = src;
      image.alt = caption;
      image.loading = "lazy";
      image.width = 1908;
      image.height = 910;
      label.textContent = caption;

      link.append(image);
      figure.append(link, label);
      dialogScreenshots.append(figure);
    });
    dialogCategory.textContent = card.querySelector(".project-category").textContent;
    dialogTitle.textContent = button.querySelector(".project-title").textContent;
    dialogDescription.textContent = button.dataset.description;
    dialogStack.textContent = button.querySelector(".project-stack").textContent;

    const details = JSON.parse(button.dataset.details);
    dialogDetails.hidden = details.length === 0;
    dialogDetails.replaceChildren(...details.map(({ title, text }) => {
      const section = document.createElement("section");
      const heading = document.createElement("h3");
      const paragraph = document.createElement("p");
      heading.textContent = title;
      paragraph.textContent = text;
      section.append(heading, paragraph);
      return section;
    }));

    const { demoUrl, figmaUrl, sampleTrackingNumber } = button.dataset;
    const projectUrl = demoUrl || figmaUrl;
    dialogProjectLink.hidden = !projectUrl;
    if (projectUrl) {
      dialogProjectLink.href = projectUrl;
      dialogProjectLinkLabel.textContent = demoUrl ? "Coba Lacak Resi" : "Lihat desain di Figma";
    } else {
      dialogProjectLink.removeAttribute("href");
    }

    dialogSample.hidden = !demoUrl || !sampleTrackingNumber;
    dialogSample.querySelector("code").textContent = sampleTrackingNumber;
    dialog.showModal();
  });
});

dialog.addEventListener("click", (event) => {
  if (event.target === dialog) dialog.close();
});

if ("IntersectionObserver" in window) {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      entry.target.classList.toggle("is-assembled", entry.isIntersecting);
    });
  }, { threshold: 0.15, rootMargin: "0px 0px -5% 0px" });

  document.documentElement.classList.add("motion-enabled");
  // Pantau bingkai yang diam agar gerak anak tidak mengubah batas pengamatan.
  document.querySelectorAll("[data-assemble-trigger]").forEach((element) => {
    observer.observe(element);
  });
}
