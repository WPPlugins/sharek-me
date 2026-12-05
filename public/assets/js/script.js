(function () {
  "use strict";

  function copyWithSelection(url, button) {
    const field = document.createElement("textarea");
    field.value = url;
    field.setAttribute("readonly", "");
    field.style.cssText = "position:fixed;top:0;left:0;opacity:0;";
    document.body.appendChild(field);
    try {
      field.select();
      return document.execCommand("copy");
    } finally {
      field.remove();
      button.focus({ preventScroll: true });
    }
  }

  document.addEventListener("click", async function (event) {
    if (!(event.target instanceof Element)) return;

    const button = event.target.closest("button.more-button, button.sharewave-copy");
    const group = button && button.closest(".shr_wv-buttons");
    if (!group) return;

    if (button.classList.contains("more-button")) {
      const panel = group.querySelector(".more-icons");
      if (!panel || panel.id !== button.getAttribute("aria-controls")) return;

      const expanded = button.getAttribute("aria-expanded") !== "true";
      button.setAttribute("aria-expanded", String(expanded));
      panel.parentElement.hidden = !expanded;
      panel.classList.toggle("show", expanded);
      const path = button.querySelector("svg path");
      if (path) path.setAttribute("d", expanded ? "M19 13H5v-2h14v2z" : "M19 11h-6V5h-2v6H5v2h6v6h2v-6h6z");
      return;
    }

    const url = button.dataset.url;
    if (!url) return;
    let copied = false;
    try {
      if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(url);
        copied = true;
      }
    } catch (error) {
      // Try the legacy selection method when Clipboard API access is denied.
    }
    if (!copied) {
      try {
        copied = copyWithSelection(url, button);
      } catch (error) {
        // Let the status message report the failure.
      }
    }

    const status = group.querySelector(".sharewave-status");
    status.textContent = copied ? sharewaveLabels.copied : sharewaveLabels.copyFailed;
    button.classList.toggle("is-copied", copied);
    window.setTimeout(function () {
      button.classList.remove("is-copied");
      status.textContent = "";
    }, 1800);
  });
}());
