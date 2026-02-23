function initShortcuts() {
    document.querySelectorAll("[data-shortcut]").forEach((button) => {
        if (button.dataset.shortcutBound) return;
        button.dataset.shortcutBound = "true";

        button.addEventListener(
            "click",
            function (e) {
                const needsConfirm =
                    button.dataset.shortcut.includes("confirm");
                if (button.dataset.triggered === "true") return;
                if (!needsConfirm) return;

                e.preventDefault();
                e.stopImmediatePropagation();

                showAlert(button);
            },
            true
        );
    });

    document.addEventListener("keydown", function (event) {
        const isMac = navigator.platform.toUpperCase().includes("MAC");
        const isCtrl = (isMac && event.metaKey) || (!isMac && event.ctrlKey);
        const key = event.key.toLowerCase();

        if (!isCtrl) return;

        const shortcutMap = {
            s: "save",
            q: "new",
            p: "print",
        };

        const shortcutType = shortcutMap[key];
        if (!shortcutType) return;

        event.preventDefault();

        const btn = document.querySelector(
            `[data-shortcut*="${shortcutType}"]`
        );
        if (btn && !btn.disabled) {
            showAlert(btn);
        } else {
            console.warn(
                `Tombol dengan data-shortcut*="${shortcutType}" tidak ditemukan atau disabled.`
            );
        }
    });
}
