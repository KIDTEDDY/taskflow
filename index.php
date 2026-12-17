<?php
require_once __DIR__ . "/includes/auth_check.php";
require_once __DIR__ . "/config/csrf.php";
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">

    <title>TaskFlow - Smart Task Management</title>

<!-- Professional Browser Tab Icon -->
<link rel="icon" type="image/svg+xml" href="/favicon.svg?v=2">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>

<body>

<div class="app-container">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-check-double"></i>
            </div>
            <span>Taskcontroller</span>
        </div>

        <div class="sidebar-content">

            <p class="menu-label">WORKSPACE</p>

            <nav class="navigation">

                <button class="nav-link active" data-page="dashboard">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </button>

                <button class="nav-link" data-page="tasks">
                    <i class="fa-solid fa-list-check"></i>
                    <span>My Tasks</span>
                </button>

                <button class="nav-link" data-page="projects">
                    <i class="fa-solid fa-folder"></i>
                    <span>Projects</span>
                </button>

                <button class="nav-link" data-page="kanban">
                    <i class="fa-solid fa-table-columns"></i>
                    <span>Kanban Board</span>
                </button>

                <button class="nav-link" data-page="calendar">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Calendar</span>
                </button>

            </nav>

            <p class="menu-label">INSIGHTS</p>

            <nav class="navigation">

                <button class="nav-link" data-page="analytics">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Analytics</span>
                </button>

            </nav>

            <p class="menu-label">PREFERENCES</p>

            <nav class="navigation">

                <button class="nav-link" data-page="settings">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </button>

            </nav>

        </div>

        <!-- USER PROFILE -->
        <div class="sidebar-profile">

            <?php
$userName = $_SESSION["user_name"] ?? "User";
$nameParts = preg_split('/\s+/', trim($userName));
$initials = strtoupper(
    mb_substr($nameParts[0], 0, 1) .
    (isset($nameParts[1]) ? mb_substr($nameParts[1], 0, 1) : "")
);
?>

<div class="avatar">
    <?= htmlspecialchars($initials, ENT_QUOTES, "UTF-8") ?>
</div>

<div class="profile-info">
    <h4><?= htmlspecialchars($userName, ENT_QUOTES, "UTF-8") ?></h4>
    <p>Free Account</p>
</div>

            <button class="profile-menu" aria-label="Profile menu">
                <i class="fa-solid fa-ellipsis"></i>
            </button>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-left">

                <button class="icon-button menu-toggle"
                        id="menuToggle"
                        aria-label="Toggle sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div>
                    <p class="breadcrumb">Workspace / <span id="breadcrumbPage">Dashboard</span></p>
                    <h2 id="pageTitle">Dashboard</h2>
                </div>

            </div>

            <div class="topbar-actions">

                <button class="icon-button" id="themeToggle"
                        aria-label="Switch theme">
                    <i class="fa-solid fa-sun" id="themeIcon"></i>
                </button>


<button class="icon-button notification-button"
        id="notificationButton"
        aria-label="Notifications"
        type="button">
    <i class="fa-regular fa-bell"></i>
    <span class="notification-dot" id="notificationBadge"></span>
</button>


<!-- NOTIFICATION PANEL -->
<div class="notification-panel" id="notificationPanel">

    <div class="notification-header">
        <div>
            <h3>Notifications</h3>
            <p id="notificationSummary">You have no new notifications.</p>
        </div>

	<div class="notification-header-actions">
	    <button type="button" id="markAllReadButton">Mark all read</button>
	    <button type="button" id="clearAllNotificationsButton">Clear all</button>
	</div>
    </div>

    <div class="notification-list" id="notificationList">
        <p class="empty-notifications">
            No notifications yet.
        </p>
    </div>

</div>

                <button class="create-button" id="createTaskButton">
                    <i class="fa-solid fa-plus"></i>
                    <span>New Task</span>
                </button>
                <span class="user-name">
    <?= htmlspecialchars($_SESSION["user_name"] ?? "User") ?>
</span>

<a href="auth/logout.php" class="create-button">
    <i class="fa-solid fa-right-from-bracket"></i>
    <span>Logout</span>
