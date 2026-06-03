@push('styles')
<style>
    :root {
        --topps-primary: #016a4e;
        --topps-dark: #015c46;
        --topps-darker: #023e30;
        --topps-bg: #eef4f0;
        --topps-card: #ffffff;
        --topps-text: #1a2e28;
        --topps-muted: #6c8b7c;
        --topps-border: #dde9e3;
        --topps-danger: #d9534f;
        --topps-warning: #ffc107;
        --topps-success: #28a745;
        --topps-info: #17a2b8;
        --topps-yellow: #fed700;
        --topps-yellow-strong: #ffcd3c;
    }

    body { background: var(--topps-bg); overflow-x: hidden; }
    .sidebar { background: linear-gradient(135deg, var(--topps-dark), var(--topps-darker)) !important; }
    .sidebar .nav-link.active { background: var(--topps-yellow-strong) !important; color: var(--topps-dark) !important; box-shadow: none !important; }
    .sidebar .nav-link.active i { color: var(--topps-dark) !important; }
    .topps-page {
        color: var(--topps-text);
        max-width: 100%;
        overflow-x: hidden;
    }
    .topps-topbar, .topps-panel, .topps-stat-card {
        background: var(--topps-card);
        border: 1px solid var(--topps-border);
        border-radius: 8px;
        min-width: 0;
    }
    .topps-topbar {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        gap: 1rem;
        align-items: center;
        padding: .9rem 1rem;
        margin-bottom: 1rem;
    }
    .topps-menu-btn {
        width: 42px;
        height: 42px;
        display: inline-grid;
        place-items: center;
        border: 1px solid var(--topps-border);
        border-radius: 8px;
        background: var(--topps-card);
        color: var(--topps-primary);
    }
    .topps-topbar-title {
        min-width: 0;
        text-align: center;
        font-weight: 900;
        overflow-wrap: anywhere;
        line-height: 1.35;
    }
    .topps-profile-btn, .topps-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
        border: 1px solid var(--topps-primary);
        border-radius: 8px;
        background: var(--topps-primary);
        color: var(--topps-card);
        font-weight: 800;
        padding: .55rem .8rem;
        text-decoration: none;
        max-width: 100%;
        white-space: nowrap;
    }
    .topps-profile-btn { background: var(--topps-card); color: var(--topps-text); border-color: var(--topps-border); }
    .topps-btn-soft { background: var(--topps-card); color: var(--topps-primary); }
    .topps-btn-yellow { background: var(--topps-yellow-strong); border-color: var(--topps-yellow-strong); color: var(--topps-dark); }
    .topps-panel { padding: 1rem; overflow: hidden; }
    .topps-panel-head { display: flex; justify-content: space-between; align-items: center; gap: .75rem; margin-bottom: .85rem; min-width: 0; }
    .topps-panel-head h2 { margin: 0; font-size: 1rem; font-weight: 900; overflow-wrap: anywhere; }
    .topps-muted { color: var(--topps-muted); }
    .topps-stat-card { min-height: 120px; padding: 1rem; overflow-wrap: anywhere; }
    .topps-stat-card strong { display: block; font-size: 2rem; line-height: 1; margin: .45rem 0; }
    .topps-stat-card span { color: var(--topps-primary); font-weight: 800; }
    .topps-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
    .topps-list { display: grid; gap: .75rem; }
    .topps-list > div, .topps-summary-grid > div {
        border: 1px solid var(--topps-border);
        border-radius: 8px;
        padding: .75rem;
        background: var(--topps-card);
        min-width: 0;
        overflow-wrap: anywhere;
    }
    .topps-list span { display: block; color: var(--topps-muted); }
    .topps-summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: .75rem; }
    .topps-summary-grid strong { display: block; font-size: 1.35rem; }
    .topps-badge {
        display: inline-flex;
        border-radius: 8px;
        padding: .35rem .6rem;
        background: var(--topps-yellow);
        color: var(--topps-dark);
        font-weight: 900;
    }
    .topps-table { min-width: 680px; }
    .topps-table th { background: var(--topps-bg); border-color: var(--topps-border); color: var(--topps-text); white-space: nowrap; }
    .topps-table td { border-color: var(--topps-border); vertical-align: middle; }
    .topps-status { border-radius: 8px; padding: .3rem .55rem; font-size: .76rem; font-weight: 800; }
    .topps-status.waiting { background: var(--topps-yellow); color: var(--topps-dark); }
    .topps-status.progress { background: var(--topps-info); color: var(--topps-card); }
    .topps-status.completed { background: var(--topps-success); color: var(--topps-card); }
    .topps-status.cancelled { background: var(--topps-danger); color: var(--topps-card); }
    .topps-filter-row { display: grid; grid-template-columns: minmax(220px, 1fr) 180px 190px auto; gap: .85rem; align-items: end; }
    .topps-input, .topps-select { border-color: var(--topps-border); border-radius: 8px; color: var(--topps-text); }
    .topps-filter-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .75rem;
        justify-content: flex-end;
        min-width: 0;
    }
    .topps-table .topps-action-cell {
        width: 1%;
        white-space: nowrap;
    }
    .topps-table .topps-action-cell .topps-btn {
        min-width: 82px;
    }
    .topps-capacity-track { height: .75rem; overflow: hidden; border-radius: 8px; background: var(--topps-border); }
    .topps-capacity-fill { display: block; width: 75%; height: 100%; background: var(--topps-primary); }
    @media (max-width: 1199.98px) {
        .topps-filter-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 991.98px) {
        .topps-grid { grid-template-columns: 1fr; }
        .topps-topbar-title { text-align: left; }
    }
    @media (max-width: 767.98px) {
        .topps-topbar, .topps-filter-row, .topps-summary-grid { grid-template-columns: 1fr; }
        .topps-topbar {
            gap: .75rem;
            padding: .85rem;
        }
        .topps-profile-btn,
        .topps-btn {
            width: 100%;
            white-space: normal;
            text-align: center;
        }
        .topps-filter-actions {
            justify-content: stretch;
        }
        .topps-filter-actions .topps-btn {
            width: 100%;
        }
        .topps-panel-head {
            align-items: stretch;
            flex-direction: column;
        }
        .topps-panel-head .topps-btn,
        .topps-panel-head .topps-badge {
            width: 100%;
        }
        .topps-stat-card {
            min-height: auto;
        }
        .topps-stat-card strong {
            font-size: 1.75rem;
        }
        .topps-table {
            min-width: 0;
        }
        .topps-table thead { display: none; }
        .topps-table tr { display: block; border: 1px solid var(--topps-border); border-radius: 8px; margin-bottom: .75rem; padding: .7rem; }
        .topps-table td { display: grid; grid-template-columns: minmax(90px, 42%) minmax(0, 1fr); align-items: center; gap: .75rem; border: 0; padding: .4rem 0; text-align: right; overflow-wrap: anywhere; }
        .topps-table td::before { content: attr(data-label); color: var(--topps-muted); font-weight: 900; text-align: left; }
        .topps-table .topps-action-cell {
            width: auto;
            white-space: normal;
        }
        .topps-table .topps-action-cell .topps-btn {
            min-width: 0;
            justify-self: end;
            width: min(100%, 140px);
        }
    }
</style>
@endpush
