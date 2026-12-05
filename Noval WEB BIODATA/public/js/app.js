(() => {
    "use strict";

    /* Flash message: close button and auto-dismiss */
    document.querySelectorAll("[data-dismiss-alert]").forEach((button) => {
        button.addEventListener("click", () => {
            const alert = button.closest(".alert");
            if (alert) {
                alert.remove();
            }
        });
    });

    const flash = document.querySelector(".flash-message");
    if (flash) {
        window.setTimeout(() => {
            flash.classList.add("is-hiding");
            window.setTimeout(() => flash.remove(), 280);
        }, 6000);
    }

    /* Show / hide password */
    document.querySelectorAll("[data-password-toggle]").forEach((button) => {
        button.addEventListener("click", () => {
            const input = document.getElementById("password");
            if (!input) {
                return;
            }

            const show = input.type === "password";
            input.type = show ? "text" : "password";
            button.classList.toggle("is-visible", show);
            button.setAttribute("aria-label", show ? "Sembunyikan password" : "Tampilkan password");
        });
    });

    /* Fill demo credentials */
    document.querySelectorAll("[data-demo-login]").forEach((button) => {
        button.addEventListener("click", () => {
            const login = document.getElementById("login");
            const password = document.getElementById("password");

            if (login) {
                login.value = button.dataset.demoLogin || "";
            }

            if (password) {
                password.value = button.dataset.demoPassword || "";
            }

            const fillLabel = button.querySelector(".demo-fill");
            if (fillLabel) {
                fillLabel.textContent = "Terisi";
            }

            if (login) {
                login.focus();
            }
        });
    });

    /* Custom gender radio selection */
    document.querySelectorAll(".radio-card input").forEach((radio) => {
        radio.addEventListener("change", () => {
            const group = radio.closest(".radio-grid");
            if (!group) {
                return;
            }

            group.querySelectorAll(".radio-card").forEach((card) => {
                card.classList.toggle("is-selected", card.contains(radio) && radio.checked);
            });
        });
    });

    /* Photo file preview */
    const photoInput = document.querySelector("[data-photo-input]");
    if (photoInput) {
        const preview = document.querySelector("[data-photo-preview]");
        const fallback = document.querySelector("[data-photo-fallback]");
        const nameInput = document.getElementById("nama_lengkap");

        const getInitials = (value) => {
            const words = value.trim().split(/\s+/).filter(Boolean).slice(0, 2);
            const initials = words.map((word) => word.charAt(0).toUpperCase()).join("");
            return initials || "M";
        };

        if (nameInput && fallback && preview && preview.hidden) {
            nameInput.addEventListener("input", () => {
                if (preview.hidden) {
                    fallback.textContent = getInitials(nameInput.value);
                }
            });
        }

        photoInput.addEventListener("change", () => {
            const file = photoInput.files && photoInput.files[0];
            if (!file || !file.type.startsWith("image/")) {
                return;
            }

            const objectUrl = URL.createObjectURL(file);
            if (preview) {
                if (preview.dataset.objectUrl) {
                    URL.revokeObjectURL(preview.dataset.objectUrl);
                }

                preview.src = objectUrl;
                preview.hidden = false;
                preview.dataset.objectUrl = objectUrl;
            }

            if (fallback) {
                fallback.hidden = true;
            }
        });
    }

    /* Delete confirmation dialog */
    const dialog = document.getElementById("delete-dialog");
    const deleteForm = document.getElementById("delete-form");
    const deleteName = dialog ? dialog.querySelector("[data-delete-name]") : null;

    if (dialog && deleteForm) {
        document.querySelectorAll("[data-delete-url]").forEach((button) => {
            button.addEventListener("click", () => {
                deleteForm.setAttribute("action", button.dataset.deleteUrl || "");

                if (deleteName) {
                    deleteName.textContent = button.dataset.deleteName || "mahasiswa";
                }

                if (typeof dialog.showModal === "function") {
                    dialog.showModal();
                } else if (window.confirm("Hapus biodata ini secara permanen?")) {
                    deleteForm.submit();
                }
            });
        });

        dialog.querySelectorAll("[data-close-dialog]").forEach((button) => {
            button.addEventListener("click", () => dialog.close());
        });

        dialog.addEventListener("click", (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });

        dialog.addEventListener("close", () => {
            deleteForm.removeAttribute("action");
        });
    }
})();