</a>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <section class="page-content">

            <!-- DASHBOARD -->
            <section class="page-section active" id="dashboard">

                <div class="welcome-section">
                    <div>
                        <h1>Welcome back, <?= htmlspecialchars($_SESSION["user_name"] ?? "User", ENT_QUOTES, "UTF-8") ?>! 👋</h1>
                        <p>Here's what's happening with your tasks today.</p>
                    </div>
                </div>

                <!-- STATISTICS -->
                <div class="stats-grid">

                    <article class="stat-card">
                        <div class="stat-top">
                            <span>Total Tasks</span>
                            <div class="stat-icon purple">
                                <i class="fa-solid fa-list-check"></i>
                            </div>
                        </div>
                        <h2 id="totalTasksCount">0</h2>                        <p>All your tasks</p>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <span>Completed</span>
                            <div class="stat-icon green">
                                <i class="fa-solid fa-check"></i>
                            </div>
                        </div>
                        <h2 id="completedTasksCount">0</h2>
                        <p>Successfully completed</p>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <span>In Progress</span>
                            <div class="stat-icon blue">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                        </div>
                        <h2 id="inProgressTasksCount">0</h2><h2>0</h2>
                        <p>Currently working on</p>
                    </article>

                    <article class="stat-card">
                        <div class="stat-top">
                            <span>Overdue</span>
                            <div class="stat-icon red">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>
                        </div>
                        <h2 id="overdueTasksCount">0</h2><h2>0</h2>
                        <p>Tasks past their deadline</p>
                    </article>

                </div>

                <!-- DASHBOARD LOWER SECTION -->
                <div class="dashboard-grid">

                    <div class="content-card">

                        <div class="card-header">
                            <div>
                                <h3>Recent Tasks</h3>
                                <p>Your latest activities</p>
                            </div>

                            <button class="text-button" data-go="tasks">
                                View all
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>

                        <div class="empty-state" id="recentTasksEmpty">
                            <div class="empty-icon">
                                <i class="fa-solid fa-clipboard-list"></i>
                            </div>
                            <h3>No tasks yet</h3>
                            <p>Create your first task to get started.</p>
                            <button class="create-button" id="emptyCreateButton">
                                <i class="fa-solid fa-plus"></i>
                                Create Task
                            </button>
                        </div>
                        <div id="recentTasksList" class="recent-tasks-list"></div>

                    </div>

                    <div class="content-card">

                        <div class="card-header">
                            <div>
                                <h3>Productivity</h3>
                                <p>Your task completion rate</p>
                            </div>
                        </div>

                        <div class="productivity-empty">
                            <i class="fa-solid fa-chart-pie"></i>
                            <p>Analytics will appear here as you complete tasks.</p>
                        </div>

                    </div>

                </div>

            </section>

            <!-- OTHER PAGES -->

    <section class="page-section" id="tasks">

        <div class="page-heading">
            <h1>My Tasks</h1>
            <p>Organize and manage all your tasks.</p>
        </div>

        <!-- TASKS CONTAINER -->
        <div class="content-card">

            <div class="card-header">
                <div>
                    <h2>All Tasks</h2>
                    <p>View and manage your tasks.</p>
                </div>

                <button type="button" class="create-button"
                        id="tasksPageCreateButton">
                    + New Task
                </button>
            </div>

            <div class="table-responsive">
                <table class="tasks-table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Due Date</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="tasksTableBody">
                        <tr>
                            <td colspan="5" class="empty-tasks">
                                No tasks yet. Create your first task!
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

    </section>


           <!-- PROJECTS PAGE -->
<section class="page-section" id="projects">

    <div class="page-heading">
        <h1>Projects</h1>
        <p>Manage your projects and track progress.</p>
    </div>

    <div class="content-card">

        <div class="card-header">
            <div>
                <h2>My Projects</h2>
                <p>Organize your work into projects.</p>
            </div>

            <button type="button"
                    class="create-button"
                    id="createProjectButton">
                <i class="fa-solid fa-plus"></i>
                New Project
            </button>
        </div>

        <div class="projects-grid" id="projectsGrid">

            <div class="empty-state" id="projectsEmpty">
                <div class="empty-icon">
                    <i class="fa-solid fa-folder-open"></i>
                </div>

                <h3>No projects yet</h3>

                <p>Create your first project to get started.</p>

                <button type="button"
                        class="create-button"
                        id="emptyCreateProjectButton">
                    <i class="fa-solid fa-plus"></i>
                    Create Project
                </button>
            </div>

        </div>

    </div>

</section>

