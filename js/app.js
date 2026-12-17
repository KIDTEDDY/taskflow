
document.addEventListener("DOMContentLoaded", () => {

    const taskModal = document.getElementById("taskModal");
    const taskForm = document.getElementById("taskForm");

    const createTaskButton =
        document.getElementById("createTaskButton");

    const emptyCreateButton =
        document.getElementById("emptyCreateButton");

    const tasksPageCreateButton =
        document.getElementById("tasksPageCreateButton");

    const closeTaskModal =
        document.getElementById("closeTaskModal");

    const cancelTaskModal =
        document.getElementById("cancelTaskModal");

    const taskModalTitle =
        document.getElementById("taskModalTitle");

    const taskId = document.getElementById("taskId");
    const taskTitle = document.getElementById("taskTitle");
    const taskDescription =
        document.getElementById("taskDescription");

    const taskDueDate = document.getElementById("taskDueDate");
    const taskPriority = document.getElementById("taskPriority");
    const taskStatus = document.getElementById("taskStatus");

    let tasks = [];

// =====================================
// NOTIFICATION SYSTEM VARIABLES
// =====================================

const notificationButton =
    document.getElementById("notificationButton");

const notificationBadge =
    document.getElementById("notificationBadge");

const notificationPanel =
    document.getElementById("notificationPanel");

const notificationList =
    document.getElementById("notificationList");

const notificationSummary =
    document.getElementById("notificationSummary");

const markAllReadButton =
    document.getElementById("markAllReadButton");

// Load saved notifications
let notifications = JSON.parse(
    localStorage.getItem("taskflow-notifications")
) || [];

// =====================================
// NOTIFICATION FUNCTIONS
// =====================================

// Get today's date in YYYY-MM-DD format
function getTodayDate() {
    const today = new Date();

    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, "0");
    const day = String(today.getDate()).padStart(2, "0");

    return `${year}-${month}-${day}`;
}

// Generate notifications from current tasks
function updateNotifications() {

    const today = getTodayDate();

    const todayDate = new Date(today + "T00:00:00");

    const existingNotifications = new Map(
        notifications.map(notification => [
            notification.id,
            notification
        ])
    );

    const updatedNotifications = [];

    tasks.forEach(task => {

        if (
            !task.dueDate ||
            task.status === "Completed"
        ) {
            return;
        }

        const dueDate = new Date(task.dueDate + "T00:00:00");

        if (Number.isNaN(dueDate.getTime())) return;

        const difference = Math.round(
            (dueDate - todayDate) / (1000 * 60 * 60 * 24)
        );

        let notification = null;

        if (difference < 0) {

            notification = {
                id: `overdue-${task.id}-${task.dueDate}`,
                type: "overdue",
                title: "Overdue Task",
                message: `"${task.title}" is overdue.`,
                taskId: task.id
            };

        } else if (difference <= 2) {

            notification = {
                id: `upcoming-${task.id}-${task.dueDate}`,
                type: "upcoming",
                title: "Upcoming Deadline",
                message: `"${task.title}" is due ${
                    difference === 0
                        ? "today"
                        : difference === 1
                            ? "tomorrow"
                            : "in 2 days"
                }.`,
                taskId: task.id
            };

        }

        if (notification) {

            const existing = existingNotifications.get(
                notification.id
            );

            updatedNotifications.push({
                ...notification,
                read: existing ? existing.read : false,
                createdAt: existing
                    ? existing.createdAt
                    : new Date().toISOString()
            });

        }

    });

    notifications = updatedNotifications;

    localStorage.setItem(
        "taskflow-notifications",
        JSON.stringify(notifications)
    );

    renderNotifications();
}

// Display notifications
function renderNotifications() {

    const unreadCount = notifications.filter(
        notification => !notification.read
    ).length;

    notificationBadge.classList.toggle(
        "active",
        unreadCount > 0
    );

    notificationSummary.textContent =
        unreadCount === 0
            ? "You have no new notifications."
            : `You have ${unreadCount} unread notification(s).`;

    if (notifications.length === 0) {

        notificationList.innerHTML = `
            <p class="empty-notifications">
                No notifications yet.
            </p>
        `;

        return;
    }

    notificationList.innerHTML = notifications.map(notification => {

        const icon = notification.type === "overdue"
            ? "fa-triangle-exclamation"
            : "fa-clock";

        return `
	<div class="notification-item ${
	    notification.read ? "" : "unread"
	}"
	data-task-id="${Number(notification.taskId)}"
	title="Click to open this task"
	style="cursor: pointer;">

                <div class="notification-icon">
                    <i class="fa-solid ${icon}"></i>
                </div>

                <div class="notification-content">
    <h4>${escapeHTML(notification.title)}</h4>
    <p>${escapeHTML(notification.message)}</p>
</div>

<button
    type="button"
    class="delete-notification-button"
    data-notification-id="${escapeHTML(notification.id)}"
    title="Delete notification"
    aria-label="Delete notification">
    <i class="fa-solid fa-xmark"></i>
</button>

            </div>
        `;

    }).join("");

}

// =====================================
// NOTIFICATION BUTTON EVENTS
// =====================================

// Open and close notification panel
notificationButton.addEventListener("click", (event) => {

    event.stopPropagation();

    notificationPanel.classList.toggle("active");

});

// Close panel when clicking outside
document.addEventListener("click", (event) => {

    if (
        !notificationPanel.contains(event.target) &&
        !notificationButton.contains(event.target)
    ) {
        notificationPanel.classList.remove("active");
    }

});

// Mark all notifications as read
markAllReadButton.addEventListener("click", () => {

    notifications = notifications.map(notification => ({
        ...notification,
        read: true
    }));

    localStorage.setItem(
        "taskflow-notifications",
        JSON.stringify(notifications)
    );

    renderNotifications();

});
// Clear all notifications
const clearAllNotificationsButton = document.getElementById(
    "clearAllNotificationsButton"
);

clearAllNotificationsButton.addEventListener("click", () => {

    if (notifications.length === 0) {
        alert("There are no notifications to clear.");
        return;
    }

    const confirmed = confirm(
        "Are you sure you want to clear all notifications?"
    );

    if (!confirmed) return;

    notifications = [];

    localStorage.setItem(
        "taskflow-notifications",
        JSON.stringify(notifications)
    );

    renderNotifications();

});

// =====================================
// OPEN TASK FROM NOTIFICATION
// =====================================


document.addEventListener("click", (event) => {

    // Delete an individual notification
    const deleteButton = event.target.closest(".delete-notification-button");

    if (deleteButton) {
        event.stopPropagation();

        const notificationId = deleteButton.dataset.notificationId;

        notifications = notifications.filter(
            notification => notification.id !== notificationId
        );

        localStorage.setItem(
            "taskflow-notifications",
            JSON.stringify(notifications)
        );

        renderNotifications();
        return;
    }

    const notificationItem = event.target.closest(".notification-item");

    if (!notificationItem) return;

    const taskIdFromNotification = Number(
        notificationItem.dataset.taskId
    );

    const task = tasks.find(
        item => Number(item.id) === taskIdFromNotification
    );

    if (!task) {
        alert("This task no longer exists.");
        return;
    }

    notifications = notifications.map(notification => {
        if (Number(notification.taskId) === taskIdFromNotification) {
            return { ...notification, read: true };
        }

        return notification;
    });

    localStorage.setItem(
        "taskflow-notifications",
        JSON.stringify(notifications)
    );

    renderNotifications();
    notificationPanel.classList.remove("active");

    taskId.value = task.id;
    taskTitle.value = task.title;
    taskDescription.value = task.description;
    taskDueDate.value = task.dueDate;
    taskPriority.value = task.priority;
    taskStatus.value = task.status;

    taskModalTitle.textContent = "Edit Task";

    openTaskModal();

});

// =====================================
// PROFILE SETTINGS
// =====================================

const profileUsername = document.getElementById("settingsUsername");
const profileEmail = document.getElementById("settingsEmail");
const profileSettingsForm = document.getElementById("profileSettingsForm");

// Load saved profile
const savedProfile = JSON.parse(
    localStorage.getItem("taskflow-profile")
) || {
    username: "",
    email: ""
};

profileUsername.value = savedProfile.username;
profileEmail.value = savedProfile.email;

// Save profile
profileSettingsForm.addEventListener("submit", (event) => {

    event.preventDefault();

    const profile = {
        username: profileUsername.value.trim(),
        email: profileEmail.value.trim()
    };

    if (!profile.username || !profile.email) {
        alert("Please enter both username and email.");
        return;
    }

    localStorage.setItem(
        "taskflow-profile",
        JSON.stringify(profile)
    );

    alert("Profile settings saved successfully!");

});

// =====================================
// APPEARANCE SETTINGS
// =====================================

const settingsTheme = document.getElementById("settingsTheme");

// Load current theme
settingsTheme.value =
    document.documentElement.getAttribute("data-theme") ||
    localStorage.getItem("taskflow-theme") ||
    "dark";

// Change theme from Settings
settingsTheme.addEventListener("change", () => {

    const selectedTheme = settingsTheme.value;

    document.documentElement.setAttribute(
        "data-theme",
        selectedTheme
    );

    localStorage.setItem("taskflow-theme", selectedTheme);

});

// =====================================
// TASK PREFERENCES
// =====================================

const defaultTaskPriority = document.getElementById("defaultTaskPriority");
const defaultTaskStatus = document.getElementById("defaultTaskStatus");
const saveTaskPreferencesButton = document.getElementById("saveTaskPreferences");

// Load saved preferences
const savedTaskPreferences = JSON.parse(
    localStorage.getItem("taskflow-preferences")
) || {
    priority: "Medium",
    status: "Pending"
};

defaultTaskPriority.value = savedTaskPreferences.priority;
defaultTaskStatus.value = savedTaskPreferences.status;

// Save preferences
saveTaskPreferencesButton.addEventListener("click", () => {

    const preferences = {
        priority: defaultTaskPriority.value,
        status: defaultTaskStatus.value
    };

    localStorage.setItem(
        "taskflow-preferences",
        JSON.stringify(preferences)
    );

    alert("Task preferences saved successfully!");

});


// =====================================
// EXPORT TASKS
// =====================================

const exportTasksButton = document.getElementById("exportTasksButton");

exportTasksButton.addEventListener("click", () => {

    if (tasks.length === 0) {
        alert("There are no tasks to export.");
        return;
    }

    const backupData = {
        application: "TaskFlow",
        exportDate: new Date().toISOString(),
        tasks: tasks
    };

    const jsonData = JSON.stringify(backupData, null, 4);

    const blob = new Blob([jsonData], {
        type: "application/json"
    });

    const url = URL.createObjectURL(blob);

    const downloadLink = document.createElement("a");

    downloadLink.href = url;
    downloadLink.download = "taskflow-backup.json";

    document.body.appendChild(downloadLink);
    downloadLink.click();
    downloadLink.remove();

    URL.revokeObjectURL(url);

    alert("Tasks exported successfully!");

});


// =====================================
// IMPORT TASKS
// =====================================

const importTasksButton = document.getElementById("importTasksButton");
const importTasksFile = document.getElementById("importTasksFile");

// Open file picker
importTasksButton.addEventListener("click", () => {
    importTasksFile.click();
});

// Import selected backup

// Import selected backup
importTasksFile.addEventListener("change", async (event) => {

    const file = event.target.files[0];

    if (!file) return;

    try {

        const reader = new FileReader();

        const fileContent = await new Promise((resolve, reject) => {

            reader.onload = () => resolve(reader.result);
            reader.onerror = () => reject(new Error("Could not read the selected file."));

            reader.readAsText(file);

        });

        const backupData = JSON.parse(fileContent);

        if (
            backupData.application !== "TaskFlow" ||
            !Array.isArray(backupData.tasks)
        ) {
            throw new Error("Invalid TaskFlow backup file.");
        }

        const validTasks = backupData.tasks.every(task =>
            task &&
            typeof task.title === "string" &&
            task.title.trim() !== "" &&
            typeof task.description === "string" &&
            typeof task.dueDate === "string" &&
            ["Low", "Medium", "High"].includes(task.priority) &&
            ["Pending", "In Progress", "Completed"].includes(task.status)
        );

        if (!validTasks) {
            throw new Error("Backup contains invalid task data.");
        }

        if (!confirm("Importing will add these tasks to your database. Existing tasks will remain. Continue?")) {
            return;
        }

        const response = await fetch("api/tasks.php?action=import", {
            method: "POST",
            headers: {
    "Content-Type": "application/json",
    "X-CSRF-Token": document.querySelector('meta[name="csrf-token"]').content
},
            body: JSON.stringify({
                tasks: backupData.tasks
            })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Task import failed.");
        }

        await loadTasks();

        alert("Tasks imported successfully!");

    } catch (error) {

        console.error("Import error:", error);
        alert("Import failed: " + error.message);

    } finally {

        importTasksFile.value = "";

    }

});



// =====================================
// RESET APPLICATION DATA
// =====================================

const resetAppButton = document.getElementById("resetAppButton");

resetAppButton.addEventListener("click", () => {

    const confirmed = confirm(
        "WARNING: This will reset your profile information and preferences. Your database projects and tasks will not be deleted. Continue?"
    );

    if (!confirmed) return;

    // Clear application data
    localStorage.removeItem("taskflow-profile");
    localStorage.removeItem("taskflow-preferences");

// Reset profile fields
profileUsername.value = "";
profileEmail.value = "";

// Reset task preferences
defaultTaskPriority.value = "Medium";
defaultTaskStatus.value = "Pending";

// Refresh application
loadProjects();
renderTasks();

    // Refresh analytics and dashboard
    alert("TaskFlow application data has been reset successfully!");

});


// =====================================
// CALENDAR VARIABLES
// =====================================

let calendarDate = new Date();
let selectedCalendarDate = new Date();

const calendarGrid = document.getElementById("calendarGrid");
const calendarMonthYear = document.getElementById("calendarMonthYear");
const calendarTasksList = document.getElementById("calendarTasksList");
const selectedDateTitle = document.getElementById("selectedDateTitle");

const prevMonthButton = document.getElementById("prevMonth");
const nextMonthButton = document.getElementById("nextMonth");
const todayButton = document.getElementById("todayButton");
// =====================================
// PROJECT MANAGEMENT VARIABLES
// =====================================

const projectModal = document.getElementById("projectModal");
const projectForm = document.getElementById("projectForm");

const createProjectButton =
    document.getElementById("createProjectButton");

const emptyCreateProjectButton =
    document.getElementById("emptyCreateProjectButton");

const closeProjectModal =
    document.getElementById("closeProjectModal");

const cancelProjectModal =
    document.getElementById("cancelProjectModal");

const projectModalTitle =
    document.getElementById("projectModalTitle");

const projectId = document.getElementById("projectId");
const projectName = document.getElementById("projectName");
const projectDescription =
    document.getElementById("projectDescription");

const projectStartDate =
    document.getElementById("projectStartDate");

const projectDeadline =
    document.getElementById("projectDeadline");

const projectStatus =
    document.getElementById("projectStatus");

// PROJECTS WILL BE LOADED FROM MYSQL
let projects = [];
    // OPEN MODAL
    function openTaskModal() {
        taskModal.classList.add("open");
        taskModal.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";
        taskTitle.focus();
    }

    // CLOSE MODAL
    function closeModal() {
        taskModal.classList.remove("open");
        taskModal.setAttribute("aria-hidden", "true");
        document.body.style.overflow = "";
    }
    // OPEN AND CLOSE PROJECT MODAL

function openProjectModal() {

    projectModal.classList.add("open");
    projectModal.setAttribute("aria-hidden", "false");

    document.body.style.overflow = "hidden";

    projectName.focus();
}

function closeProjectModalWindow() {

    projectModal.classList.remove("open");
    projectModal.setAttribute("aria-hidden", "true");

    document.body.style.overflow = "";
}
// PROJECT MODAL BUTTON EVENTS

if (createProjectButton) {
createProjectButton.addEventListener("click", () => {

    projectForm.reset();
    projectId.value = "";

    projectModalTitle.textContent = "Create New Project";

    openProjectModal();

});
}

if (emptyCreateProjectButton) {
    emptyCreateProjectButton.addEventListener("click", () => {

        projectForm.reset();
        projectId.value = "";

        projectModalTitle.textContent = "Create New Project";

        openProjectModal();

    });
}

if (closeProjectModal) {
    closeProjectModal.addEventListener("click", closeProjectModalWindow);
}

if (cancelProjectModal) {
    cancelProjectModal.addEventListener("click", closeProjectModalWindow);
}

if (projectModal) {
    projectModal.addEventListener("click", (event) => {
        if (event.target === projectModal) {
            closeProjectModalWindow();
        }
    });
}
    // OPEN BUTTONS
    if (createTaskButton) {
        createTaskButton.addEventListener("click", openTaskModal);
    }

    if (emptyCreateButton) {
        emptyCreateButton.addEventListener("click", openTaskModal);
    }

    if (tasksPageCreateButton) {
        tasksPageCreateButton.addEventListener("click", openTaskModal);
    }

    // CLOSE BUTTONS
    closeTaskModal.addEventListener("click", closeModal);
    cancelTaskModal.addEventListener("click", closeModal);

    taskModal.addEventListener("click", (event) => {
        if (event.target === taskModal) closeModal();
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") closeModal();
    });

    // SAFE HTML
    function escapeHTML(value) {
        return String(value ?? "").replace(/[&<>"']/g, character => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        })[character]);
    }
    // DATABASE TASK SAVING
async function saveTasks() {
    console.log("Task database saving will be connected next.");
}
// LOAD TASKS FROM DATABASE
async function loadTasks() {
    try {
        const response = await fetch("api/tasks.php");

        if (!response.ok) {
            throw new Error("Failed to load tasks.");
        }

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || "Unable to load tasks.");
        }

        tasks = data.tasks.map(task => ({
            ...task,
            id: Number(task.id)
        }));

        renderTasks();

    } catch (error) {
        console.error("Task loading error:", error);
        alert("Could not load tasks from the database.");
    }
}

// =====================================
// SAVE PROJECTS TO LOCAL STORAGE
// =====================================

// LOAD PROJECTS FROM DATABASE
// =====================================

async function loadProjects() {

    try {

        const response = await fetch("api/projects.php");

        if (!response.ok) {
            throw new Error("Failed to load projects.");
        }

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || "Unable to load projects.");
        }

        projects = data.projects.map(project => ({
            ...project,
            id: Number(project.id)
        }));

        renderProjects();

    } catch (error) {

        console.error("Project loading error:", error);

        alert("Could not load projects from the database.");

    }
}

