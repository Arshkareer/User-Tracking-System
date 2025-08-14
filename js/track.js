document.addEventListener("DOMContentLoaded", () => {
    // Track all button clicks (single or double)
    document.querySelectorAll("button").forEach(button => {
        button.addEventListener("click", (e) => {
            const buttonId = button.id || "unknown";
            const clickType = (e.detail === 2) ? "double" : "single";

            // Send tracking data to PHP
            fetch("track.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: `action_type=button_click&button_id=${buttonId}&click_type=${clickType}`
            });
        });
    });

    // Theme toggle button
    const toggleBtn = document.getElementById("themeToggle");
    if (toggleBtn) {
        toggleBtn.addEventListener("click", () => {
            // Toggle class (simple light/dark switch)
            const body = document.body;
            const isDark = body.classList.toggle("dark");
            const themeMode = isDark ? "dark" : "light";

            // Log theme toggle
            fetch("track.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: `action_type=theme_toggle&theme_mode=${themeMode}`
            });
        });
    }
});