<!-- KANBAN BOARD PAGE -->
<section class="page-section" id="kanban">

    <div class="page-heading">
        <h1>Kanban Board</h1>
        <p>Visualize your workflow and track task progress.</p>
    </div>

    <div class="kanban-board">

        <!-- PENDING COLUMN -->
        <div class="kanban-column">

            <div class="kanban-column-header">
                <h3>Pending</h3>
                <span id="pendingCount">0</span>
            </div>

            <div class="kanban-tasks"
                 id="pendingTasks"
                 data-status="Pending">
            </div>

        </div>

        <!-- IN PROGRESS COLUMN -->
        <div class="kanban-column">

            <div class="kanban-column-header">
                <h3>In Progress</h3>
                <span id="inProgressCount">0</span>
            </div>

            <div class="kanban-tasks"
                 id="inProgressTasks"
                 data-status="In Progress">
            </div>

        </div>

        <!-- COMPLETED COLUMN -->
        <div class="kanban-column">

            <div class="kanban-column-header">
                <h3>Completed</h3>
                <span id="kanbanCompletedCount">0</span>
            </div>

            <div class="kanban-tasks"
                 id="completedTasks"
                 data-status="Completed">
            </div>

        </div>

    </div>

</section>

           <!-- CALENDAR PAGE -->
<section class="page-section" id="calendar">

    <div class="page-heading">
        <h1>Calendar</h1>
        <p>Manage your deadlines and schedules.</p>
    </div>

    <div class="calendar-container">

        <!-- CALENDAR HEADER -->
        <div class="calendar-header">

            <div>
                <h2 id="calendarMonthYear">December 2026</h2>
                <p>View and manage your task deadlines.</p>
            </div>

            <div class="calendar-navigation">

                <button type="button" id="prevMonth">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <button type="button" id="todayButton">
                    Today
                </button>

                <button type="button" id="nextMonth">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

            </div>

        </div>

        <!-- WEEKDAYS -->
        <div class="calendar-weekdays">
            <div>Sun</div>
            <div>Mon</div>
            <div>Tue</div>
            <div>Wed</div>
            <div>Thu</div>
            <div>Fri</div>
            <div>Sat</div>
        </div>

        <!-- CALENDAR DAYS -->
        <div class="calendar-grid" id="calendarGrid">
        </div>

    </div>

    <!-- SELECTED DATE TASKS -->
    <div class="content-card calendar-task-card">

        <div class="card-header">
            <div>
                <h3 id="selectedDateTitle">Tasks for selected date</h3>
                <p>Tasks scheduled for this day.</p>
            </div>
        </div>

        <div id="calendarTasksList">
            <p class="calendar-empty">Select a date to view tasks.</p>
        </div>

    </div>

</section>


<!-- ANALYTICS PAGE -->
<section class="page-section" id="analytics">

    <div class="page-heading">
        <h1>Analytics</h1>
        <p>Analyze your productivity and performance.</p>
    </div>

    <!-- ANALYTICS STATISTICS -->
    <div class="analytics-stats">

        <div class="analytics-stat-card">
            <div class="analytics-stat-icon">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <div>
                <p>Total Tasks</p>
                <h2 id="analyticsTotalTasks">0</h2>
            </div>
        </div>

        <div class="analytics-stat-card">
            <div class="analytics-stat-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <p>Completed Tasks</p>
                <h2 id="analyticsCompletedTasks">0</h2>
            </div>
        </div>

        <div class="analytics-stat-card">
            <div class="analytics-stat-icon">
                <i class="fa-solid fa-spinner"></i>
            </div>
            <div>
                <p>In Progress</p>
                <h2 id="analyticsInProgressTasks">0</h2>
            </div>
        </div>

        <div class="analytics-stat-card">
            <div class="analytics-stat-icon">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <p>Pending Tasks</p>
                <h2 id="analyticsPendingTasks">0</h2>
            </div>
        </div>

    </div>

    <!-- COMPLETION RATE -->
    <div class="content-card analytics-completion-card">

        <div class="card-header">
            <div>
                <h3>Task Completion Rate</h3>
                <p>Your overall productivity progress.</p>
            </div>
            <h2 id="completionPercentage">0%</h2>
        </div>

        <div class="completion-progress">
            <div class="completion-progress-bar"
                 id="completionProgressBar">
            </div>
        </div>

    </div>

    <!-- CHARTS -->
    <div class="analytics-charts">

        <div class="content-card">
            <div class="card-header">
                <div>
                    <h3>Task Status Distribution</h3>
                    <p>Overview of your task statuses.</p>
                </div>
            </div>

            <div class="analytics-chart-container">
                <canvas id="taskStatusChart"></canvas>
            </div>
        </div>

        <div class="content-card">
            <div class="card-header">
                <div>
                    <h3>Task Priority Distribution</h3>
                    <p>Tasks grouped by priority.</p>
                </div>
            </div>

            <div class="analytics-chart-container">
                <canvas id="taskPriorityChart"></canvas>
            </div>
        </div>

    </div>