// =====================================
// DISPLAY PROJECTS
// =====================================

function renderProjects() {

    const projectsGrid =
        document.getElementById("projectsGrid");

    const projectsEmpty =
        document.getElementById("projectsEmpty");

    if (!projectsGrid || !projectsEmpty) return;

    // No projects
    if (projects.length === 0) {
        projectsEmpty.style.display = "block";
        projectsGrid.querySelectorAll(".project-card")
            .forEach(card => card.remove());
        return;
    }

    projectsEmpty.style.display = "none";

    projectsGrid.querySelectorAll(".project-card")
        .forEach(card => card.remove());

    projects.forEach(project => {

        const card = document.createElement("div");

        card.className = "project-card";

        card.innerHTML = `
            <h3>${escapeHTML(project.name)}</h3>

            <p>
                ${escapeHTML(project.description || "No description provided.")}
            </p>

            <span class="project-status">
                ${escapeHTML(project.status)}
            </span>

            <div class="project-dates">
                <p>Start: ${escapeHTML(project.startDate || "Not set")}</p>
                <p>Deadline: ${escapeHTML(project.deadline || "Not set")}</p>
            </div>

            <div class="project-actions">

                <button type="button"
                        class="edit-project"
                        data-id="${project.id}">
                    <i class="fa-solid fa-pen"></i>
                    Edit
                </button>

                <button type="button"
                        class="delete-project"
                        data-id="${project.id}">
                    <i class="fa-solid fa-trash"></i>
                    Delete
                </button>

            </div>
        `;

        projectsGrid.appendChild(card);

    });
}
// =====================================
// CREATE AND UPDATE PROJECTS
// =====================================

