document.addEventListener("DOMContentLoaded", function () {

    const mobile = window.matchMedia("(max-width: 767.98px)");

    const page = location.pathname.split("/").pop().toLowerCase();

    const admin = /\/admin\//i.test(location.pathname);

    const studentPages = [
        "dashboard.php",
        "submit_request.php",
        "queue.php",
        "history.php"
    ];

    const student = !admin && studentPages.includes(page);

    const auth = [
        "login.php",
        "register.php"
    ].includes(page);

    const icons = {

        home: '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M9 21V12h6v9"/>',

        print: '<rect x="6" y="14" width="12" height="8" rx="1"/><path d="M6 9V2h12v7M6 18H3V9h18v9h-3M17 12h1"/>',

        queue: '<path d="M9 6h12M9 12h12M9 18h12M3 6h1M3 12h1M3 18h1"/>',

        history: '<path d="M3 12a9 9 0 1 0 3-7M3 3v6h6M12 7v5l4 2"/>',

        account: '<circle cx="12" cy="8" r="4"/><path d="M4 22v-3a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v3"/>',

        moon: '<path d="M20.9 13.4A9 9 0 0 1 10.6 3.1 9 9 0 1 0 20.9 13.4z"/>',

        sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M5 5l2 2M17 17l2 2M5 19l2-2M17 7l2-2"/>',

        plus: '<path d="M12 5v14M5 12h14"/>',

        check: '<path d="m5 12 4 4L19 6"/>',

        close: '<path d="m6 6 12 12M18 6 6 18"/>',

        circle: '<circle cx="12" cy="12" r="3"/>'
    };

    function svg(name) {

        return '<svg viewBox="0 0 24 24" fill="none" ' +
            'stroke="currentColor" stroke-width="1.8" ' +
            'stroke-linecap="round" stroke-linejoin="round" ' +
            'aria-hidden="true">' +
            icons[name] +
            '</svg>';
    }

    document.body.classList.add("cp-app-page");

    // Keep original authentication and payment handlers.
    // Only add presentation elements.

    const sidebar = document.querySelector(".cp-unified-sidebar");

    function createStudentNavigation() {

        if (!student || !sidebar) {
            return;
        }

        document.body.classList.add("cp-app-student");

        const logo = sidebar.querySelector(".cp-sidebar-brand img");

        const footer = sidebar.querySelector(".cp-sidebar-footer");

        const existingTheme = document.querySelector(
            "#themeToggle, #theme-toggle, #darkModeToggle, #darkModeBtn, .theme-toggle"
        );

        const header = document.createElement("header");

        header.className = "cp-app-header";

        if (logo) {

            const image = logo.cloneNode(true);

            image.removeAttribute("id");

            image.className = "cp-app-header-logo";

            image.alt = "Campus Prints";

            header.appendChild(image);
        }

        const actions = document.createElement("div");

        actions.className = "cp-app-header-actions";

        const theme = document.createElement("button");

        theme.type = "button";

        theme.className = "cp-app-icon-button";

        theme.setAttribute("aria-label", "Toggle color theme");

        theme.innerHTML = svg("moon");

        // Reuse the existing theme control instead of
        // creating a second independent theme system.

        if (existingTheme) {

            theme.addEventListener("click", function () {

                existingTheme.click();

                theme.innerHTML = svg(
                    document.body.classList.contains("adnu-dark") ||
                    document.body.classList.contains("dark-mode")
                        ? "sun"
                        : "moon"
                );
            });

            actions.appendChild(theme);
        }

        const accountButton = document.createElement("button");

        accountButton.type = "button";

        accountButton.className = "cp-app-icon-button";

        accountButton.setAttribute("aria-label", "Account");

        accountButton.innerHTML = svg("account");

        actions.appendChild(accountButton);

        header.appendChild(actions);

        document.body.prepend(header);

        const nav = document.createElement("nav");

        nav.className = "cp-app-navigation";

        nav.setAttribute("aria-label", "Mobile navigation");

        const links = [
            ["Home", "home", "dashboard.php"],
            ["Print", "print", "submit_request.php"],
            ["Queue", "queue", "queue.php"],
            ["History", "history", "history.php"]
        ];

        links.forEach(function (item) {

            const link = document.createElement("a");

            link.href = item[2];

            link.className = "cp-app-nav-item";

            if (page === item[2]) {

                link.classList.add("is-active");

                link.setAttribute("aria-current", "page");
            }

            link.innerHTML =
                '<span class="cp-app-nav-icon">' +
                svg(item[1]) +
                '</span><span>' +
                item[0] +
                '</span>';

            nav.appendChild(link);
        });

        const accountTab = document.createElement("button");

        accountTab.type = "button";

        accountTab.className = "cp-app-nav-item";

        accountTab.innerHTML =
            '<span class="cp-app-nav-icon">' +
            svg("account") +
            '</span><span>Account</span>';

        nav.appendChild(accountTab);

        document.body.appendChild(nav);

        // ACCOUNT BOTTOM SHEET
        // Move existing account controls, preserving
        // the original forms and event handlers.

        const overlay = document.createElement("div");

        overlay.className = "cp-app-account";

        overlay.innerHTML =
            '<section class="cp-app-sheet" role="dialog" ' +
            'aria-modal="true" aria-label="My Account">' +
            '<div class="cp-app-handle"></div>' +
            '<div class="cp-app-sheet-heading">' +
            '<h3 class="m-0">My Account</h3>' +
            '<button type="button" class="cp-app-icon-button" ' +
            'aria-label="Close account">' +
            svg("close") +
            '</button></div></section>';

        const sheet = overlay.querySelector(".cp-app-sheet");

        const close = overlay.querySelector("button");

        document.body.appendChild(overlay);

        const marker = document.createComment("account-footer-home");

        if (footer) {
            footer.before(marker);
        }

        let previousFocus = null;

        function closeAccount() {

            overlay.classList.remove("is-open");

            accountTab.classList.remove("is-active");

            if (footer && marker.parentNode) {
                marker.after(footer);
            }

            if (previousFocus) {
                previousFocus.focus();
            }
        }

        function openAccount() {

            if (!mobile.matches) {
                return;
            }

            previousFocus = document.activeElement;

            if (footer) {
                sheet.appendChild(footer);
            }

            overlay.classList.add("is-open");

            accountTab.classList.add("is-active");

            close.focus();
        }

        accountButton.addEventListener("click", openAccount);

        accountTab.addEventListener("click", openAccount);

        close.addEventListener("click", closeAccount);

        overlay.addEventListener("click", function (event) {

            if (event.target === overlay) {
                closeAccount();
            }
        });

        document.addEventListener("keydown", function (event) {

            if (event.key === "Escape") {
                closeAccount();
            }
        });

        window.addEventListener("resize", function () {

            if (!mobile.matches &&
                overlay.classList.contains("is-open")) {

                closeAccount();
            }
        });

        // Mark existing mobile headers only when they
        // contain the old mobile brand.

        document.querySelectorAll(".mobile-app-brand").forEach(
            function (brand) {

                const oldHeader = brand.closest(
                    "header, .mobile-header, .mobile-topbar, .mobile-app-header"
                );

                if (oldHeader &&
                    oldHeader !== header &&
                    !oldHeader.contains(sidebar) &&
                    !oldHeader.querySelector("form, input, select")) {

                    oldHeader.classList.add("cp-app-old-header");
                }
            }
        );
    }

    // DASHBOARD HERO

    function createHero() {

        if (!student || page !== "dashboard.php") {
            return;
        }

        const main = document.querySelector(
            "main, .main-content, .dashboard-content, .content-area"
        ) || document.querySelector(".col-md-10");

        if (!main) {
            return;
        }

        const hero = document.createElement("section");

        hero.className = "cp-app-hero";

        hero.innerHTML =
            '<div class="cp-app-hero-title">Print made easy.</div>' +
            '<p>Upload your documents and skip the long lines.</p>' +
            '<a href="submit_request.php">' +
            svg("plus") +
            'New Print Request</a>';

        const heading = main.querySelector("h1, h2");

        if (heading && heading.parentNode === main) {

            heading.after(hero);

        } else {

            main.prepend(hero);
        }
    }

    // COMPACT STATISTICS GRID

    function prepareStats() {

        document.querySelectorAll(".row").forEach(function (row) {

            if (row.children.length < 2 ||
                row.children.length > 6) {

                return;
            }

            const allStats = Array.from(row.children).every(
                function (child) {

                    return !!child.querySelector(
                        ".stat-card, .stat-value, .stats-card"
                    ) &&
                    !child.querySelector("form, table");
                }
            );

            if (allStats) {
                row.classList.add("cp-app-stats-grid");
            }
        });
    }

    // CONVERT COMPATIBLE TABLES INTO MOBILE CARDS
    // Original table cells, links and forms remain intact.

    function prepareTables() {

        document.querySelectorAll("table").forEach(function (table) {

            const headers = table.querySelectorAll("thead tr");

            const header = headers[0];

            const rows = Array.from(
                table.querySelectorAll("tbody tr")
            );

            const simple = headers.length === 1 &&
                header &&
                header.cells.length > 1 &&
                Array.from(header.cells).every(function (cell) {
                    return cell.colSpan === 1 && cell.rowSpan === 1;
                }) &&
                rows.every(function (row) {

                    return (
                        row.cells.length === 1 &&
                        row.cells[0].colSpan > 1
                    ) || (
                        row.cells.length === header.cells.length &&
                        Array.from(row.cells).every(function (cell) {
                            return cell.colSpan === 1 && cell.rowSpan === 1;
                        })
                    );
                });

            if (!simple) {

                if (mobile.matches &&
                    !table.closest(".table-responsive, .cp-mobile-table-wrap, .cp-app-table-wrap")) {

                    const wrap = document.createElement("div");

                    wrap.className = "cp-app-table-wrap";

                    table.before(wrap);

                    wrap.appendChild(table);
                }

                return;
            }

            const labels = Array.from(header.cells).map(
                function (cell) {
                    return cell.textContent.trim();
                }
            );

            table.classList.add("cp-app-card-table");

            rows.forEach(function (row) {

                if (row.cells.length !== labels.length) {
                    return;
                }

                Array.from(row.cells).forEach(function (cell, i) {

                    if (labels[i]) {

                        cell.setAttribute(
                            "data-cp-label",
                            labels[i]
                        );
                    }
                });
            });

            // Create a visual timeline only from the
            // existing recorded order status.

            if (page === "queue.php" && !admin) {

                const statusIndex = labels.findIndex(
                    function (label) {

                        return /^(status|order status|print status)$/i.test(label);
                    }
                );

                if (statusIndex < 0) {
                    return;
                }

                rows.forEach(function (row) {

                    if (row.cells.length !== labels.length) {
                        return;
                    }

                    const cell = row.cells[statusIndex];

                    const badge = cell.querySelector(".badge");

                    const status = (
                        badge ? badge.textContent : cell.textContent
                    ).trim().toLowerCase();

                    const stages = [
                        "Pending",
                        "In Progress",
                        "Printing",
                        "Ready",
                        "Completed"
                    ];

                    const current = stages.findIndex(
                        function (name) {
                            return name.toLowerCase() === status;
                        }
                    );

                    if (current < 0) {
                        return;
                    }

                    const tracker = document.createElement("div");

                    tracker.className = "cp-app-progress";

                    stages.forEach(function (stage, index) {

                        const step = document.createElement("div");

                        step.className = "cp-app-progress-step";

                        if (index < current) {
                            step.classList.add("is-done");
                        }

                        if (index === current) {
                            step.classList.add("is-current");
                        }

                        step.innerHTML =
                            '<span class="cp-app-progress-dot">' +
                            svg(
                                index < current
                                    ? "check"
                                    : "circle"
                            ) +
                            '</span><span>' +
                            stage +
                            '</span>';

                        tracker.appendChild(step);
                    });

                    cell.appendChild(tracker);
                });
            }
        });
    }

    // FALLBACK MOBILE DRAWER FOR SETTINGS

    function prepareSettingsDrawer() {

        if (!admin ||
            page !== "settings.php" ||
            !sidebar ||
            document.getElementById("settingsOpenMenu")) {

            return;
        }

        const main = document.querySelector(".settings-main");

        if (!main) {
            return;
        }

        document.body.classList.add("cp-app-custom-admin");

        const open = document.createElement("button");

        open.type = "button";

        open.className = "cp-app-admin-menu";

        open.textContent = "☰ Menu";

        main.prepend(open);

        const close = document.createElement("button");

        close.type = "button";

        close.className = "cp-app-admin-close";

        close.textContent = "Close Menu";

        sidebar.prepend(close);

        open.addEventListener("click", function () {

            sidebar.classList.add("cp-app-drawer-open");

            close.focus();
        });

        function closeDrawer() {

            sidebar.classList.remove("cp-app-drawer-open");

            open.focus();
        }

        close.addEventListener("click", closeDrawer);

        document.addEventListener("keydown", function (event) {

            if (event.key === "Escape" &&
                sidebar.classList.contains("cp-app-drawer-open")) {

                closeDrawer();
            }
        });
    }

    if (page === "submit_request.php" && !admin) {

        document.body.classList.add("cp-app-print");
    }

    if (!auth) {

        createStudentNavigation();

        createHero();

        prepareStats();

        prepareTables();

        prepareSettingsDrawer();
    }
});

