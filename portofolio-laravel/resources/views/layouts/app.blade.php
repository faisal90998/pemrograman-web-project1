<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portofolio Faisal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
/* ===== Tata letak: sidebar + konten ===== */
.sidebar, .main-content { box-sizing: border-box; }
body { font-family: 'Poppins', Arial, sans-serif; }

.sidebar {
    width: 250px !important; height: 100vh; position: fixed !important; top: 0; left: 0;
    overflow-y: auto; z-index: 10;
    background: linear-gradient(180deg, #1b5e20, #2e7d32); box-shadow: 4px 0 14px rgba(0, 0, 0, 0.12);
}
.main-content {
    margin-left: 250px !important; padding: 30px !important; min-height: 100vh;
    background: linear-gradient(180deg, #f1f8f2 0%, #f5f7f5 300px);
}
.sidebar .nav-link { border-radius: 10px; }
.sidebar .nav-link i { margin-right: 12px; }
.sidebar .nav-link:hover { background-color: rgba(255, 255, 255, 0.12); transform: translateX(4px); }
.sidebar .nav-link.active { background-color: rgba(255, 255, 255, 0.22); font-weight: 600; }
.profile img { box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3); }

.content-section { border: none; border-radius: 16px; box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06); }
.skill-card { border-radius: 10px; transition: transform 0.2s, box-shadow 0.2s; }
.skill-card:hover { transform: translateY(-4px); box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1); }

/* ===== Animasi ===== */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}
.hero, .stats, .content-section { animation: fadeUp 0.6s ease both; }
.stats { animation-delay: 0.1s; }

/* ===== Hero ===== */
.hero {
    position: relative; overflow: hidden;
    display: flex; align-items: center; justify-content: space-between; gap: 30px;
    padding: 50px; margin-bottom: 25px; color: white;
    background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 50%, #66bb6a 100%);
    border-radius: 20px; box-shadow: 0 10px 28px rgba(46, 125, 50, 0.3);
}
.hero-circle { position: absolute; border-radius: 50%; background: rgba(255, 255, 255, 0.08); }
.hero-circle.c1 { width: 280px; height: 280px; top: -100px; right: -70px; }
.hero-circle.c2 { width: 180px; height: 180px; bottom: -80px; left: 35%; }
.hero-text, .hero-photo-wrap { position: relative; z-index: 1; }
.hero-text { flex: 1; min-width: 0; }
.hero-badge {
    display: inline-block; padding: 6px 16px; margin-bottom: 18px; font-size: 13px;
    background-color: rgba(255, 255, 255, 0.2); border-radius: 20px;
}
.hero h1 { font-size: 40px; font-weight: 700; margin-bottom: 15px; }
.hero-name { color: #c8e6c9; }
.hero p { font-size: 16px; margin-bottom: 28px; max-width: 520px; }
.hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }
.hero .btn { padding: 10px 22px; border-radius: 30px; font-weight: 500; }
.hero .btn-light { color: #2e7d32; font-weight: 600; }
.hero-photo-wrap {
    flex-shrink: 0; padding: 10px; background: rgba(255, 255, 255, 0.25);
    border-radius: 50%; animation: float 4s ease-in-out infinite;
}
.hero-photo {
    display: block; width: 220px; height: 220px; object-fit: cover;
    border-radius: 50%; border: 5px solid white; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
}

/* ===== Statistik ===== */
.stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px; }
.stat {
    padding: 22px; text-align: center; background: white; border-radius: 16px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06); transition: transform 0.2s;
}
.stat:hover { transform: translateY(-4px); }
.stat i { font-size: 30px; color: #2e7d32; }
.stat strong { display: block; font-size: 36px; line-height: 1.2; color: #1b5e20; }
.stat span { font-size: 14px; color: #666; }

/* ===== Label minat ===== */
.chips { display: flex; flex-wrap: wrap; gap: 10px; }
.chip {
    padding: 7px 18px; font-size: 14px; font-weight: 500; color: #1b5e20;
    background-color: #e8f5e9; border: 1px solid #a5d6a7; border-radius: 30px;
}

/* ===== Kartu pintasan ===== */
.quick-card {
    display: block; height: 100%; padding: 24px; color: inherit; text-decoration: none;
    background: white; border: 1px solid #e3e8e3; border-radius: 16px;
    transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
}
.quick-card:hover {
    transform: translateY(-6px); border-color: #2e7d32;
    box-shadow: 0 12px 24px rgba(46, 125, 50, 0.15); color: inherit;
}
.quick-icon {
    display: inline-flex; align-items: center; justify-content: center;
    width: 54px; height: 54px; margin-bottom: 14px; font-size: 24px; color: white;
    background: linear-gradient(135deg, #2e7d32, #66bb6a); border-radius: 14px;
}
.quick-card h4 { color: #1b5e20; font-size: 20px; font-weight: 600; margin-bottom: 8px; }
.quick-card p { font-size: 15px; margin-bottom: 12px; }
.quick-link { color: #2e7d32; font-weight: 600; font-size: 14px; }

/* ===== Layar kecil ===== */
@media (max-width: 768px) {
    .sidebar { width: 100% !important; height: auto; position: relative !important; }
    .main-content { margin-left: 0 !important; padding: 15px !important; }
    .hero { flex-direction: column-reverse; text-align: center; padding: 28px; }
    .hero h1 { font-size: 28px; }
    .hero p { margin-left: auto; margin-right: auto; }
    .hero-actions { justify-content: center; }
    .hero-photo { width: 150px; height: 150px; }
    .stats { grid-template-columns: 1fr; }
}
    </style>
</head>
<body>
    @include('partials.sidebar')

    <main class="main-content">
        @yield('content')
        @include('partials.footer')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>