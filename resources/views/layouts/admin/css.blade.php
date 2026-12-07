<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --noona-bg: #FAF8F5;
        --noona-sidebar: #F3EEE8;
        --noona-border: #E8E2D9;
        --noona-text: #1E1C1A;
        --noona-muted: #7A736B;
        --noona-pink: #F5C6D0;
        --noona-blue: #DDF0F9;
        --noona-cream: #F7F2DF;
        --noona-green: #E3F1DF;
    }

    body {
        background-color: var(--noona-bg);
        color: var(--noona-text);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.88rem;
        overflow-x: hidden;
    }

    .font-serif-noona {
        font-family: 'Instrument Serif', Georgia, serif;
        letter-spacing: -0.01em;
    }

    /* Sidebar Krem Hangat Noona (Fixed di Samping Kiri) */
    .noona-sidebar {
        width: 245px;
        min-height: 100vh;
        background-color: var(--noona-sidebar);
        border-right: 1px solid var(--noona-border);
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 1.5rem 1rem;
        z-index: 1000;
        overflow-y: auto;
    }

    .noona-main {
        margin-left: 245px;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        padding: 1.1rem 1.75rem;
    }

    .noona-nav-label {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: var(--noona-muted);
        padding: 0 0.75rem;
        margin-bottom: 0.5rem;
    }

    .noona-nav-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.6rem 0.85rem;
        border-radius: 10px;
        color: #4A453E;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.85rem;
        margin-bottom: 0.25rem;
        transition: all 0.15s ease;
    }

    .noona-nav-link:hover {
        background-color: rgba(255, 255, 255, 0.65);
        color: var(--noona-text);
    }

    .noona-nav-link.active {
        background-color: #FFFFFF;
        color: var(--noona-text);
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        border: 1px solid var(--noona-border);
    }

    /* Topbar Gaya Modul 8 dengan Warna Noona */
    .noona-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.25rem;
    }

    .btn-noona-pink {
        background-color: var(--noona-pink);
        color: var(--noona-text);
        border: 1px solid #E5B2BD;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.45rem 1.15rem;
        font-size: 0.83rem;
    }
    .btn-noona-pink:hover {
        background-color: #EEB4C1;
        color: var(--noona-text);
    }

    .btn-noona-outline {
        background-color: #FFFFFF;
        color: var(--noona-text);
        border: 1px solid var(--noona-border);
        border-radius: 999px;
        padding: 0.35rem 0.95rem;
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
    }
    .btn-noona-outline:hover {
        background-color: #F4EFEA;
        color: var(--noona-text);
    }

    .noona-card {
        background-color: #FFFFFF;
        border: 1px solid var(--noona-border);
        border-radius: 16px;
    }

    .metric-card {
        border-radius: 16px;
        padding: 1.25rem 1.35rem;
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
    }

    .noona-table thead th {
        background-color: #F6F2EC;
        color: #6E675F;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid var(--noona-border);
        padding: 0.85rem 1rem;
    }

    .noona-table tbody td {
        padding: 0.85rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #F3EFEA;
    }
</style>