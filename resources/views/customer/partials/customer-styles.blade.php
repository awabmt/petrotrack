{{-- أنماط منطقة العميل — تصميم مميز واحترافي --}}
<style>
/* تمرير سلس للروابط الداخلية */
body.customer-area { scroll-behavior: smooth; }
/* منطقة العميل: تدرج جانبي مختلف */
body.customer-area .sidebar {
    background: linear-gradient(195deg, #0c1929 0%, #152942 35%, #1e3a5f 70%, #2a4a6f 100%);
    box-shadow: 4px 0 32px rgba(0,0,0,0.12);
}
body.customer-area .sidebar a.active {
    background: linear-gradient(135deg, #e8952e 0%, #f0a94a 100%);
    color: #0c1929;
    box-shadow: 0 4px 16px rgba(232,149,46,0.4);
}
body.customer-area .sidebar-section-title {
    color: rgba(255,255,255,0.6);
}
body.customer-area .main-content {
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
}
body.customer-area .card,
body.customer-area .dash-card {
    border-radius: 20px;
    box-shadow: 0 4px 28px rgba(30, 58, 95, 0.06), 0 2px 8px rgba(0,0,0,0.03);
    border: 1px solid rgba(30, 58, 95, 0.06);
}
body.customer-area .card:hover,
body.customer-area .dash-card:hover {
    box-shadow: 0 12px 40px rgba(30, 58, 95, 0.1), 0 4px 12px rgba(0,0,0,0.04);
}
body.customer-area .topbar {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(30, 58, 95, 0.06);
}
body.customer-area .btn-primary {
    background: linear-gradient(135deg, #1e3a5f 0%, #2a4a6f 100%);
    box-shadow: 0 4px 14px rgba(30, 58, 95, 0.25);
}
body.customer-area .btn-accent {
    background: linear-gradient(135deg, #e8952e 0%, #f0a94a 100%);
    color: #0c1929;
    box-shadow: 0 4px 14px rgba(232, 149, 46, 0.35);
}
/* تفاصيل تقنية ـ الشريط الجانبي */
body.customer-area .sidebar-tech {
    margin: 1rem 1rem 0;
    padding: 1rem;
    background: rgba(0,0,0,0.2);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.08);
}
body.customer-area .sidebar-tech-title {
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: rgba(255,255,255,0.5);
    margin-bottom: 0.6rem;
}
body.customer-area .sidebar-tech-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    padding: 0.3rem 0;
    border-bottom: 1px solid rgba(255,255,255,0.06);
}
body.customer-area .sidebar-tech-row:last-child { border-bottom: none; }
body.customer-area .sidebar-tech-label { color: rgba(255,255,255,0.65); }
body.customer-area .sidebar-tech-value { color: #fff; font-weight: 600; }
body.customer-area .sidebar-tech-value.code { font-family: ui-monospace, monospace; letter-spacing: 0.05em; }
body.customer-area .sidebar-tech-value.warning { color: #fcd34d; }
body.customer-area .sidebar a { position: relative; }
body.customer-area .sidebar-badge {
    margin-inline-start: auto;
    padding: 0.15rem 0.5rem;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 700;
    background: rgba(255,255,255,0.25);
}
body.customer-area .sidebar-badge.badge-warning { background: #f59e0b; color: #fff; }
</style>