// STUDENT DASHBOARD FINAL MOBILE GRID V4

document.addEventListener("DOMContentLoaded", function () {

    if (
        !/\/dashboard\.php$/i.test(location.pathname) ||
        /\/admin\//i.test(location.pathname)
    ) {
        return;
    }

    const groups = Array.from(
        document.querySelectorAll(".row")
    );

    const grid = groups.find(function (group) {

        const children = Array.from(group.children);

        return children.length >= 3 &&
            children.length <= 6 &&
            children.some(function (child) {
                return /pending requests/i.test(child.textContent);
            }) &&
            children.some(function (child) {
                return /total requests/i.test(child.textContent);
            }) &&
            children.some(function (child) {
                return /completed/i.test(child.textContent);
            });
    });

    if (!grid) {
        console.warn("Dashboard statistics grid not found.");
        return;
    }

    document.body.classList.add("cp-app-dashboard");

    grid.classList.add("cp-dashboard-stats");

    const icons = {
        total: '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h6"/>',
        pending: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        completed: '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>'
    };

    Array.from(grid.children).forEach(function (column) {

        const text = column.textContent.toLowerCase();

        let type = "";

        if (text.includes("total requests")) {
            type = "total";
        } else if (text.includes("pending")) {
            type = "pending";
        } else if (text.includes("completed")) {
            type = "completed";
        }

        column.classList.add("cp-dashboard-stat");

        if (type) {
            column.classList.add("is-" + type);
        }

        const card = column.querySelector(
            ".stat-card, .stats-card, .card, .dashboard-card"
        ) || column.firstElementChild || column;

        card.classList.add("cp-dashboard-stat-card");

        if (type && !card.querySelector(".cp-dashboard-stat-icon")) {

            const icon = document.createElement("div");

            icon.className = "cp-dashboard-stat-icon";

            icon.innerHTML =
                '<svg viewBox="0 0 24 24" fill="none" ' +
                'stroke="currentColor" stroke-width="1.8" ' +
                'stroke-linecap="round" stroke-linejoin="round">' +
                icons[type] +
                '</svg>';

            card.prepend(icon);
        }
    });

    if (!document.querySelector(".cp-dashboard-overview")) {

        const heading = document.createElement("h3");

        heading.className = "cp-dashboard-overview";

        heading.textContent = "Print Overview";

        grid.before(heading);
    }

    console.log("Mobile dashboard statistics updated.");
});