// =====================================
// CREATE AND UPDATE PROJECTS
// =====================================

projectForm.addEventListener("submit", async (event) => {

    event.preventDefault();

    const name = projectName.value.trim();

    if (!name) {
        alert("Please enter a project name.");
        return;
    }

    const id = projectId.value;

    const projectData = {
        name: name,
        description: projectDescription.value.trim(),
        startDate: projectStartDate.value,
        deadline: projectDeadline.value,
        status: projectStatus.value
    };

    try {

        const response = await fetch("api/projects.php", {
            method: id ? "PUT" : "POST",
            headers: {
    "Content-Type": "application/json",
    "X-CSRF-Token": document.querySelector('meta[name="csrf-token"]').content
},
            body: JSON.stringify({
                ...projectData,
                ...(id ? { id: Number(id) } : {})
            })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Project operation failed.");
        }

        await loadProjects();

        projectForm.reset();
        projectId.value = "";

        projectModalTitle.textContent = "Create New Project";

        closeProjectModalWindow();

    } catch (error) {

        console.error("Project saving error:", error);
        alert(error.message);

    }

});
// =====================================
// EDIT AND DELETE PROJECTS
// =====================================

document.getElementById("projectsGrid")
    .addEventListener("click", async (event) => {

        const editButton = event.target.closest(".edit-project");
        const deleteButton = event.target.closest(".delete-project");

        // EDIT PROJECT
        if (editButton) {

            const id = Number(editButton.dataset.id);

            const project = projects.find(
                item => item.id === id
            );

            if (!project) return;

            projectId.value = project.id;
            projectName.value = project.name;
            projectDescription.value = project.description || "";
            projectStartDate.value = project.startDate || "";
            projectDeadline.value = project.deadline || "";
            projectStatus.value = project.status;

            projectModalTitle.textContent = "Edit Project";

            openProjectModal();
        }

        // DELETE PROJECT
        if (deleteButton) {

            const id = Number(deleteButton.dataset.id);

            if (!confirm("Are you sure you want to delete this project?")) {
                return;
            }

            try {

               const response = await fetch(
    `api/projects.php?id=${id}`,
    {
        method: "DELETE",
        headers: {
            "X-CSRF-Token": document.querySelector('meta[name="csrf-token"]').content
        }
    }
);

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || "Project deletion failed.");
                }

                await loadProjects();

            } catch (error) {

                console.error("Project deletion error:", error);
                alert(error.message);

            }
        }

    });