</section>



<!-- SETTINGS PAGE -->
<section class="page-section" id="settings">

    <div class="page-heading">
        <h1>Settings</h1>
        <p>Customize your TaskFlow experience.</p>
    </div>

    <!-- PROFILE SETTINGS -->
    <div class="content-card settings-card">

        <div class="card-header">
            <div>
                <h3><i class="fa-solid fa-user"></i> Profile Settings</h3>
                <p>Manage your personal information.</p>
            </div>
        </div>

        <form id="profileSettingsForm">

            <div class="settings-form-grid">

                <div class="form-group">
                    <label for="settingsUsername">Username</label>
                    <input
                        type="text"
                        id="settingsUsername"
                        placeholder="Enter your username"
                        maxlength="50"
                    >
                </div>

                <div class="form-group">
                    <label for="settingsEmail">Email Address</label>
                    <input
                        type="email"
                        id="settingsEmail"
                        placeholder="Enter your email"
                    >
                </div>

            </div>

            <button type="submit" class="primary-button">
                <i class="fa-solid fa-save"></i>
                Save Profile
            </button>

        </form>

    </div>

    <!-- APPEARANCE SETTINGS -->
    <div class="content-card settings-card">

        <div class="card-header">
            <div>
                <h3><i class="fa-solid fa-palette"></i> Appearance</h3>
                <p>Choose your preferred application theme.</p>
            </div>
        </div>

        <div class="settings-option">
            <div>
                <strong>Application Theme</strong>
                <p>Switch between dark and light mode.</p>
            </div>

            <select id="settingsTheme">
                <option value="dark">Dark Mode</option>
                <option value="light">Light Mode</option>
            </select>
        </div>

    </div>

    <!-- TASK PREFERENCES -->
    <div class="content-card settings-card">

        <div class="card-header">
            <div>
                <h3><i class="fa-solid fa-list-check"></i> Task Preferences</h3>
                <p>Set your default task options.</p>
            </div>
        </div>

        <div class="settings-form-grid">

            <div class="form-group">
                <label for="defaultTaskPriority">Default Priority</label>
                <select id="defaultTaskPriority">
                    <option value="Low">Low</option>
                    <option value="Medium" selected>Medium</option>
                    <option value="High">High</option>
                </select>
            </div>

            <div class="form-group">
                <label for="defaultTaskStatus">Default Status</label>
                <select id="defaultTaskStatus">
                    <option value="Pending" selected>Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>

        </div>

        <button type="button" id="saveTaskPreferences"
                class="primary-button">
            <i class="fa-solid fa-save"></i>
            Save Preferences
        </button>

    </div>

    <!-- DATA MANAGEMENT -->
    <div class="content-card settings-card">

        <div class="card-header">
            <div>
                <h3><i class="fa-solid fa-database"></i> Data Management</h3>
                <p>Back up and restore your TaskFlow data.</p>
            </div>
        </div>

        <div class="settings-actions">

            <button type="button" id="exportTasksButton"
                    class="secondary-button">
                <i class="fa-solid fa-download"></i>
                Export Tasks
            </button>

            <button type="button" id="importTasksButton"
                    class="secondary-button">
                <i class="fa-solid fa-upload"></i>
                Import Tasks
            </button>

            <input
                type="file"
                id="importTasksFile"
                accept=".json,application/json"
                hidden
            >

        </div>

    </div>

    <!-- DANGER ZONE -->
    <div class="content-card settings-card danger-zone">

        <div class="card-header">
            <div>
                <h3><i class="fa-solid fa-triangle-exclamation"></i> Danger Zone</h3>
                <p>Delete your application data permanently.</p>
            </div>
        </div>

        <button type="button" id="resetAppButton"
        class="danger-button">
    <i class="fa-solid fa-trash"></i>
    Reset Application Data
	</button>
	<hr>

<h4>Delete Account</h4>

<p>
    Permanently delete your account, tasks, and projects.
    This action cannot be undone.
</p>

