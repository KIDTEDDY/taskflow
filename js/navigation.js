
// =====================================
// TASKFLOW NAVIGATION
// =====================================

const navigationLinks =
    document.querySelectorAll(".nav-link");

const pageSections =
    document.querySelectorAll(".page-section");

const pageTitle =
    document.getElementById("pageTitle");

const breadcrumbPage =
    document.getElementById("breadcrumbPage");

const sidebar =
    document.getElementById("sidebar");

// Change application page
function navigateToPage(pageName) {

    // Hide all pages
    pageSections.forEach(section => {

        section.classList.remove("active");

    });

    // Remove active navigation
    navigationLinks.forEach(link => {

        link.classList.remove("active");

    });

    // Show selected page
    const selectedPage =
        document.getElementById(pageName);

    if (!selectedPage) return;

    selectedPage.classList.add("active");

    // Activate selected navigation
    const selectedLink =
        document.querySelector(
            `.nav-link[data-page="${pageName}"]`
        );

    if (selectedLink) {

        selectedLink.classList.add("active");

    }

    // Update page heading
    const title =
        selectedLink?.querySelector("span")?.textContent
        || pageName;

    pageTitle.textContent = title;

    breadcrumbPage.textContent = title;

    // Close mobile sidebar
    sidebar.classList.remove("open");

}

// Navigation button events
navigationLinks.forEach(link => {

    link.addEventListener("click", () => {

        const pageName = link.dataset.page;

        navigateToPage(pageName);

    });

});

// Dashboard View All button
document.querySelectorAll("[data-go]").forEach(button => {

    button.addEventListener("click", () => {

        navigateToPage(button.dataset.go);

    });

});

// Mobile sidebar toggle
const menuToggle =
    document.getElementById("menuToggle");

menuToggle.addEventListener("click", () => {

    sidebar.classList.toggle("open");

});
