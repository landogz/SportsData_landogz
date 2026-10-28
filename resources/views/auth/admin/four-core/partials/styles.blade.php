{{-- Shared navy + orange chrome for NBA / WBA / CBB 4 Core admin --}}
<style>
    .fc4-page {
        --fc4-ink: #0b2545;
        --fc4-accent: #ff6b2c;
        --fc4-line: #e2e8f0;
        --fc4-muted: #64748b;
        --fc4-ground: #f8fafc;
    }
    .fc4-wrap {
        background: var(--fc4-ground);
        margin: 0 calc(-1 * var(--bs-gutter-x, 0.75rem));
        padding: 0 0 2.5rem;
    }
    .fc4-page .main-card,
    .fc4-page > .card,
    .fc4-page .card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid var(--fc4-line);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        margin-bottom: 1.25rem;
    }
    .fc4-page .main-card .main-card {
        box-shadow: none;
        margin-bottom: 0.75rem;
    }
    .fc4-page .section-header {
        background: #fff;
        border-bottom: 1px solid var(--fc4-line);
        border-left: 4px solid var(--fc4-accent);
        padding: 1rem 1.25rem;
        margin: 0;
    }
    .fc4-page .section-title {
        font-weight: 700;
        color: var(--fc4-ink);
        font-size: 0.95rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .fc4-page .section-title i {
        color: var(--fc4-accent);
        font-size: 1.1rem;
        margin-right: 0;
    }
    .fc4-page .card-title {
        font-size: 0.85rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--fc4-ink);
        border-left: 4px solid var(--fc4-accent);
        padding-left: 0.65rem;
        margin: 0;
    }
    .fc4-page #pills-tab {
        background: #f1f5f9;
        border-radius: 12px;
        padding: 0.35rem;
        gap: 0.35rem;
        display: inline-flex;
        flex-wrap: wrap;
        border: 1px solid var(--fc4-line);
    }
    .fc4-page #pills-tab .nav-link,
    .fc4-page .nav-pills .nav-link {
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.8rem;
        letter-spacing: 0.05em;
        color: var(--fc4-muted);
        min-height: 44px;
        padding: 0.5rem 1.25rem;
        border: 0;
        background: transparent;
        box-shadow: none !important;
    }
    .fc4-page #pills-tab .nav-link.active,
    .fc4-page .nav-pills .nav-link.active {
        background: var(--fc4-ink) !important;
        color: #fff !important;
        box-shadow: none !important;
    }
    .fc4-page .form-control,
    .fc4-page .form-select {
        border-radius: 10px;
        border: 1px solid #d0d5dd;
        background: #f8fafc;
        min-height: 40px;
        font-size: 0.9rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .fc4-page .ats-section-body .form-control,
    .fc4-page .ats-section-body .form-select,
    .fc4-page .ats-section-body input[type="text"],
    .fc4-page .ats-section-body input[type="number"],
    .fc4-page .ats-section-body textarea {
        border: 1px solid #d0d5dd !important;
    }
    .fc4-page .form-control:focus,
    .fc4-page .form-select:focus {
        border-color: var(--fc4-accent);
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 44, 0.15);
    }
    .fc4-page label,
    .fc4-page .form-label {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--fc4-muted);
    }
    .fc4-page .btn {
        border-radius: 10px;
        font-weight: 700;
        min-height: 44px;
        box-shadow: none !important;
        transform: none !important;
    }
    .fc4-page .btn-sm {
        min-height: 40px;
        padding: 0.35rem 0.85rem;
        font-size: 0.8125rem;
    }
    .fc4-page .btn-primary {
        background: var(--fc4-ink) !important;
        border: 0 !important;
        color: #fff !important;
    }
    .fc4-page .btn-primary:hover {
        background: #163a66 !important;
        color: #fff !important;
    }
    .fc4-page .btn-success {
        background: var(--fc4-accent) !important;
        border: 0 !important;
        color: #fff !important;
    }
    .fc4-page .btn-success:hover {
        background: #e04a12 !important;
        color: #fff !important;
    }
    .fc4-page .btn-warning {
        background: #fff7ed !important;
        color: #c2410c !important;
        border: 1px solid #fed7aa !important;
    }
    .fc4-page .btn-warning:hover {
        background: #ffedd5 !important;
        color: #9a3412 !important;
    }
    .fc4-page .btn-outline-primary,
    .fc4-page .btn-outline-dark {
        border-color: var(--fc4-line) !important;
        color: var(--fc4-ink) !important;
        background: #fff !important;
    }
    .fc4-page .btn-outline-primary:hover,
    .fc4-page .btn-outline-dark:hover {
        background: #f1f5f9 !important;
        border-color: #cbd5e1 !important;
        color: var(--fc4-ink) !important;
    }
    .fc4-page .btn-outline-secondary {
        border-color: var(--fc4-line) !important;
        color: var(--fc4-muted) !important;
    }
    .fc4-page .btn-secondary {
        background: #f1f5f9 !important;
        color: var(--fc4-ink) !important;
        border: 1px solid var(--fc4-line) !important;
    }
    .fc4-page .modal-content {
        border: 1px solid var(--fc4-line);
        border-radius: 14px;
        overflow: hidden;
    }
    .fc4-page .modal-header {
        background: var(--fc4-ink);
        color: #fff;
        border-bottom: 0;
        padding: 1rem 1.25rem;
    }
    .fc4-page .modal-header .modal-title { font-weight: 700; font-size: 1.05rem; }
    .fc4-page .modal-header .btn-close { filter: invert(1); }
    .fc4-page .modal-body { background: #fff !important; }
    .fc4-page .table tbody tr:hover {
        background-color: #f1f5f9;
        cursor: pointer;
    }
    .fc4-page .table th,
    .fc4-page .table td {
        border-right: 1px solid var(--fc4-line);
    }
    .fc4-page .table th:last-child,
    .fc4-page .table td:last-child {
        border-right: none;
    }
    .fc4-page .table tbody tr {
        border-bottom: 1px solid var(--fc4-line);
    }
    .fc4-page .active-checkbox {
        transform: scale(1.35);
        margin: 5px;
    }
    .fc4-page #scheduledGamesBody tr { cursor: move; }
    .fc4-page #scheduledGamesBody tr.sortable-ghost {
        opacity: 0.4;
        background-color: #e2e8f0;
    }
    .fc4-page .drag-handle {
        cursor: grab;
        color: var(--fc4-muted);
        padding: 0 5px;
        font-size: 14px;
    }
    .fc4-page .drag-handle:active { cursor: grabbing; }
    .fc4-page .fade:not(.show) {
        opacity: 0;
        display: none !important;
    }
    .fc4-page .fc4-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }
    .fc4-page .foe-container {
        min-width: 160px;
    }
    .fc4-page .foe-container .select2-container {
        flex: 1 1 auto;
        min-width: 120px;
        width: auto !important;
    }
    .fc4-page .foe-container .select2-container--bootstrap-5 .select2-selection {
        min-height: 38px;
        border-color: #d0d5dd;
        background: #f8fafc;
        border-radius: 10px;
    }
    .fc4-page .foe-container .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    .fc4-page .foe-container .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: var(--fc4-accent);
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 44, 0.15);
    }
    .select2-container--bootstrap-5 .select2-dropdown {
        border-color: #d0d5dd;
        z-index: 2000;
    }
    @media (max-width: 767px) {
        .fc4-page .section-header.d-flex {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 0.75rem;
        }
        .fc4-page .section-header .fc4-toolbar,
        .fc4-page .section-header > div:last-child {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .fc4-page .section-header .btn {
            flex: 1 1 calc(50% - 0.5rem);
            min-width: 140px;
        }
        .fc4-page #pills-tab { width: 100%; }
        .fc4-page #pills-tab .nav-link { flex: 1; }
        .fc4-page .fc4-toolbar { width: 100%; }
        .fc4-page .fc4-toolbar .btn {
            flex: 1 1 calc(50% - 0.5rem);
            min-width: 140px;
        }
    }
</style>
