@extends('layouts.app')
@section('title','halaman biodata')
@section('content')
<!-- Kartun background: SVG (clouds, sun, balon) -->
  <svg class="scene" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <!-- Soft hills -->
    <defs>
      <linearGradient id="g1" x1="0" x2="0" y1="0" y2="1">
        <stop offset="0" stop-color="#fff2d7"/>
        <stop offset="1" stop-color="#e6ffdeff"/>
      </linearGradient>
    </defs>

    <rect width="100%" height="100%" fill="transparent"/>

    <!-- distant sun -->
    <circle cx="1360" cy="100" r="60" fill="#fff7cc" opacity="0.95"/>
    <g opacity="0.9" transform="translate(100,80) scale(1.1)">
      <!-- clouds -->
      <ellipse cx="300" cy="70" rx="100" ry="34" fill="#ffffff" opacity="0.9"/>
      <ellipse cx="360" cy="80" rx="70" ry="28" fill="#fff" opacity="0.9"/>
      <ellipse cx="420" cy="60" rx="86" ry="32" fill="#fff" opacity="0.9"/>
      <ellipse cx="80" cy="120" rx="140" ry="44" fill="#ffffff" opacity="0.95"/>
    </g>

    <!-- floating balloon character -->
    <g transform="translate(1200,360) scale(0.9)" opacity="0.95">
      <ellipse cx="-20" cy="-120" rx="40" ry="54" fill="#ff9fb1"/>
      <rect x="-18" y="-70" width="36" height="70" rx="10" fill="#ffdede" transform="rotate(-6)"/>
      <path d="M-10 -16 q5 12 0 24 q-5-12 0-24" fill="#fff"/>
      <line x1="-10" y1="-20" x2="-10" y2="40" stroke="#8b5e5e" stroke-width="2"/>
    </g>

    <!-- hills bottom -->
    <path d="M0 600 C 200 520 360 520 560 600 C 760 680 980 660 1200 600 C 1400 540 1600 600 1600 600 L 1600 900 L 0 900 Z" fill="#9be7c4" opacity="0.9"/>
    <path d="M0 660 C 260 580 540 580 820 660 C 1000 710 1300 690 1600 660 L 1600 900 L 0 900 Z" fill="#7dd3fc" opacity="0.65"/>
  </svg>

  <!-- Card -->
  <main class="card" role="main" aria-labelledby="judul">
    <!-- Left column -->
    <aside class="profile" aria-label="Profil">
      <div class="avatar-wrap" title="Foto Profil">
        <!-- Ganti src dengan foto kamu -->
        <img class="avatar" src="resources/views/WIN_20250724_08_59_29_Pro.jpg" alt="Foto Profil">
      </div>

      <div style="text-align:center">
        <h1 id="judul">Rizal Ahmad Pramukti</h1>
        <div class="role">Frontend Developer • UI Enthusiast</div>
      </div>

      <div style="width:100%; text-align:center; margin-top:8px;">
        <div class="meta">yogyakarta  · <span style="font-weight:700">17 tahun</span></div>
      </div>

      <div style="display:flex; gap:8px; margin-top:12px;">
        <a class="btn btn-primary" href="#" onclick="alert('Unduh CV demo'); return false;">Unduh CV</a>
        <a class="btn btn-ghost" href="mailto:rizal@example.com">Email</a>
      </div>
    </aside>

    <!-- Right column -->
    <section class="details" aria-label="Detail Biodata">
      <div class="section">
        <span class="label">Tentang Saya</span>
        <p class="bio">Halo! Saya Rizal, developer yang suka membangun antarmuka pengguna yang intuitif dan menarik. Senang belajar teknologi baru, desain, dan main game ringan di waktu luang.</p>
      </div>

      <div class="section" style="display:flex; gap:18px; flex-wrap:wrap; align-items:flex-start;">
        <div style="flex:1; min-width:220px;">
          <span class="label">Informasi</span>
          <table class="info-table" role="table">
            <tr><td class="key">Nama</td><td>{{$data['nama_user']}}</td></tr>
            <tr><td class="key">Lahir</td><td>Gunungkidul 6 juni 2007</td></tr>
            <tr><td class="key">Alamat</td><td>Jl.NAMBERAN</td></tr>
            <tr><td class="key">Telepon</td><td>+62 831 9559 3181</td></tr>
            <tr><td class="key">Email</td><td>{{$data['email_user']}}</td></tr>
            <tr><td class="key">sekolah</td><td>{{$data['sekolah_user']}}</td></tr>
          </table>
        </div>

        <div style="flex:1; min-width:220px;">
          <span class="label">Keahlian</span>
          <div class="chips" role="list">
            <div class="chip">HTML & CSS</div>
            <div class="chip">JavaScript</div>
            <div class="chip">Vue / React</div>
            <div class="chip">UI/UX</div>
            <div class="chip">Git</div>
          </div>

          <div style="margin-top:14px">
            <span class="label">Bahasa</span>
            <div class="chips">
              <div class="chip">Indonesia (Native)</div>
              <div class="chip">English (Intermediate)</div>
            </div>
          </div>
        </div>
      </div>

      <div class="section">
        <span class="label">Sosial</span>
        <div class="actions" role="group">
          <a class="btn btn-ghost" href="#" target="_blank">Website</a>
          <a class="btn btn-ghost" href="#" target="_blank">LinkedIn</a>
          <a class="btn btn-ghost" href="#" target="_blank">GitHub</a>
        </div>
      </div>

      <div class="meta">Diperbarui terakhir: 11 Agustus 2025</div>
    </section>
  </main>

  <!-- Catatan kecil: ganti foto dengan path lokal atau url -->
  <script>
    // Jika ingin mengganti foto dengan file lokal via input, kamu bisa tambahkan input file.
    // Contoh ringkas (tidak disertakan UI input di sini):
    // const avatar = document.querySelector('.avatar');
    // const file = ...; avatar.src = URL.createObjectURL(file);
  </script>
  @endsection;