// =====================================
// UPDATE DASHBOARD STATISTICS
// =====================================

function updateDashboardStats() {

    const total = tasks.length;

    const completed = tasks.filter(
        task => task.status === "Completed"
    ).length;

    const inProgress = tasks.filter(
        task => task.status === "In Progress"
    ).length;

    // Compare dates without time-of-day differences.
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const overdue = tasks.filter(task => {

        if (!task.dueDate || task.status === "Completed") {
            return false;
        }

        const dueDate = new Date(task.dueDate + "T00:00:00");

        return dueDate < today;

    }).length;

    document.getElementById("totalTasksCount").textContent = total;

    document.getElementById("completedTasksCount").textContent = completed;

    document.getElementById("inProgressTasksCount").textContent = inProgress;

    document.getElementById("overdueTasksCount").textContent = overdue;
}

// =====================================
// CALENDAR - RENDER MONTH
// =====================================

function renderCalendar() {

    if (!calendarGrid || !calendarMonthYear) return;

    const year = calendarDate.getFullYear();
    const month = calendarDate.getMonth();

    const today = new Date();

    calendarMonthYear.textContent =
        calendarDate.toLocaleDateString("en-US", {
            month: "long",
            year: "numeric"
        });

    calendarGrid.innerHTML = "";

    const firstDay = new Date(year, month, 1).getDay();

    const daysInMonth = new Date(year, month + 1, 0).getDate();

    const daysInPreviousMonth =
        new Date(year, month, 0).getDate();

    const totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;

    for (let i = 0; i < totalCells; i++) {

        let day;
        let cellMonth = month;
        let cellYear = year;
        let otherMonth = false;

        if (i < firstDay) {

            day = daysInPreviousMonth - firstDay + i + 1;
            cellMonth = month - 1;
            otherMonth = true;

        } else if (i >= firstDay + daysInMonth) {

            day = i - firstDay - daysInMonth + 1;
            cellMonth = month + 1;
            otherMonth = true;

        } else {

            day = i - firstDay + 1;

        }

        const cellDate = new Date(cellYear, cellMonth, day);

        const dateString = [
            cellDate.getFullYear(),
            String(cellDate.getMonth() + 1).padStart(2, "0"),
            String(cellDate.getDate()).padStart(2, "0")
        ].join("-");

        const dateTasks = tasks.filter(task =>
            task.dueDate === dateString
        );

        const isToday =
            cellDate.toDateString() === today.toDateString();

        const isSelected =
            cellDate.toDateString() ===
            selectedCalendarDate.toDateString();

        const dayElement = document.createElement("div");

        dayElement.className = "calendar-day";

        if (otherMonth) dayElement.classList.add("other-month");
        if (isToday) dayElement.classList.add("today");
        if (isSelected) dayElement.classList.add("selected");

        dayElement.dataset.date = dateString;

        dayElement.innerHTML = `
            <div class="calendar-day-number">${day}</div>

            ${dateTasks.slice(0, 2).map(task => `
                <span class="calendar-task-dot">
                    ${escapeHTML(task.title)}
                </span>
            `).join("")}

            ${dateTasks.length > 2 ? `
                <div class="calendar-more">
                    +${dateTasks.length - 2} more
                </div>
            ` : ""}
        `;

        calendarGrid.appendChild(dayElement);

    }

    renderCalendarTasks();
}

