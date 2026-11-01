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
    .fc4-page .ats-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 1px solid var(--fc4-line);
        border-radius: 12px;
        background: #fff;
    }
    .fc4-page table.ats-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
        white-space: nowrap;
        margin: 0;
    }
    .fc4-page table.ats-table thead th {
        background: #0b2545;
        color: #fff;
        padding: 8px 6px;
        text-align: center;
        font-weight: 700;
        letter-spacing: 0.02em;
        position: sticky;
        top: 0;
        z-index: 3;
    }
    .fc4-page table.ats-table thead tr:nth-child(2) th { top: 34px; }
    .fc4-page table.ats-table td {
        padding: 4px 5px;
        text-align: center;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }
    .fc4-page table.ats-table tbody tr:nth-child(even) { background: #f8fafc; }
    .fc4-page table.ats-table tbody tr:hover { background: #eef4fb; }
    .fc4-page table.ats-table td.team-name-cell {
        text-align: left;
        font-weight: 700;
        padding-left: 10px;
        color: var(--fc4-ink);
        min-width: 140px;
    }
    .fc4-page table.ats-table td.team-name-cell img {
        width: 22px;
        height: 22px;
        object-fit: contain;
        margin-right: 8px;
        vertical-align: middle;
    }
    .fc4-page table.ats-table thead tr:nth-child(2) th {
        background: #0b2545;
        font-weight: 600;
        font-size: 0.75rem;
        padding: 6px 4px;
    }
    .fc4-page .stat-input {
        width: 70px;
        max-width: 100%;
        min-height: 44px;
        text-align: center;
        border: 1px solid #d0d5dd;
        border-radius: 6px;
        padding: 5px 4px;
        font-size: 0.85rem;
        background: #fff;
    }
    .fc4-page .stat-input-sm { width: 52px; }
    .fc4-page .row-status {
        display: inline-block;
        min-width: 62px;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--fc4-muted);
    }
    .fc4-page table.ats-table th.section-divider,
    .fc4-page table.ats-table td.section-divider { border-left: 2px solid #d0d5dd; }
    .fc4-page .tend-toolbar {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-left: auto;
    }
    .fc4-page .tend-search {
        border: 1px solid #d0d5dd;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 0.85rem;
        min-width: 180px;
        min-height: 44px;
        flex: 1 1 180px;
        max-width: 280px;
        background: #fff;
    }
    .fc4-page .tend-count { font-size: 0.85rem; color: var(--fc4-muted); white-space: nowrap; }
    .fc4-page #allTeamsTendencyAccordion .ats-table-wrap {
        overflow: hidden;
        max-width: 100%;
    }
    .fc4-page table.nba-tend-table {
        white-space: normal;
        table-layout: fixed;
        width: 100%;
        max-width: 100%;
    }
    .fc4-page table.nba-tend-table col.col-team { width: 16%; }
    .fc4-page table.nba-tend-table col.col-info { width: 7%; }
    .fc4-page table.nba-tend-table col.col-g { width: 70%; }
    .fc4-page table.nba-tend-table td { vertical-align: top; }
    .fc4-page table.nba-tend-table td.team-name-cell {
        vertical-align: middle;
        min-width: 0;
        overflow-wrap: anywhere;
        word-break: break-word;
        white-space: normal;
    }
    .fc4-page table.nba-tend-table tbody tr.is-hidden,
    .fc4-page table.ats-table tbody tr.is-hidden,
    .fc4-page .nba-sched-block.is-hidden { display: none !important; }
    .fc4-page table.ats-table .stat-input.stat-name {
        min-width: 0;
        width: 100%;
    }
    .fc4-page table.nba-stats-table {
        white-space: normal;
        table-layout: fixed;
        width: 100%;
        max-width: 100%;
    }
    .fc4-page table.nba-stats-table td.stats-row-cell {
        padding: 6px 8px;
        vertical-align: top;
        text-align: left;
    }
    .fc4-page .stats-team-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 36px;
        margin-bottom: 6px;
        padding: 4px 8px;
        background: #0b2545;
        color: #fff;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.82rem;
    }
    .fc4-page .stats-team-bar img {
        width: 22px;
        height: 22px;
        object-fit: contain;
        flex: 0 0 22px;
    }
    .fc4-page .stats-stack {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        min-width: 0;
    }
    .fc4-page table.nba-stats-table .dow-panel-head {
        padding: 4px 8px;
        font-size: 0.62rem;
        line-height: 1.2;
    }
    .fc4-page table.nba-stats-table .dow-panel-body {
        padding: 5px 6px;
    }
    .fc4-page table.nba-stats-table .stats-fields-grid {
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 4px;
    }
    .fc4-page table.nba-stats-table .dow-field {
        gap: 1px;
    }
    .fc4-page table.nba-stats-table .dow-field label {
        font-size: 0.58rem;
        letter-spacing: 0.02em;
    }
    .fc4-page table.nba-stats-table .stat-input,
    .fc4-page table.nba-stats-table select.stat-input,
    .fc4-page table.nba-stats-table .stats-wl input {
        min-height: 32px;
        height: 32px;
        padding: 2px 6px;
        font-size: 12px;
        line-height: 1.2;
    }
    @media (max-width: 1199px) {
        .fc4-page table.nba-stats-table .stats-fields-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }
    @media (max-width: 991px) {
        .fc4-page .stats-stack {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 767px) {
        .fc4-page table.nba-stats-table,
        .fc4-page table.nba-stats-table thead,
        .fc4-page table.nba-stats-table tbody,
        .fc4-page table.nba-stats-table tr,
        .fc4-page table.nba-stats-table th,
        .fc4-page table.nba-stats-table td {
            display: block;
            width: 100%;
        }
        .fc4-page table.nba-stats-table thead { display: none; }
        .fc4-page table.nba-stats-table tbody tr {
            border: 1px solid var(--fc4-line);
            border-radius: 10px;
            margin-bottom: 12px;
            overflow: hidden;
            background: #fff;
        }
        .fc4-page table.nba-stats-table .stats-fields-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .fc4-page table.nba-stats-table .stat-input,
        .fc4-page table.nba-stats-table select.stat-input,
        .fc4-page table.nba-stats-table .stats-wl input {
            min-height: 44px;
            height: 44px;
        }
        .fc4-page .stats-team-bar {
            min-height: 44px;
            border-radius: 0;
        }
    }
    .fc4-page .dow-div-select {
        width: 100%;
        max-width: 100%;
        min-height: 44px;
    }
    .fc4-page #allTeamsDayOfWeekAccordion .ats-table-wrap,
    .fc4-page #allTeamsAccordion .ats-table-wrap {
        overflow: hidden;
        max-width: 100%;
    }
    .fc4-page table.nba-dow-table {
        white-space: normal;
        table-layout: fixed;
        width: 100%;
        max-width: 100%;
    }
    .fc4-page table.nba-dow-table col.col-team { width: 16%; }
    .fc4-page table.nba-dow-table col.col-dow { width: 84%; }
    .fc4-page table.nba-dow-table td { vertical-align: top; }
    .fc4-page table.nba-dow-table td.team-name-cell {
        vertical-align: middle;
        min-width: 0;
        overflow-wrap: anywhere;
        word-break: break-word;
        white-space: normal;
    }
    .fc4-page .dow-stack {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
        padding: 6px 0;
    }
    .fc4-page .dow-panel {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        min-width: 0;
    }
    .fc4-page .dow-panel-head {
        color: #fff;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 6px 10px;
        background: #0b2545;
    }
    .fc4-page .dow-panel-head.dow-2022 { background: #163a66; }
    .fc4-page .dow-panel-head.dow-east { background: #2a2a8a; }
    .fc4-page .dow-panel-head.dow-west { background: #8a4500; }
    .fc4-page .dow-panel-head.stats-rush { background: #1f6b4a; }
    .fc4-page .dow-panel-head.stats-qx { background: #8a4500; }
    .fc4-page .dow-panel-head.stats-foes { background: #1a6a9a; }
    .fc4-page .dow-panel-head.stats-div { background: #8a2a5a; }
    .fc4-page .stats-fields-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 6px;
        min-width: 0;
    }
    .fc4-page .stats-fields-grid .dow-field.span-2 {
        grid-column: span 2;
    }
    .fc4-page .stats-wl {
        display: flex;
        gap: 4px;
        align-items: center;
        min-width: 0;
    }
    .fc4-page .stats-wl input {
        min-width: 0;
        width: 100%;
        min-height: 44px;
    }
    .fc4-page .dow-panel-body { padding: 8px; min-width: 0; }
    .fc4-page .dow-days-grid {
        display: grid;
        grid-template-columns: repeat(8, minmax(0, 1fr));
        gap: 6px;
        min-width: 0;
    }
    .fc4-page .dow-conf-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        min-width: 0;
    }
    .fc4-page .dow-three {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 6px;
        min-width: 0;
    }
    .fc4-page .dow-field {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }
    .fc4-page .dow-field label {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #64748b;
        margin: 0;
    }
    .fc4-page .dow-field .stat-input,
    .fc4-page .dow-field .dow-div-select,
    .fc4-page .dow-field select {
        width: 100%;
        min-width: 0;
    }
    .fc4-page .tend-team-cell {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 44px;
        max-width: 100%;
    }
    .fc4-page .tend-team-logo { width: 28px; height: 28px; object-fit: contain; flex: 0 0 28px; }
    .fc4-page .tend-team-name { line-height: 1.2; }
    .fc4-page td.tend-lines-cell { padding: 8px; min-width: 0; text-align: left; }
    .fc4-page .tend-g-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        min-width: 0;
    }
    .fc4-page .tend-g-panel {
        min-width: 0;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }
    .fc4-page .tend-g-head {
        color: #fff;
        font-size: 0.75rem;
        font-weight: 700;
        text-align: center;
        padding: 5px 6px;
        letter-spacing: 0.04em;
    }
    .fc4-page .tend-g-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        padding: 6px;
        min-width: 0;
    }
    .fc4-page .tend-g-head.tend-g1 { background: #2a5a2a; }
    .fc4-page .tend-g-head.tend-g2 { background: #2a2a8a; }
    .fc4-page .tend-g-head.tend-g3 { background: #8a4500; }
    .fc4-page .tend-g-head.tend-g4 { background: #5a2a2a; }
    .fc4-page .tend-slot {
        display: flex;
        align-items: center;
        gap: 4px;
        margin: 0;
        padding: 4px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        min-width: 0;
        background: #fafbfc;
    }
    .fc4-page .tend-slot-lines { flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 3px; }
    .fc4-page .tend-slot-result { flex: 0 0 auto; display: flex; align-items: center; }
    .fc4-page .tend-line-row { display: flex; align-items: center; gap: 4px; min-width: 0; }
    .fc4-page .tend-line-no {
        flex: 0 0 12px;
        font-size: 0.68rem;
        font-weight: 700;
        color: #999;
        text-align: right;
    }
    .fc4-page .tend-line-input {
        flex: 1 1 auto;
        width: 100%;
        min-width: 0;
        text-align: left;
        min-height: 44px;
        padding: 4px 6px;
    }
    .fc4-page .result-select {
        width: 64px;
        padding: 4px 2px;
        font-size: 0.72rem;
        border: 1px solid #d0d5dd;
        border-radius: 6px;
        min-height: 44px;
        background: #fff;
    }
    .fc4-page .btn-save-row { min-height: 44px; padding: 8px 10px; font-size: 0.75rem; width: 100%; }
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
        .fc4-page #pills-tab .nav-link {
            flex: 1 1 calc(50% - 0.35rem);
            padding: 0.45rem 0.6rem;
            font-size: 0.72rem;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }
        .fc4-page .fc4-toolbar { width: 100%; }
        .fc4-page .fc4-toolbar .btn {
            flex: 1 1 calc(50% - 0.5rem);
            min-width: 140px;
        }
        .fc4-page .ats-table-wrap { margin-left: -0.25rem; margin-right: -0.25rem; }
        .fc4-page table.ats-table td.team-name-cell { min-width: 120px; }
        .fc4-page .stat-input { width: 56px; }
        .fc4-page .stat-input-sm { width: 48px; }
        .fc4-page .js-save-all-boxes { width: 100%; min-height: 44px; }
        .fc4-page .tend-toolbar { width: 100%; margin-left: 0; }
        .fc4-page .tend-search { max-width: none; flex: 1 1 100%; }
        .fc4-page td.tend-lines-cell { min-width: 0; }
        .fc4-page .tend-line-input { width: 100%; min-width: 0; }
        .fc4-page .btn-save-row { width: 100%; }
        .fc4-page .tend-g-grid { grid-template-columns: 1fr; }
        .fc4-page .tend-g-body { grid-template-columns: 1fr 1fr; }
        .fc4-page table.nba-tend-table,
        .fc4-page table.nba-tend-table thead,
        .fc4-page table.nba-tend-table tbody,
        .fc4-page table.nba-tend-table tr,
        .fc4-page table.nba-tend-table th,
        .fc4-page table.nba-tend-table td {
            display: block;
            width: 100%;
        }
        .fc4-page table.nba-tend-table thead { display: none; }
        .fc4-page table.nba-tend-table td.team-name-cell {
            background: #0b2545;
            color: #fff;
            padding: 10px 12px;
        }
        .fc4-page table.nba-tend-table tbody tr {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1px solid var(--fc4-line);
            border-radius: 10px;
            margin-bottom: 12px;
            overflow: hidden;
            background: #fff;
        }
        .fc4-page table.nba-tend-table td { border-bottom: 0; padding: 8px; }
        .fc4-page table.nba-tend-table td.team-name-cell,
        .fc4-page table.nba-tend-table td.tend-lines-cell {
            grid-column: 1 / -1;
        }
        .fc4-page .dow-days-grid,
        .fc4-page .stats-fields-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .fc4-page .stats-fields-grid .dow-field.span-2 { grid-column: span 2; }
        .fc4-page .dow-conf-grid,
        .fc4-page .dow-three { grid-template-columns: 1fr; }
        .fc4-page table.nba-dow-table,
        .fc4-page table.nba-dow-table thead,
        .fc4-page table.nba-dow-table tbody,
        .fc4-page table.nba-dow-table tr,
        .fc4-page table.nba-dow-table th,
        .fc4-page table.nba-dow-table td {
            display: block;
            width: 100%;
        }
        .fc4-page table.nba-dow-table thead { display: none; }
        .fc4-page table.nba-dow-table td.team-name-cell {
            background: #0b2545;
            color: #fff;
            padding: 10px 12px;
        }
        .fc4-page table.nba-dow-table tbody tr {
            border: 1px solid var(--fc4-line);
            border-radius: 10px;
            margin-bottom: 12px;
            overflow: hidden;
            background: #fff;
        }
        .fc4-page .dow-field .stat-input,
        .fc4-page .dow-field select { width: 100%; }
    }
    @media (min-width: 768px) and (max-width: 1199px) {
        .fc4-page .tend-g-grid { grid-template-columns: 1fr 1fr; }
        .fc4-page table.nba-tend-table col.col-team { width: 18%; }
        .fc4-page table.nba-tend-table col.col-g { width: 68%; }
    }
</style>
