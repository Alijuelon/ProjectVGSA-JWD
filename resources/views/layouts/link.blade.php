    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #1e3a8a;
            /* Indigo-900 */
            --accent-color: #06b6d4;
            /* Cyan-600 */
            --dark-bg: #0f172a;
            /* Slate-900 */
        }

        body {
            background-color: #f0f2f5;
            min-height: 100vh;
        }

        /* Styling for the main content area */
        .main-content {
            padding-top: 56px;
            /* Offset for fixed navbar */
        }

        /* Custom Sidebar Styles (for larger screens) */
        .sidebar {
            width: 250px;
            background-color: var(--dark-bg);
            color: #f8fafc;
            position: fixed;
            /* Fixed position */
            height: 100%;
            top: 0;
            left: 0;
            padding-top: 56px;
            /* Offset for the navbar area */
            z-index: 1000;
            transition: all 0.3s ease-in-out;
        }

        /* Pushing content when sidebar is visible on larger screens */
        @media (min-width: 992px) {
            .content-wrapper {
                margin-left: 250px;
                transition: margin-left 0.3s ease-in-out;
            }
        }

        /* Sidebar Nav Links */
        .sidebar .nav-link {
            color: #f8fafc;
            padding: 15px 20px;
            transition: background-color 0.3s ease;
        }

        .sidebar .nav-link.active {
            background-color: var(--primary-color);
            border-left: 5px solid var(--accent-color);
            padding-left: 15px;
        }

        .sidebar .nav-link:hover:not(.active) {
            background-color: #1a2c58;
            /* Slightly lighter dark bg */
        }

        /* Content Area */
        .content {
            padding: 30px;
        }

        /* Custom Card Styles */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 15px 15px 0 0;
            font-weight: 600;
        }

        /* Custom Buttons */
        .btn-primary-custom {
            background-color: var(--accent-color);
            border: none;
            color: var(--dark-bg);
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .btn-primary-custom:hover {
            background-color: #0d9488;
            color: white;
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }

        /* Stat Cards for Dashboard */
        .stat-card-body {
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .stat-card-body:hover {
            transform: translateY(-5px);
        }

    </style>