// =====================================
// CALENDAR - NAVIGATION
// =====================================

// Previous month
if (prevMonthButton) {

    prevMonthButton.addEventListener("click", () => {

        calendarDate.setMonth(calendarDate.getMonth() - 1);

        renderCalendar();

    });

}

// Next month
if (nextMonthButton) {

    nextMonthButton.addEventListener("click", () => {

        calendarDate.setMonth(calendarDate.getMonth() + 1);

        renderCalendar();

    });

}

// Go to today
if (todayButton) {

    todayButton.addEventListener("click", () => {

        calendarDate = new Date();
        selectedCalendarDate = new Date();

        renderCalendar();

    });

}

// Select a calendar date
if (calendarGrid) {

    calendarGrid.addEventListener("click",async (event) => {

        const selectedDay = event.target.closest(".calendar-day");

        if (!selectedDay) return;

        const dateParts = selectedDay.dataset.date.split("-");

        selectedCalendarDate = new Date(
            Number(dateParts[0]),
            Number(dateParts[1]) - 1,
            Number(dateParts[2])
        );

        calendarDate = new Date(
            selectedCalendarDate.getFullYear(),
            selectedCalendarDate.getMonth(),
            1
        );

        renderCalendar();

    });

}


// =====================================
// CALENDAR - DISPLAY SELECTED DATE TASKS
// =====================================