// CAMPUS PRINTS CLEAN MOBILE V5

document.addEventListener("DOMContentLoaded", function () {

    if (!document.body.classList.contains("cp-app-student")) {
        return;
    }

    const sidebar = document.querySelector(
        ".cp-unified-sidebar"
    );

    // Remove redundant mobile branding only.
    // Preserve desktop and admin navigation.

    document.querySelectorAll(
        ".mobile-app-header, .mobile-header, .mobile-topbar"
    ).forEach(function (header) {

        if (
            header.classList.contains("cp-app-header") ||
            (sidebar && header.contains(sidebar)) ||
            header.querySelector("form, input, select")
        ) {
            return;
        }

        if (header.querySelector(".mobile-app-brand") ||
            header.querySelector('img[src*="logo"]')) {

            header.classList.add("cp-app-legacy-header");
        }
    });

    document.querySelectorAll(
        ".mobile-menu-btn, .mobile-menu-toggle, .sidebar-toggle, .mobile-sidebar-toggle"
    ).forEach(function (button) {

        if (
            !button.closest(".cp-app-header") &&
            !button.closest(".cp-app-navigation")
        ) {
            button.classList.add("cp-app-legacy-toggle");
        }
    });

    // Remove standalone accidental Markdown backticks
    // without modifying PHP or user-submitted content.

    const walker = document.createTreeWalker(
        document.body,
        NodeFilter.SHOW_TEXT
    );

    const stray = [];

    while (walker.nextNode()) {

        const node = walker.currentNode;

        if (
            node.textContent.trim() === "```" &&
            !node.parentElement.closest(
                "script, style, textarea, pre, code, td, .card"
            )
        ) {
            stray.push(node);
        }
    }

    stray.forEach(function (node) {
        node.remove();
    });

    // Dashboard statistics only.

    if (
        !/\/dashboard\.php$/i.test(location.pathname) ||
        /\/admin\//i.test(location.pathname)
    ) {
        return;
    }

    const grid = Array.from(
        document.querySelectorAll(".row")
    ).find(function (row) {

        const children = Array.from(row.children);

        return children.length >= 3 &&
            children.length <= 6 &&
            children.some(function (child) {
                return /total\s+requests/i.test(child.textContent);
            }) &&
            children.some(function (child) {
                return /pending\s+requests/i.test(child.textContent);
            }) &&
            children.some(function (child) {
                return /completed/i.test(child.textContent);
            });
    });

    if (!grid) {

        console.warn("Dashboard statistics not found.");

        return;
    }

    const definitions = [

        {
            type: "total",
            label: "Total Requests",
            pattern: /total\s+requests/i,
            icon: '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h6"/>'
        },

        {
            type: "pending",
            label: "Pending Requests",
            pattern: /pending\s+requests/i,
            icon: '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'
        },

        {
            type: "completed",
            label: "Completed",
            pattern: /completed/i,
            icon: '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>'
        }
    ];

    const originals = Array.from(grid.children);

    const cards = [];

    definitions.forEach(function (definition) {

        const original = originals.find(function (column) {

            return definition.pattern.test(column.textContent);
        });

        if (!original) {
            return;
        }

        const number = Array.from(
            original.querySelectorAll(
                "h1,h2,h3,h4,h5,h6,p,span,strong,div"
            )
        ).find(function (element) {

            return /^\d[\d,]*$/.test(
                element.textContent.trim()
            );
        });

        if (!number) {
            return;
        }

        const card = document.createElement("div");

        card.className = "cp-app-clean-stat";

        card.dataset.type = definition.type;

        const icon = document.createElement("div");

        icon.className = "cp-app-clean-stat-icon";

        icon.innerHTML =
            '<svg viewBox="0 0 24 24" fill="none" ' +
            'stroke="currentColor" stroke-width="1.8" ' +
            'stroke-linecap="round" stroke-linejoin="round" ' +
            'aria-hidden="true">' +
            definition.icon +
            '</svg>';

        const label = document.createElement("div");

        label.className = "cp-app-clean-stat-label";

        label.textContent = definition.label;

        const value = document.createElement("div");

        value.className = "cp-app-clean-stat-value";

        value.textContent = number.textContent.trim();

        card.append(icon, label, value);

        cards.push({
            original: original,
            card: card
        });
    });

    // Preserve the original layout if the expected
    // statistics cannot all be safely identified.

    if (cards.length !== 3 ||
        new Set(cards.map(item => item.original)).size !== 3) {

        console.warn("Original dashboard retained.");

        return;
    }

    grid.classList.add("cp-app-clean-stats");

    cards.forEach(function (item) {

        item.original.classList.add(
            "cp-app-original-stat"
        );

        grid.appendChild(item.card);
    });

    console.log("Clean mobile dashboard applied.");
});