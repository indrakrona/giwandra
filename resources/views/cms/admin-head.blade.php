<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<style>
    /* Giwandra design system for the CMS */
    :root { --gw-navy:#0E2240; --gw-gold:#B8914A; --gw-gold-deep:#7A5E2B; --gw-ivory:#F6F2EA; --gw-ink:#1B1B1F; }
    .fi-body { background: var(--gw-ivory); font-family: Inter, system-ui, sans-serif; }
    .dark .fi-body { background: #0A1830; }
    .fi-header-heading, .fi-section-header-heading, .fi-wi-stats-overview-stat-value, .fi-simple-header-heading, .fi-modal-heading, .fi-ta-header-heading {
        font-family: 'Space Grotesk', Inter, sans-serif !important; letter-spacing: -0.01em;
    }
    .fi-header-heading { font-weight: 600; }
    .fi-sidebar { background: var(--gw-navy) !important; }
    .fi-sidebar, .fi-sidebar * { --tw-ring-color: transparent; }
    .fi-sidebar-header { background: var(--gw-navy) !important; border-color: rgba(255,255,255,.08) !important; box-shadow: none !important; }
    .fi-sidebar-group-label { color: var(--gw-gold) !important; text-transform: uppercase; letter-spacing: .14em; font-size: 11px; }
    .fi-sidebar-item-label, .fi-sidebar-item-icon { color: rgba(255,255,255,.78) !important; }
    .fi-sidebar-item-btn:hover { background: rgba(255,255,255,.07) !important; }
    .fi-sidebar-item.fi-active .fi-sidebar-item-btn { background: rgba(184,145,74,.18) !important; }
    .fi-sidebar-item.fi-active .fi-sidebar-item-label, .fi-sidebar-item.fi-active .fi-sidebar-item-icon { color: #fff !important; }
    .fi-sidebar .fi-icon-btn, .fi-sidebar-group-collapse-btn { color: rgba(255,255,255,.6) !important; }
    .fi-sidebar-item-badge-ctn .fi-badge { background: var(--gw-gold) !important; color: var(--gw-navy) !important; }
    .fi-topbar > nav, .fi-topbar { background: #fff; }
    .fi-section, .fi-ta-ctn, .fi-wi-stats-overview-stat, .fi-wi-chart, .fi-fo-builder-item { border-radius: 14px !important; }
    .fi-btn.fi-color-primary, .fi-btn-color-primary { box-shadow: none; }
    .fi-simple-layout { background: var(--gw-navy) url('{{ asset('images/brand/ridgeline-wide-tonal-clear.svg') }}') no-repeat center bottom / 100% auto; }
    .fi-simple-main { border-radius: 18px !important; }

    .gw-admin-brand { display: inline-flex; align-items: center; gap: .6rem; height: 100%; }
    .gw-admin-brand__mark { height: 100%; width: auto; }
    .gw-admin-brand__text { display: flex; flex-direction: column; line-height: 1; }
    .gw-admin-brand__word { font-family: Montserrat, 'Space Grotesk', sans-serif; font-weight: 600; letter-spacing: .2em; font-size: 15px; color: var(--gw-navy); }
    .gw-admin-brand__sub { font-family: Inter, sans-serif; font-size: 9px; letter-spacing: .32em; margin-top: 4px; color: var(--gw-gold-deep); }
    .gw-admin-brand__mark--dark { display: none; }
    .fi-sidebar .gw-admin-brand__word, .dark .gw-admin-brand__word { color: #fff; }
    .fi-sidebar .gw-admin-brand__sub, .dark .gw-admin-brand__sub { color: var(--gw-gold); }
    .fi-sidebar .gw-admin-brand__mark--light, .dark .gw-admin-brand__mark--light { display: none; }
    .fi-sidebar .gw-admin-brand__mark--dark, .dark .gw-admin-brand__mark--dark { display: block; }
</style>
<style>
    /* In dark mode, keep primary buttons gold on navy so they stay visible */
    .dark .fi-btn.fi-color-primary { background: #B8914A !important; color: #0E2240 !important; }
</style>
