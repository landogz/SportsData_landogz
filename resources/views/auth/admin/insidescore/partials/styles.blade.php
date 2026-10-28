{{-- Shared navy + orange chrome for Insidescore CRUD pages --}}
<style>
    .ie-admin {
        --ie-ink: #0b2545;
        --ie-accent: #ff6b2c;
        --ie-line: #e2e8f0;
        --ie-muted: #64748b;
        --ie-ground: #f8fafc;
    }
    .ie-admin-wrap {
        background: var(--ie-ground);
        margin: 0 calc(-1 * var(--bs-gutter-x, 0.75rem));
        padding: 0 0 2.5rem;
    }
    .ie-admin .insidescore-card,
    .ie-admin .form-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid var(--ie-line);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }
    .ie-admin .insidescore-card .card-header,
    .ie-admin .form-card .card-head {
        background: #fff;
        border-bottom: 1px solid var(--ie-line);
        border-left: 4px solid var(--ie-accent);
        padding: 1rem 1.25rem;
        font-weight: 700;
        color: var(--ie-ink);
        font-size: 0.95rem;
        letter-spacing: 0.02em;
    }
    .ie-admin .form-card .card-body { padding: 1.25rem 1.35rem 1.5rem; }
    .ie-admin .insidescore-card .table td,
    .ie-admin .insidescore-card .table th { vertical-align: middle; }
    .ie-admin .insidescore-card thead th {
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--ie-muted);
        background: #f8fafc;
        border-color: var(--ie-line);
    }
    .ie-admin .insidescore-card .dataTables_wrapper { padding: 1rem 1.25rem; }
    .ie-admin .insidescore-card .dataTables_wrapper .row:first-child { margin-bottom: 1rem; align-items: center; }
    .ie-admin .insidescore-card .dataTables_length label,
    .ie-admin .insidescore-card .dataTables_filter label { margin: 0; font-size: 0.9rem; color: var(--ie-muted); }
    .ie-admin .insidescore-card .dataTables_filter input {
        margin-left: 0.5rem;
        padding: 0.5rem 0.75rem;
        border: 1px solid #d0d5dd;
        border-radius: 10px;
        background: #f8fafc;
        min-width: 180px;
        min-height: 40px;
    }
    .ie-admin .insidescore-card .dataTables_wrapper .row:last-child {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--ie-line);
    }
    .ie-admin .actions-cell { white-space: nowrap; }
    .ie-admin .actions-cell .btn {
        margin-left: 0.25rem;
        min-height: 40px;
        min-width: 40px;
        border-radius: 10px;
    }
    .ie-admin .actions-cell .btn:first-child { margin-left: 0; }
    .ie-admin label.form-label,
    .ie-admin .form-label {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--ie-muted);
    }
    .ie-admin .form-control,
    .ie-admin .form-select {
        border-radius: 10px;
        border: 1px solid #d0d5dd;
        background: #f8fafc;
        min-height: 44px;
        font-size: 0.9rem;
    }
    .ie-admin .form-control:focus,
    .ie-admin .form-select:focus {
        border-color: var(--ie-accent);
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 44, 0.15);
    }
    .ie-admin .ie-btn-primary {
        background: var(--ie-accent);
        border: 0;
        color: #fff;
        font-weight: 700;
        border-radius: 10px;
        min-height: 44px;
        padding: 0.45rem 1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
    }
    .ie-admin .ie-btn-primary:hover { background: #e04a12; color: #fff; }
    .ie-admin .ie-btn-ghost {
        background: #f1f5f9;
        border: 1px solid var(--ie-line);
        color: var(--ie-ink);
        font-weight: 700;
        border-radius: 10px;
        min-height: 44px;
        padding: 0.45rem 1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .ie-admin .ie-btn-ghost:hover { background: #e2e8f0; color: var(--ie-ink); }
    .ie-admin .btn-outline-primary {
        border-color: #cbd5e1;
        color: var(--ie-ink);
    }
    .ie-admin .btn-outline-primary:hover {
        background: var(--ie-ink);
        border-color: var(--ie-ink);
        color: #fff;
    }
    .ie-admin .btn-outline-danger {
        border-color: #fecaca;
        color: #b91c1c;
        background: #fff;
    }
    .ie-admin .btn-outline-danger:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #991b1b;
    }
    @media (max-width: 767px) {
        .ie-admin .card-header.d-flex {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 0.75rem;
        }
        .ie-admin .ie-btn-primary,
        .ie-admin .ie-btn-ghost {
            width: 100%;
        }
        .ie-admin .d-flex.gap-2 {
            flex-wrap: wrap;
        }
        .ie-admin .d-flex.gap-2 > .btn {
            flex: 1 1 calc(50% - 0.5rem);
            min-width: 140px;
        }
    }
</style>