function renderCalendarTasks() {

    if (!calendarTasksList || !selectedDateTitle) return;

    const year = selectedCalendarDate.getFullYear();

    const month = String(
        selectedCalendarDate.getMonth() + 1
    ).padStart(2, "0");

    const day = String(
        selectedCalendarDate.getDate()
    ).padStart(2, "0");

    const selectedDate = `${year}-${month}-${day}`;

    selectedDateTitle.textContent =
        "Tasks for " + selectedCalendarDate.toLocaleDateString(
            "en-US",
            {
                month: "long",
                day: "numeric",
                year: "numeric"
            }
        );

    const dateTasks = tasks.filter(task =>
        task.dueDate === selectedDate
    );

    if (dateTasks.length === 0) {

        calendarTasksList.innerHTML = `
            <p class="calendar-empty">
                No tasks scheduled for this date.
            </p>
        `;

        return;
    }

    calendarTasksList.innerHTML = dateTasks.map(task => `

        <div class="calendar-task-item">

            <div>
                <strong>${escapeHTML(task.title)}</strong>

                <small>
                    ${escapeHTML(task.description || "No description")}
                </small>
            </div>

            <span class="recent-task-status">
                ${escapeHTML(task.status)}
            </span>

        </div>

    `).join("");

}

// DISPLAY RECENT TASKS ON DASHBOARD
function renderRecentTasks() {

    const recentTasksList =
        document.getElementById("recentTasksList");

    const recentTasksEmpty =
        document.getElementById("recentTasksEmpty");

    if (!recentTasksList || !recentTasksEmpty) return;

    if (tasks.length === 0) {
        recentTasksEmpty.style.display = "block";
        recentTasksList.innerHTML = "";
        return;
    }

    recentTasksEmpty.style.display = "none";

    const recentTasks = [...tasks]
        .sort((a, b) => Number(b.createdAt || b.id) -
                        Number(a.createdAt || a.id))
        .slice(0, 5);

    recentTasksList.innerHTML = recentTasks.map(task => `
        <div class="recent-task-item">
            <div class="recent-task-info">
                <strong>${escapeHTML(task.title)}</strong>
                <small>Due: ${escapeHTML(task.dueDate || "No date")}</small>
            </div>

            <div class="recent-task-meta">
                <span class="recent-task-status">
                    ${escapeHTML(task.status)}
                </span>
            </div>
        </div>
    `).join("");
}
// =====================================
// KANBAN BOARD - RENDER TASKS
// =====================================

function renderKanbanBoard() {

    const columns = {
        "Pending": document.getElementById("pendingTasks"),
        "In Progress": document.getElementById("inProgressTasks"),
        "Completed": document.getElementById("completedTasks")
    };

    const counters = {
        "Pending": document.getElementById("pendingCount"),
        "In Progress": document.getElementById("inProgressCount"),
        "Completed": document.getElementById("kanbanCompletedCount")
    };

    // Clear existing cards
    Object.values(columns).forEach(column => {
        if (column) column.innerHTML = "";
    });

    const counts = {
        "Pending": 0,
        "In Progress": 0,
        "Completed": 0
    };

    tasks.forEach(task => {

        const status = columns[task.status]
            ? task.status
            : "Pending";

        const column = columns[status];

        if (!column) return;

        counts[status]++;

        const card = document.createElement("div");

        card.className = "kanban-task";
        card.draggable = true;
        card.dataset.id = task.id;

        card.innerHTML = `
            <h4>${escapeHTML(task.title)}</h4>

            <p>${escapeHTML(task.description || "No description")}</p>

            <small>Due: ${escapeHTML(task.dueDate || "No date")}</small>
        `;

        column.appendChild(card);
    });

    // Update column counters
    Object.keys(counters).forEach(status => {

        if (counters[status]) {
            counters[status].textContent = counts[status];
        }

    });

    // Show empty messages
    Object.values(columns).forEach(column => {

        if (column && column.children.length === 0) {
            column.innerHTML = `
                <div class="kanban-empty">
                    No tasks in this column
                </div>
            `;
        }

    });

}

