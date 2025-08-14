<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title')</title>
  <style>
    :root{
      --accent:#ff6b6b;
      --accent-2:#ffd166;
      --card-bg: rgba(255,255,255,0.85);
      --glass: rgba(255,255,255,0.12);
      --muted:#666;
      --shadow: 0 10px 30px rgba(16,24,40,0.12);
      --radius:18px;
    }

    /* Reset kecil */
    *{box-sizing:border-box;margin:0;padding:0}
    html,body{height:100%}
    body{
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: linear-gradient(180deg,#9ae6b4 0%, #7dd3fc 50%, #fbcfe8 100%);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;
      color:#222;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
    }

    /* Kartun SVG di belakang (absolute) */
    .scene {
      position:fixed;
      inset:0;
      z-index:0;
      pointer-events:none;
      overflow:hidden;
    }
    .card {
      position:relative;
      z-index:2;
      width:100%;
      max-width:980px;
      display:grid;
      grid-template-columns: 360px 1fr;
      gap:28px;
      background: linear-gradient(180deg, rgba(225, 0, 255, 0.9), rgba(255,255,255,0.82));
      border-radius:var(--radius);
      padding:28px;
      box-shadow: var(--shadow);
      align-items:center;
      backdrop-filter: blur(6px) saturate(1.1);
    }

    /* Responsive */
    @media (max-width:880px){
      .card{grid-template-columns: 1fr; padding:20px}
    }

    /* Kolom kiri: foto + ringkasan */
    .profile {
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:14px;
    }
    .avatar-wrap{
      width:200px;
      height:200px;
      border-radius:50%;
      padding:8px;
      background:linear-gradient(135deg,var(--accent),var(--accent-2));
      display:grid;
      place-items:center;
      box-shadow: 0 8px 22px rgba(0,0,0,0.12);
      transform: translateY(-6px);
    }
    .avatar{
      width:100%;
      height:100%;
      border-radius:50%;
      object-fit:cover;
      background: #6cf000;
      border:5px solid rgb(0, 102, 255);
      box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }
    h1{
      font-size:22px;
      margin-top:6px;
      letter-spacing:0.2px;
    }
    p.role{color:var(--muted); font-size:14px}

    /* Kolom kanan: detail */
    .details{
      padding:18px 6px;
    }
    .section{
      margin-bottom:18px;
    }
    .label{ font-weight:700; color:#333; margin-bottom:6px; display:block; }
    .info-table{ width:100%; border-collapse:collapse; }
    .info-table td{ padding:8px 6px; vertical-align:top; color:#333 }
    .info-table td.key{ width:170px; color:var(--muted); font-weight:600; }
    .bio { color:#444; line-height:1.5 }

    /* skill chips */
    .chips{ display:flex; gap:8px; flex-wrap:wrap; margin-top:8px }
    .chip{
      background:var(--glass);
      padding:8px 12px;
      border-radius:999px;
      font-size:13px;
      box-shadow: 0 3px 8px rgba(16,24,40,0.06);
    }

    /* social buttons */
    .actions{ display:flex; gap:12px; margin-top:8px; flex-wrap:wrap}
    .btn{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:10px 14px;
      border-radius:10px;
      text-decoration:none;
      font-weight:600;
      font-size:14px;
      border: none;
      cursor:pointer;
    }
    .btn-primary{
      background:linear-gradient(90deg,var(--accent),#ff8fab);
      color:rgb(0, 0, 0);
      box-shadow: 0 8px 18px rgba(255,107,107,0.16);
    }
    .btn-ghost{
      background:transparent;
      border:1px solid rgba(0,0,0,0.06);
      color:#333;
    }

    /* footer kecil */
    .meta{ font-size:13px; color:var(--muted); margin-top:12px}

    /* small decorative clouds and characters inside SVG will handle visuals */
  </style>
</head>
<body>
  @yield('content')
</body>
</html>
