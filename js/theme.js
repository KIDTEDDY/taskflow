
// =====================================
// TASKFLOW THEME MANAGEMENT
// =====================================

const themeToggle = document.getElementById("themeToggle");
const themeIcon = document.getElementById("themeIcon");
const htmlElement = document.documentElement;

// Load saved theme
function loadTheme() {

    const savedTheme = localStorage.getItem("taskflow-theme");

    const theme = savedTheme || "dark";

    htmlElement.setAttribute("data-theme", theme);

    updateThemeIcon(theme);
}

// Update theme icon
function updateThemeIcon(theme) {

    if (theme === "dark") {

        themeIcon.className = "fa-solid fa-sun";

    } else {

        themeIcon.className = "fa-solid fa-moon";

    }

}

// Switch theme
function toggleTheme() {

    const currentTheme =
        htmlElement.getAttribute("data-theme");

    const newTheme =
        currentTheme === "dark" ? "light" : "dark";

    htmlElement.setAttribute("data-theme", newTheme);

    localStorage.setItem("taskflow-theme", newTheme);

    updateThemeIcon(newTheme);

}

// Theme button event
themeToggle.addEventListener("click", toggleTheme);

// Initialize theme
loadTheme();
