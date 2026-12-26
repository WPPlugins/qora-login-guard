(() => {
  "use strict";

  const cfg = window.qoraLgDeact || {};
  const init = () => {
    const link =
      document.querySelector('tr[data-plugin="qora-login-guard/qora-login-guard.php"] .deactivate a') ||
      document.querySelector('a[id*="deactivate-qora-login-guard"]');
    const modal = document.getElementById("qora-lg-deact-modal");
    const backdrop = document.getElementById("qora-lg-deact-backdrop");
    if (!link || !modal || !backdrop) return;

    const deactUrl = link.getAttribute("href");
    const submitBtn = document.getElementById("qora-lg-deact-submit");
    const skipBtn = document.getElementById("qora-lg-deact-skip");
    const deleteCb = document.getElementById("qora-lg-delete-data");

    const closeModal = () => {
      modal.classList.remove("is-open");
      backdrop.classList.remove("is-open");
    };

    link.addEventListener("click", (e) => {
      e.preventDefault();
      modal.classList.add("is-open");
      backdrop.classList.add("is-open");
    });

    backdrop.addEventListener("click", closeModal);
    modal.querySelector(".qora-lg-deact-close")?.addEventListener("click", closeModal);

    modal.querySelectorAll('input[name="qora_lg_deact_reason"]').forEach((radio) => {
      radio.addEventListener("change", () => {
        modal.querySelectorAll(".qora-lg-reason-item").forEach((item) => item.classList.remove("is-selected"));
        radio.closest(".qora-lg-reason-item")?.classList.add("is-selected");
      });
    });

    const runCleanupAndDeactivate = (reason, details, btn) => {
      const deleteData = deleteCb?.checked ? "1" : "0";
      if (!reason && deleteData !== "1") {
        window.location.href = deactUrl;
        return;
      }
      if (btn) {
        btn.disabled = true;
        btn.textContent = cfg.processing || "Processing...";
      }
      const body = new URLSearchParams({
        action: "qora_lg_deactivation_cleanup",
        nonce: cfg.nonce || "",
        reason: reason || "",
        details: details || "",
        delete_data: deleteData,
      });
      fetch(cfg.ajaxUrl, { method: "POST", body })
        .catch(() => {})
        .finally(() => {
          window.location.href = deactUrl;
        });
    };

    submitBtn?.addEventListener("click", () => {
      const checked = modal.querySelector('input[name="qora_lg_deact_reason"]:checked');
      const reason = checked ? checked.value : "";
      const details = checked?.closest(".qora-lg-reason-item")?.querySelector("textarea")?.value || "";
      runCleanupAndDeactivate(reason, details, submitBtn);
    });

    skipBtn?.addEventListener("click", () => {
      runCleanupAndDeactivate("", "", skipBtn);
    });
  };

  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", init);
  else init();
})();
