<style>
    :root {
        --umbc-gold: #fdb515;
        --umbc-gold-dark: #d99a00;
        --umbc-gold-light: #fff4d6;
        --umbc-black: #000000;
        --umbc-text: #1a1a1a;
        --umbc-gray: #6b6b6b;
        --umbc-border: #e5e5e5;
        --umbc-white: #ffffff;
    }

    body,
    .fi-body,
    .fi-main-ctn,
    .fi-layout {
        background-color: var(--umbc-white) !important;
    }

    .fi-topbar,
    .fi-topbar > nav {
        background-color: var(--umbc-black) !important;
        border-bottom: 4px solid var(--umbc-gold) !important;
        box-shadow: none !important;
    }

    .fi-topbar .fi-icon-btn,
    .fi-topbar .fi-icon-btn-icon {
        color: var(--umbc-gold) !important;
    }

    .fi-topbar .fi-logo {
        color: var(--umbc-gold) !important;
    }

    /*
     * Page breadcrumbs + heading (and the dashboard section toggle) shown in the topbar next to
     * the logo, see topbar-page-title.blade.php. That part of the topbar only shows on desktop
     * (1024px+), so only hide the page's own copy there.
     */
    #topbar-page-title {
        display: flex;
        align-items: center;
        min-width: 0;
    }

    .topbar-page-title {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        min-width: 0;
        margin-inline-start: 1.5rem;
        padding-inline-start: 1.5rem;
        border-left: 4px solid var(--umbc-gold);
    }

    .topbar-page-title-text {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        line-height: 1.2;
    }

    .fi-topbar .topbar-page-title .fi-breadcrumbs-item-label,
    .fi-topbar .topbar-page-title .fi-breadcrumbs-item-separator {
        color: rgba(255, 255, 255, 0.65) !important;
        font-size: 0.75rem;
    }

    .fi-topbar .topbar-page-title a.fi-breadcrumbs-item-label:hover {
        color: var(--umbc-gold) !important;
    }

    .fi-topbar .topbar-page-heading {
        color: var(--umbc-white) !important;
        font-size: 1rem;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    @media (min-width: 64rem) {
        .fi-page .fi-header .fi-breadcrumbs,
        .fi-page .fi-header .fi-header-heading {
            display: none !important;
        }
    }

    .fi-topbar .dashboard-section-toggle {
        padding: 0.25rem;
        background-color: rgba(255, 255, 255, 0.08) !important;
        box-shadow: none !important;
    }

    .fi-topbar .dashboard-section-toggle .fi-tabs-item {
        padding: 0.375rem 0.625rem;
    }

    /* On medium screens show toggle icons only, so the topbar fits on one line. */
    @media (max-width: 79.99rem) {
        .fi-topbar .dashboard-section-toggle .fi-tabs-item-label {
            display: none;
        }
    }

    .fi-topbar .dashboard-section-toggle .fi-tabs-item,
    .fi-topbar .dashboard-section-toggle .fi-tabs-item-label,
    .fi-topbar .dashboard-section-toggle .fi-icon {
        color: var(--umbc-white) !important;
    }

    .fi-topbar .dashboard-section-toggle .fi-tabs-item.fi-active {
        background-color: var(--umbc-gold) !important;
    }

    .fi-topbar .dashboard-section-toggle .fi-tabs-item.fi-active .fi-tabs-item-label,
    .fi-topbar .dashboard-section-toggle .fi-tabs-item.fi-active .fi-icon {
        color: var(--umbc-black) !important;
    }

    .fi-topbar .fi-global-search-field,
    .fi-topbar .fi-input-wrp {
        background-color: var(--umbc-white) !important;
    }

    .fi-sidebar,
    .fi-sidebar-header,
    .fi-sidebar-nav {
        background-color: var(--umbc-white) !important;
    }

    .fi-sidebar {
        border-right: 1px solid var(--umbc-border) !important;
    }

    .fi-sidebar-header {
        border-bottom: 4px solid var(--umbc-gold) !important;
        box-shadow: none !important;
    }

    .fi-sidebar .fi-logo {
        color: var(--umbc-black) !important;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .fi-sidebar-group-label,
    .fi-sidebar-group-btn {
        color: var(--umbc-gray) !important;
    }

    .fi-sidebar-item-label,
    .fi-sidebar-item-icon,
    .fi-sidebar .fi-icon-btn {
        color: var(--umbc-text) !important;
    }

    .fi-sidebar-item-btn:hover,
    .fi-sidebar-item-button:hover {
        background-color: var(--umbc-gold-light) !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
    .fi-sidebar-item-active > .fi-sidebar-item-button,
    .fi-sidebar-item.fi-active > a,
    .fi-sidebar-item-active > a {
        background-color: var(--umbc-gold) !important;
    }

    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active .fi-sidebar-item-icon,
    .fi-sidebar-item-active .fi-sidebar-item-label,
    .fi-sidebar-item-active .fi-sidebar-item-icon {
        color: var(--umbc-black) !important;
    }

    /*
     * Stat cards whose value is text (e.g. Largest Org: "Black Student Union") rather than a number:
     * shrink the value with the card's width so it stays on one line and the card keeps the same
     * height as its neighbours. Very long text ends in "…" (the full text is in the title tooltip).
     */
    .fi-stat-text-value {
        container-type: inline-size;
    }

    .fi-stat-text-value .fi-wi-stats-overview-stat-value {
        font-size: min(1.875rem, 9cqi);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .fi-header-heading {
        border-left: 6px solid var(--umbc-gold);
        padding-left: 0.75rem;
    }

    .fi-simple-layout {
        background-color: var(--umbc-white) !important;
    }

    .fi-simple-main {
        border-top: 6px solid var(--umbc-gold) !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12) !important;
    }

    .fi-simple-header .fi-logo {
        color: var(--umbc-black) !important;
    }
</style>