<button type="button" id="deleteAccountButton"
        class="danger-button">
    <i class="fa-solid fa-user-xmark"></i>
    Delete My Account
</button>

    </div>

</section>


        </section>

    </main>

</div>

<!-- CREATE / EDIT TASK MODAL -->
<div class="modal-backdrop" id="taskModal" aria-hidden="true">

    <div class="task-modal">

        <div class="modal-header">
            <div>
                <h2 id="taskModalTitle">Create New Task</h2>
                <p>Enter your task information below.</p>
            </div>

            <button type="button" id="closeTaskModal"
                    class="modal-close">
                &times;
            </button>
        </div>

        <form id="taskForm">

            <input type="hidden" id="taskId">

            <div class="form-group">
                <label for="taskTitle">Task Title *</label>
                <input
                    type="text"
                    id="taskTitle"
                    placeholder="Enter task title"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="taskDescription">Description</label>
                <textarea
                    id="taskDescription"
                    rows="4"
                    placeholder="Describe your task..."
                ></textarea>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="taskDueDate">Due Date *</label>
                    <input
                        type="date"
                        id="taskDueDate"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="taskPriority">Priority</label>
                    <select id="taskPriority">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High</option>
                    </select>
                </div>

            </div>

            <div class="form-group">
                <label for="taskStatus">Status</label>
                <select id="taskStatus">
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" id="cancelTaskModal"
                        class="secondary-button">
                    Cancel
                </button>

                <button type="submit" class="create-button">
                    <i class="fa-solid fa-plus"></i>
                    <span>Save Task</span>
                </button>
            </div>

        </form>

    </div>

</div>
<!-- DELETE ACCOUNT MODAL -->
<div class="modal-backdrop" id="deleteAccountModal" aria-hidden="true">

    <div class="task-modal">

        <div class="modal-header">
            <div>
                <h2>Delete Your Account</h2>
                <p>This action permanently deletes your account and its data.</p>
            </div>

            <button type="button" class="modal-close"
                    id="closeDeleteAccountModal">
                &times;
            </button>
        </div>

        <form method="POST" action="auth/delete_account.php">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="form-group">
                <label for="deleteAccountPassword">
                    Enter your current password
                </label>

                <input
                    type="password"
                    id="deleteAccountPassword"
                    name="password"
                    placeholder="Your current password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="modal-actions">

                <button type="button" class="secondary-button"
                        id="cancelDeleteAccount">
                    Cancel
                </button>

                <button type="submit" class="danger-button">
                    Permanently Delete Account
                </button>

            </div>

        </form>

    </div>

</div>
<!-- CREATE / EDIT PROJECT MODAL -->
<div class="modal-backdrop" id="projectModal" aria-hidden="true">

    <div class="task-modal">

        <div class="modal-header">
            <div>
                <h2 id="projectModalTitle">Create New Project</h2>
                <p>Enter your project information below.</p>
            </div>

            <button type="button"
                    id="closeProjectModal"
                    class="modal-close">
                &times;
            </button>
        </div>

        <form id="projectForm">

            <input type="hidden" id="projectId">

            <div class="form-group">
                <label for="projectName">Project Name *</label>
                <input
                    type="text"
                    id="projectName"
                    placeholder="Enter project name"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="projectDescription">Description</label>
                <textarea
                    id="projectDescription"
                    rows="4"
                    placeholder="Describe your project..."
                ></textarea>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="projectStartDate">Start Date</label>
                    <input type="date" id="projectStartDate">
                </div>

                <div class="form-group">
                    <label for="projectDeadline">Deadline</label>
                    <input type="date" id="projectDeadline">
                </div>

            </div>

            <div class="form-group">
                <label for="projectStatus">Project Status</label>

                <select id="projectStatus">
                    <option value="Planning">Planning</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                    <option value="On Hold">On Hold</option>
                </select>
            </div>

            <div class="modal-actions">

                <button type="button"
                        id="cancelProjectModal"
                        class="secondary-button">
                    Cancel
                </button>

                <button type="submit" class="create-button">
                    <i class="fa-solid fa-plus"></i>
                    <span>Save Project</span>
                </button>

            </div>

        </form>

    </div>

</div>
<!-- JAVASCRIPT -->
<!-- CHART.JS LIBRARY -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- TASKFLOW JAVASCRIPT -->
<script src="js/theme.js"></script>
<script src="js/navigation.js"></script>
<script src="js/app.js?v=5"></script>

</body>
</html>