// =====================================
// ANALYTICS DASHBOARD
// =====================================

let taskStatusChart = null;
let taskPriorityChart = null;

function renderAnalytics() {

    // Calculate task statistics
    const total = tasks.length;

    const completed = tasks.filter(
        task => task.status === "Completed"
    ).length;

    const inProgress = tasks.filter(
        task => task.status === "In Progress"
    ).length;

    const pending = tasks.filter(
        task => task.status === "Pending"
    ).length;

    // Update statistics
    document.getElementById("analyticsTotalTasks").textContent = total;

    document.getElementById("analyticsCompletedTasks").textContent = completed;

    document.getElementById("analyticsInProgressTasks").textContent = inProgress;

    document.getElementById("analyticsPendingTasks").textContent = pending;

    // Calculate completion percentage
    const percentage = total === 0
        ? 0
        : Math.round((completed / total) * 100);

    document.getElementById("completionPercentage").textContent =
        percentage + "%";

    document.getElementById("completionProgressBar").style.width =
        percentage + "%";

    // Check Chart.js availability
    if (typeof Chart === "undefined") {
        console.error("Chart.js is not loaded.");
        return;
    }

    const statusCanvas = document.getElementById("taskStatusChart");
    const priorityCanvas = document.getElementById("taskPriorityChart");

    if (!statusCanvas || !priorityCanvas) return;

    // Task Status Distribution
    const statusData = [
        pending,
        inProgress,
        completed
    ];

    if (taskStatusChart) {
        taskStatusChart.data.datasets[0].data = statusData;
        taskStatusChart.update();
    } else {
        taskStatusChart = new Chart(statusCanvas, {
            type: "doughnut",

            data: {
                labels: ["Pending", "In Progress", "Completed"],

                datasets: [{
                    data: statusData,
                    backgroundColor: [
                        "#64748B",
                        "#F59E0B",
                        "#0D9488"
                    ],
                    borderWidth: 0
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: "bottom"
                    }
                }
            }
        });
    }

    // Task Priority Distribution
    const priorityData = [
        tasks.filter(task => task.priority?.toLowerCase() === "low").length,
        tasks.filter(task => task.priority?.toLowerCase() === "medium").length,
        tasks.filter(task => task.priority?.toLowerCase() === "high").length
    ];

    if (taskPriorityChart) {
        taskPriorityChart.data.datasets[0].data = priorityData;
        taskPriorityChart.update();
    } else {
        taskPriorityChart = new Chart(priorityCanvas, {
            type: "bar",

            data: {
                labels: ["Low", "Medium", "High"],

                datasets: [{
                    label: "Number of Tasks",
                    data: priorityData,
                    backgroundColor: [
                        "#0D9488",
                        "#F59E0B",
                        "#EF4444"
                    ],
                    borderRadius: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                },

                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
}

    // DISPLAY TASKS
    function renderTasks() {
     const tbody = document.getElementById("tasksTableBody");

updateDashboardStats();
renderRecentTasks();
renderKanbanBoard();
renderCalendar();
renderAnalytics();
updateNotifications();

if (!tbody) return;

tbody.innerHTML = "";
        if (tasks.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="empty-tasks">
                        No tasks yet. Create your first task!
                    </td>
                </tr>
            `;
            return;
        }

        tasks.forEach(task => {

            const row = document.createElement("tr");

            row.innerHTML = `
                <td>
                    <strong>${escapeHTML(task.title)}</strong>
                    <br>
                    <small>${escapeHTML(task.description)}</small>
                </td>

                <td>${escapeHTML(task.dueDate)}</td>

                <td>
                    <span class="priority-${task.priority.toLowerCase()}">
                        ${escapeHTML(task.priority)}
                    </span>
                </td>

                <td>${escapeHTML(task.status)}</td>

                <td>
                    <div class="task-actions">
                        <button type="button"
                                class="edit-task"
                                data-id="${task.id}">
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>

                        <button type="button"
                                class="delete-task"
                                data-id="${task.id}">
                            <i class="fa-solid fa-trash"></i>
                            Delete
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);
        });
    }
    // =====================================
// KANBAN DRAG AND DROP
// =====================================

const kanbanColumns = document.querySelectorAll(".kanban-tasks");

let draggedTaskId = null;

// Start dragging a task
document.addEventListener("dragstart", (event) => {

    const card = event.target.closest(".kanban-task");

    if (!card) return;

    draggedTaskId = Number(card.dataset.id);

    event.dataTransfer.setData("text/plain", card.dataset.id);

    event.dataTransfer.effectAllowed = "move";

});

// Allow dropping
kanbanColumns.forEach(column => {

    column.addEventListener("dragover", (event) => {

        event.preventDefault();

        event.dataTransfer.dropEffect = "move";

        column.classList.add("drag-over");

    });

    // Remove highlight
    column.addEventListener("dragleave", () => {

        column.classList.remove("drag-over");

    });

    // Drop task into another column

// Drop task into another column
column.addEventListener("drop", async (event) => {

    event.preventDefault();

    column.classList.remove("drag-over");

    const taskId = Number(
        event.dataTransfer.getData("text/plain") || draggedTaskId
    );

    const newStatus = column.dataset.status;

    const task = tasks.find(item => item.id === taskId);

    if (!task || !newStatus) return;

    const oldStatus = task.status;

    if (oldStatus === newStatus) {
        draggedTaskId = null;
        return;
    }

    try {

        const response = await fetch("api/tasks.php", {
            method: "PUT",
            headers: {
    "Content-Type": "application/json",
    "X-CSRF-Token": document.querySelector('meta[name="csrf-token"]').content
},
            body: JSON.stringify({
                id: taskId,
                title: task.title,
                description: task.description,
                dueDate: task.dueDate,
                priority: task.priority,
                status: newStatus
            })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Failed to update task status.");
        }

        await loadTasks();

    } catch (error) {

        console.error("Kanban update error:", error);
        alert(error.message);
        await loadTasks();

    }

    draggedTaskId = null;

});


});

// Clean up after dragging
document.addEventListener("dragend", () => {

    draggedTaskId = null;

    kanbanColumns.forEach(column => {
        column.classList.remove("drag-over");
    });

});
    // CREATE TASK
   // CREATE AND UPDATE TASKS USING DATABASE
taskForm.addEventListener("submit", async (event) => {

    event.preventDefault();

    const title = taskTitle.value.trim();

    if (!title) {
        alert("Please enter a task title.");
        return;
    }

    const id = taskId.value;

    const taskData = {
        title: title,
        description: taskDescription.value.trim(),
        dueDate: taskDueDate.value,
        priority: id ? taskPriority.value : defaultTaskPriority.value,
        status: id ? taskStatus.value : defaultTaskStatus.value
    };

    try {

        let response;

        if (id) {

            response = await fetch("api/tasks.php", {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    ...taskData,
                    id: Number(id)
                })
            });

        } else {

            response = await fetch("api/tasks.php", {
                method: "POST",
            headers: {
    "Content-Type": "application/json",
    "X-CSRF-Token": document.querySelector('meta[name="csrf-token"]').content
},
                body: JSON.stringify(taskData)
            });

        }

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Task operation failed.");
        }

        await loadTasks();

        taskForm.reset();
        taskId.value = "";
        taskModalTitle.textContent = "Create New Task";
        closeModal();

    } catch (error) {

        console.error(error);
        alert(error.message);

    }
});

    // EDIT AND DELETE TASKS
document.getElementById("tasksTableBody")
    .addEventListener("click", async (event) => {

        const editButton = event.target.closest(".edit-task");
        const deleteButton = event.target.closest(".delete-task");

        if (editButton) {
            const id = Number(editButton.dataset.id);
            const task = tasks.find(item => item.id === id);

            if (!task) return;

            taskId.value = task.id;
            taskTitle.value = task.title;
            taskDescription.value = task.description;
            taskDueDate.value = task.dueDate;
            taskPriority.value = task.priority;
            taskStatus.value = task.status;

            taskModalTitle.textContent = "Edit Task";
            openTaskModal();
        }

        if (deleteButton) {
            const id = Number(deleteButton.dataset.id);

            if (!confirm("Are you sure you want to delete this task?")) {
                return;
            }

            try {
                const response = await fetch(`api/tasks.php?id=${id}`, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-Token": document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || "Failed to delete task.");
                }

                await loadTasks();

            } catch (error) {
                console.error(error);
                alert(error.message);
            }
        }
    });
// =====================================
// DELETE ACCOUNT MODAL
// =====================================

const deleteAccountButton = document.getElementById("deleteAccountButton");
const deleteAccountModal = document.getElementById("deleteAccountModal");
const closeDeleteAccountModal = document.getElementById("closeDeleteAccountModal");
const cancelDeleteAccount = document.getElementById("cancelDeleteAccount");
const deleteAccountPassword = document.getElementById("deleteAccountPassword");

function openDeleteAccountModal() {
    deleteAccountModal.classList.add("open");
    deleteAccountModal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
    deleteAccountPassword.value = "";
    deleteAccountPassword.focus();
}

function closeDeleteAccountDialog() {
    deleteAccountModal.classList.remove("open");
    deleteAccountModal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
    deleteAccountPassword.value = "";
}

if (deleteAccountButton && deleteAccountModal) {

    deleteAccountButton.addEventListener("click", openDeleteAccountModal);

    closeDeleteAccountModal.addEventListener("click", closeDeleteAccountDialog);

    cancelDeleteAccount.addEventListener("click", closeDeleteAccountDialog);

    deleteAccountModal.addEventListener("click", (event) => {
        if (event.target === deleteAccountModal) {
            closeDeleteAccountDialog();
        }
    });

}


    console.log("TaskFlow initialized successfully.");
        // LOAD AND DISPLAY SAVED TASKS
loadProjects();
loadTasks();
});
