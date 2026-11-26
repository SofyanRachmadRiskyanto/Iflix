<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#090909">
  <title>iflix — Streaming Seru Tanpa Batas</title>
  <style>
    :root {
      color-scheme: dark;
      --red: #e50914;
      --red-hover: #f6121d;
      --canvas: #090909;
      --panel: #181818;
      --ink: #fff;
      --muted: #aaa;
    }
    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      margin: 0;
      min-width: 320px;
      background: var(--canvas);
      color: var(--ink);
      font-family: "Segoe UI", Arial, sans-serif;
    }
    button, input { font: inherit; }
    button { color: inherit; cursor: pointer; }
    .topbar {
      position: fixed;
      z-index: 20;
      inset: 0 0 auto;
      height: 72px;
      display: flex;
      align-items: center;
      gap: 38px;
      padding: 0 5.2%;
      background: linear-gradient(180deg, rgba(0,0,0,.92), rgba(0,0,0,.2));
      transition: background .2s;
    }
    .topbar.scrolled { background: rgba(9,9,9,.97); }
    .brand {
      flex: 0 0 auto;
      color: var(--red);
      font-size: 30px;
      line-height: 1;
      letter-spacing: -2px;
      font-weight: 950;
      text-decoration: none;
    }
    .main-nav { display: flex; align-items: center; gap: 24px; }
    .main-nav a {
      color: #e5e5e5;
      text-decoration: none;
      font-size: 13px;
      transition: color .18s;
    }
    .main-nav a:hover, .main-nav a.active { color: #fff; font-weight: 700; }
    .nav-tools { display: flex; align-items: center; gap: 16px; margin-left: auto; }
    .search-wrap { position: relative; display: flex; align-items: center; }
    .search-wrap input {
      width: 0;
      height: 36px;
      padding: 0;
      opacity: 0;
      border: 0;
      outline: 0;
      background: rgba(0,0,0,.78);
      transition: width .22s, opacity .22s, padding .22s;
    }
    .search-wrap.open input, .search-wrap input:focus {
      width: 210px;
      padding: 0 10px;
      opacity: 1;
      border: 1px solid #fff;
    }
    .search-button, .profile-button {
      width: 38px;
      height: 38px;
      display: grid;
      place-items: center;
      border: 0;
      background: transparent;
      color: #fff;
      font-size: 19px;
    }
    .profile-button {
      width: 32px;
      height: 32px;
      border-radius: 4px;
      background: linear-gradient(135deg, #e50914, #7a1017);
      font-size: 15px;
      font-weight: 800;
    }
    main { overflow: hidden; }
    .hero {
      min-height: 610px;
      height: min(78vw, 760px);
      max-height: 800px;
      position: relative;
      display: flex;
      align-items: center;
      background:
        linear-gradient(90deg, rgba(9,9,9,.96) 0%, rgba(9,9,9,.76) 34%, rgba(9,9,9,.15) 74%),
        linear-gradient(0deg, #090909 0%, transparent 36%),
        url("https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=2000&q=85") center 48% / cover;
    }
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      pointer-events: none;
      background: radial-gradient(ellipse at 68% 43%, transparent 0, rgba(0,0,0,.08) 43%, rgba(0,0,0,.28) 100%);
    }
    .hero-content {
      position: relative;
      z-index: 1;
      width: min(620px, 58%);
      margin: 54px 0 0 7.3%;
    }
    .eyebrow {
      display: flex;
      align-items: center;
      gap: 9px;
      margin-bottom: 15px;
      color: #e9e9e9;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 3px;
      text-transform: uppercase;
    }
    .eyebrow-mark { color: var(--red); font-size: 18px; letter-spacing: 0; }
    .hero h1 {
      margin: 0;
      max-width: 600px;
      font-size: clamp(44px, 7vw, 88px);
      line-height: .96;
      letter-spacing: -4px;
      font-weight: 900;
      text-transform: uppercase;
      text-shadow: 0 3px 22px rgba(0,0,0,.45);
    }
    .hero-meta { margin: 20px 0 12px; color: #ddd; font-size: 14px; font-weight: 700; }
    .hero-meta span { margin-right: 12px; }
    .match { color: #46d369; }
    .rating { padding: 2px 6px; border: 1px solid #bbb; color: #ddd; font-size: 11px; }
    .hero-description {
      max-width: 470px;
      margin: 0;
      color: #e1e1e1;
      font-size: 15px;
      line-height: 1.65;
      text-shadow: 0 1px 5px #000;
    }
    .hero-actions { display: flex; gap: 11px; margin-top: 23px; }
    .action-button {
      min-height: 44px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      border: 0;
      border-radius: 4px;
      padding: 0 20px;
      font-size: 14px;
      font-weight: 750;
      transition: background .15s, transform .15s;
    }
    .action-button:hover { transform: translateY(-1px); }
    .action-button.primary { background: #fff; color: #111; }
    .action-button.primary:hover { background: #ddd; }
    .action-button.secondary { background: rgba(109,109,110,.72); color: #fff; }
    .action-button.secondary:hover { background: rgba(109,109,110,.48); }
    .action-button .play-symbol { font-size: 18px; }
    .content {
      position: relative;
      z-index: 2;
      margin-top: -66px;
      padding-bottom: 62px;
    }
    .shelf { margin: 0 0 34px; padding-left: 5.2%; }
    .shelf-heading {
      display: flex;
      align-items: baseline;
      gap: 12px;
      margin: 0 0 13px;
      font-size: 20px;
      letter-spacing: -.3px;
    }
    .shelf-heading a {
      color: #54b9c5;
      opacity: 0;
      font-size: 12px;
      font-weight: 700;
      text-decoration: none;
      transition: opacity .16s;
    }
    .shelf:hover .shelf-heading a, .shelf-heading a:focus { opacity: 1; }
    .shelf-track {
      display: flex;
      gap: 13px;
      overflow-x: auto;
      overflow-y: hidden;
      padding: 2px 5.2% 13px 0;
      scrollbar-width: thin;
      scrollbar-color: #444 transparent;
      scroll-snap-type: x mandatory;
    }
    .title-card {
      position: relative;
      flex: 0 0 clamp(155px, 17vw, 235px);
      aspect-ratio: 2 / 2.85;
      overflow: hidden;
      border-radius: 5px;
      background: #222;
      scroll-snap-align: start;
      isolation: isolate;
      transition: transform .2s, box-shadow .2s;
    }
    .title-card:hover, .title-card:focus-within {
      z-index: 4;
      transform: scale(1.055);
      box-shadow: 0 12px 30px rgba(0,0,0,.6);
    }
    .poster {
      position: absolute;
      z-index: -2;
      inset: 0;
      background-position: center;
      background-size: cover;
      transition: transform .3s;
    }
    .title-card:hover .poster { transform: scale(1.04); }
    .poster::after {
      content: "";
      position: absolute;
      inset: 25% 0 0;
      background: linear-gradient(0deg, rgba(0,0,0,.96), transparent);
    }
    .poster-title {
      position: absolute;
      inset: auto 12px 13px;
      font-size: clamp(16px, 1.7vw, 23px);
      line-height: 1.02;
      font-weight: 900;
      letter-spacing: -.6px;
      text-shadow: 0 2px 8px #000;
      text-transform: uppercase;
    }
    .card-label {
      position: absolute;
      top: 9px;
      left: 9px;
      border-radius: 2px;
      padding: 4px 6px;
      background: var(--red);
      font-size: 9px;
      font-weight: 900;
      letter-spacing: .5px;
      text-transform: uppercase;
    }
    .card-rank {
      position: absolute;
      right: 7px;
      bottom: 1px;
      color: rgba(5,5,5,.9);
      font-size: clamp(70px, 9vw, 118px);
      line-height: .85;
      font-weight: 950;
      -webkit-text-stroke: 2px #a5a5a5;
      text-shadow: 0 4px 10px #000;
    }
    .card-controls {
      position: absolute;
      inset: auto 8px 8px;
      display: flex;
      gap: 6px;
      opacity: 0;
      transform: translateY(5px);
      transition: opacity .16s, transform .16s;
    }
    .title-card:hover .card-controls, .title-card:focus-within .card-controls {
      opacity: 1;
      transform: translateY(0);
    }
    .card-controls button {
      width: 31px;
      height: 31px;
      display: grid;
      place-items: center;
      border: 1px solid rgba(255,255,255,.55);
      border-radius: 50%;
      background: rgba(20,20,20,.78);
      font-size: 13px;
    }
    .card-controls button:hover, .card-controls button.saved { border-color: #fff; background: rgba(255,255,255,.2); }
    .card-controls button.play-card { border: 0; background: #fff; color: #111; }
    .empty-results { padding: 25px 0; color: var(--muted); font-size: 14px; }
    .footer {
      padding: 22px 5.2% 32px;
      border-top: 1px solid #242424;
      color: #777;
      font-size: 12px;
    }
    .footer-brand { margin-bottom: 9px; color: var(--red); font-size: 21px; font-weight: 900; }
    .modal-backdrop {
      position: fixed;
      z-index: 50;
      inset: 0;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: rgba(0,0,0,.78);
      backdrop-filter: blur(5px);
    }
    .modal-backdrop.open { display: flex; }
    .detail-modal {
      position: relative;
      width: min(720px, 100%);
      max-height: min(760px, 90vh);
      overflow: auto;
      border-radius: 8px;
      background: #181818;
      box-shadow: 0 18px 70px rgba(0,0,0,.75);
    }
    .detail-art {
      min-height: 300px;
      display: flex;
      align-items: flex-end;
      padding: 30px;
      background-position: center 38%;
      background-size: cover;
      position: relative;
    }
    .detail-art::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(0deg,#181818 0%,rgba(0,0,0,.18) 76%), linear-gradient(90deg,rgba(0,0,0,.28),transparent);
    }
    .detail-art h2 { position: relative; margin: 0; font-size: clamp(30px,6vw,52px); text-transform: uppercase; }
    .modal-close {
      position: absolute;
      z-index: 2;
      top: 13px;
      right: 13px;
      width: 37px;
      height: 37px;
      border: 0;
      border-radius: 50%;
      background: #181818;
      font-size: 21px;
    }
    .detail-body { padding: 0 30px 28px; }
    .detail-meta { margin: 0 0 11px; color: #bbb; font-size: 13px; }
    .detail-meta .match { margin-right: 12px; }
    .detail-description { max-width: 560px; margin: 0 0 20px; color: #eee; font-size: 14px; line-height: 1.65; }
    .toast {
      position: fixed;
      z-index: 60;
      right: 22px;
      bottom: 22px;
      padding: 12px 16px;
      border-left: 3px solid var(--red);
      border-radius: 3px;
      background: #252525;
      box-shadow: 0 10px 28px rgba(0,0,0,.45);
      opacity: 0;
      transform: translateY(12px);
      pointer-events: none;
      transition: .2s;
    }
    .toast.show { opacity: 1; transform: translateY(0); }
    :focus-visible { outline: 2px solid #fff; outline-offset: 3px; }
    @media (min-width: 1500px) {
      .hero-content { margin-left: max(7.3%, calc((100% - 1300px)/2)); }
      .shelf { padding-left: max(5.2%, calc((100% - 1380px)/2)); }
    }
    @media (max-width: 760px) {
      .topbar { height: 60px; gap: 16px; padding: 0 16px; }
      .brand { font-size: 26px; }
      .main-nav { gap: 13px; }
      .main-nav a { font-size: 11px; }
      .main-nav a:nth-child(3) { display: none; }
      .nav-tools { gap: 3px; }
      .search-wrap.open input, .search-wrap input:focus { position: absolute; top: -1px; right: 34px; width: min(180px, 48vw); }
      .profile-button { width: 29px; height: 29px; }
      .hero { min-height: 550px; height: 83vh; max-height: 690px; background-position: 58% center; }
      .hero-content { width: 80%; margin: 82px 0 0 6%; }
      .hero h1 { font-size: clamp(43px, 11vw, 66px); letter-spacing: -2.5px; }
      .hero-description { max-width: 400px; font-size: 13px; }
      .hero-meta { margin-top: 16px; font-size: 12px; }
      .hero-actions { gap: 8px; margin-top: 18px; }
      .action-button { min-height: 41px; padding: 0 14px; font-size: 13px; }
      .content { margin-top: -48px; }
      .shelf { margin-bottom: 24px; padding-left: 16px; }
      .shelf-heading { margin-bottom: 10px; font-size: 17px; }
      .shelf-heading a { opacity: 1; font-size: 11px; }
      .shelf-track { gap: 9px; padding-right: 16px; }
      .title-card { flex-basis: clamp(132px, 39vw, 190px); }
      .card-controls { opacity: 1; transform: none; }
      .card-rank { font-size: 78px; }
      .footer { padding-right: 16px; padding-left: 16px; }
      .detail-art { min-height: 240px; padding: 22px; }
      .detail-body { padding: 0 22px 23px; }
      .toast { right: 14px; bottom: 14px; left: 14px; }
    }
    @media (max-width: 420px) {
      .topbar { gap: 12px; padding: 0 12px; }
      .main-nav { gap: 10px; }
      .main-nav a { font-size: 10px; }
      .search-button { width: 31px; }
      .hero { min-height: 520px; }
      .hero-content { width: 88%; }
      .hero-description { max-width: 340px; }
      .hero-actions .action-button { padding: 0 11px; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>
  <header class="topbar" id="topbar">
    <a class="brand" href="#" aria-label="iflix beranda">iflix</a>
    <nav class="main-nav" aria-label="Navigasi utama">
      <a class="active" href="#beranda">Beranda</a>
      <a href="#serial">Serial TV</a>
      <a href="#film">Film</a>
      <a href="#iflix-originals">iflix Originals</a>
    </nav>
    <div class="nav-tools">
      <div class="search-wrap" id="searchWrap">
        <input id="searchInput" type="search" placeholder="Cari judul..." aria-label="Cari film dan serial">
        <button class="search-button" id="searchButton" aria-label="Buka pencarian">⌕</button>
      </div>
      <button class="profile-button" aria-label="Profil">A</button>
    </div>
  </header>

  <main>
    <section class="hero" id="beranda" aria-labelledby="heroTitle">
      <div class="hero-content">
        <div class="eyebrow"><span class="eyebrow-mark">▶</span> iflix original</div>
        <h1 id="heroTitle">Di balik<br>cakrawala</h1>
        <p class="hero-meta"><span class="match">98% cocok</span><span>2025</span><span>16+</span><span>1 season</span><span class="rating">HD</span></p>
        <p class="hero-description">Saat sebuah ekspedisi menghilang di pulau terpencil, seorang jurnalis menemukan rahasia yang mengubah segalanya. Perjalanan mendebarkan tentang keberanian, keluarga, dan kebenaran.</p>
        <div class="hero-actions">
          <button class="action-button primary" data-play="Di Balik Cakrawala"><span class="play-symbol">▶</span> Tonton</button>
          <button class="action-button secondary" data-details="Di Balik Cakrawala"><span>ⓘ</span> Selengkapnya</button>
        </div>
      </div>
    </section>

    <div class="content" id="catalog"></div>
  </main>
  <footer class="footer"><div class="footer-brand">iflix</div><div>Hiburan favoritmu, kapan saja. Jelajahi cerita seru pilihan kami.</div></footer>

  <div class="modal-backdrop" id="modalBackdrop" role="presentation">
    <section class="detail-modal" role="dialog" aria-modal="true" aria-labelledby="detailTitle">
      <button class="modal-close" id="closeModal" aria-label="Tutup">×</button>
      <div class="detail-art" id="detailArt"><h2 id="detailTitle"></h2></div>
      <div class="detail-body">
        <p class="detail-meta"><span class="match">98% cocok</span><span id="detailMeta"></span></p>
        <p class="detail-description" id="detailDescription"></p>
        <button class="action-button primary" id="modalPlay"><span class="play-symbol">▶</span> Tonton sekarang</button>
      </div>
    </section>
  </div>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script>
    const library = [
      { title: "Kota Tanpa Tidur", year: "2025", genre: "Drama · Misteri", image: "photo-1519608487953-e999c86e7455", label: "No. 1 hari ini", description: "Di kota yang tak pernah benar-benar terlelap, seorang detektif memburu petunjuk yang selalu muncul tepat sebelum fajar." },
      { title: "Ombak Terakhir", year: "2024", genre: "Petualangan · Drama", image: "photo-1518837695005-2083093ee35b", label: "Baru tayang", description: "Dua saudara kembali ke kampung halaman untuk menyelamatkan pantai dan menemukan kembali arti rumah." },
      { title: "Sisi Gelap", year: "2025", genre: "Thriller · Kriminal", image: "photo-1518709268805-4e9042af9f23", label: "iflix original", description: "Sebuah pesan anonim membuka rangkaian rahasia yang selama ini tersembunyi di balik kehidupan sempurna." },
      { title: "Jejak Bintang", year: "2024", genre: "Sci-fi · Petualangan", image: "photo-1534447677768-be436bb09401", label: "Populer", description: "Misi pertama manusia ke planet jauh berubah menjadi perjuangan untuk menemukan jalan pulang." },
      { title: "Musim Hujan", year: "2025", genre: "Romansa · Drama", image: "photo-1519608487953-e999c86e7455", label: "Pilihan editor", description: "Pertemuan tak terduga di sebuah toko buku kecil membawa dua orang asing pada awal yang baru." },
      { title: "Di Ujung Jalan", year: "2023", genre: "Drama · Keluarga", image: "photo-1470770841072-f978cf4d019e", label: "", description: "Sebuah perjalanan panjang mengajarkan sebuah keluarga untuk saling mendengarkan dan memulai lagi." },
      { title: "Zona Senyap", year: "2025", genre: "Thriller · Misteri", image: "photo-1511497584788-876760111969", label: "Baru tayang", description: "Di desa yang tak mengenal suara, seorang pendatang mencari tahu mengapa semua orang menyimpan rahasia." },
      { title: "Langit Selatan", year: "2024", genre: "Petualangan · Keluarga", image: "photo-1500534623283-312aade485b7", label: "", description: "Petualangan musim panas yang mempertemukan sahabat lama dengan keajaiban alam yang nyaris terlupakan." },
      { title: "Kode Merah", year: "2025", genre: "Aksi · Kriminal", image: "photo-1519608487953-e999c86e7455", label: "Top 10", description: "Seorang analis muda berpacu dengan waktu untuk mencegah serangan yang hanya ia percaya akan terjadi." },
      { title: "Rumah di Atas Awan", year: "2024", genre: "Fantasi · Drama", image: "photo-1464822759023-fed622ff2c3b", label: "iflix original", description: "Di sebuah desa pegunungan, legenda lama menjadi nyata dan mengubah hidup seorang penjaga rumah." },
      { title: "Frekuensi", year: "2023", genre: "Drama · Musik", image: "photo-1516280440614-37939bbacd81", label: "", description: "Penyiar radio malam membantu para pendengarnya menemukan harapan sambil mencari suaranya sendiri." },
      { title: "Misi Tengah Malam", year: "2025", genre: "Aksi · Petualangan", image: "photo-1519608487953-e999c86e7455", label: "Baru tayang", description: "Satu malam, satu kesempatan, dan satu tim yang tak punya rencana cadangan." }
    ];
    const shelves = [
      { title: "Trending sekarang", id: "trending", titles: [0, 1, 2, 3, 4, 5, 6, 7] },
      { title: "Hanya di iflix", id: "iflix-originals", titles: [2, 9, 0, 6, 10, 4, 8, 11] },
      { title: "Serial TV populer", id: "serial", titles: [6, 3, 8, 10, 1, 9, 5, 2] },
      { title: "Film pilihan untukmu", id: "film", titles: [7, 4, 5, 11, 0, 3, 1, 10] }
    ];
    const savedKey = "iflix.mylist.v1";
    let savedTitles = [];
    try {
      const saved = JSON.parse(localStorage.getItem(savedKey) || "[]");
      if (Array.isArray(saved)) savedTitles = saved.filter(index => Number.isInteger(index) && index >= 0 && index < library.length);
    } catch (error) {
      console.warn("Daftar iflix saya tidak dapat dibaca.", error);
    }
    let currentTitleIndex = 0;
    let toastTimer;

    const escapeHtml = value => String(value).replace(/[&<>"']/g, char => ({
      "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
    })[char]);
    const imageUrl = (image, width = 560) => `https://images.unsplash.com/${image}?auto=format&fit=crop&w=${width}&h=800&q=80`;

    function renderCatalog(query = "") {
      const normalizedQuery = query.trim().toLocaleLowerCase("id");
      const catalog = document.getElementById("catalog");
      const filteredShelves = normalizedQuery
        ? [{
            title: "Hasil pencarian",
            id: "search-results",
            titles: library.map((_, index) => index).filter(index =>
              `${library[index].title} ${library[index].genre}`.toLocaleLowerCase("id").includes(normalizedQuery)
            )
          }].filter(shelf => shelf.titles.length)
        : shelves;
      if (!filteredShelves.length) {
        catalog.innerHTML = '<div class="shelf empty-results">Tidak ada film atau serial yang cocok dengan pencarianmu.</div>';
        return;
      }
      catalog.innerHTML = filteredShelves.map(shelf => `
        <section class="shelf" id="${shelf.id}" aria-label="${escapeHtml(shelf.title)}">
          <h2 class="shelf-heading">${escapeHtml(shelf.title)}<a href="#${shelf.id}" aria-label="Jelajahi ${escapeHtml(shelf.title)}">Jelajahi semua ›</a></h2>
          <div class="shelf-track">
            ${shelf.titles.map((index, rank) => {
              const movie = library[index];
              return `<article class="title-card" aria-label="${escapeHtml(movie.title)}">
                <div class="poster" role="img" aria-label="Poster ${escapeHtml(movie.title)}" style="background-image:url('${imageUrl(movie.image)}')"></div>
                ${movie.label ? `<span class="card-label">${escapeHtml(movie.label)}</span>` : ""}
                ${shelf.id === "trending" ? `<span class="card-rank">${rank + 1}</span>` : ""}
                <span class="poster-title">${escapeHtml(movie.title)}</span>
                <div class="card-controls">
                  <button class="play-card" data-play="${escapeHtml(movie.title)}" aria-label="Tonton ${escapeHtml(movie.title)}">▶</button>
                  <button class="${savedTitles.includes(index) ? "saved" : ""}" data-save="${index}" aria-label="${savedTitles.includes(index) ? "Hapus dari" : "Tambah ke"} daftar saya">${savedTitles.includes(index) ? "✓" : "+"}</button>
                  <button data-details="${escapeHtml(movie.title)}" aria-label="Info ${escapeHtml(movie.title)}">⌄</button>
                </div>
              </article>`;
            }).join("")}
          </div>
        </section>`).join("");
      catalog.querySelectorAll("[data-play]").forEach(button => button.addEventListener("click", () => showDetails(button.dataset.play, true)));
      catalog.querySelectorAll("[data-details]").forEach(button => button.addEventListener("click", () => showDetails(button.dataset.details)));
      catalog.querySelectorAll("[data-save]").forEach(button => button.addEventListener("click", () => toggleSaved(Number(button.dataset.save))));
    }

    function showToast(message) {
      const toast = document.getElementById("toast");
      toast.textContent = message;
      toast.classList.add("show");
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => toast.classList.remove("show"), 2300);
    }

    function toggleSaved(index) {
      savedTitles = savedTitles.includes(index)
        ? savedTitles.filter(savedIndex => savedIndex !== index)
        : [...savedTitles, index];
      try {
        localStorage.setItem(savedKey, JSON.stringify(savedTitles));
      } catch (error) {
        showToast("Daftar saya tidak dapat disimpan di browser ini.");
        console.error("Gagal menyimpan daftar iflix saya.", error);
        return;
      }
      renderCatalog(document.getElementById("searchInput").value);
      showToast(savedTitles.includes(index) ? "Ditambahkan ke daftar saya" : "Dihapus dari daftar saya");
    }

    function showDetails(title, play = false) {
      const index = library.findIndex(movie => movie.title === title);
      const movie = index === -1
        ? { title: "Di Balik Cakrawala", year: "2025", genre: "Petualangan · Drama", image: "photo-1500530855697-b586d89ba3ee", description: "Saat sebuah ekspedisi menghilang di pulau terpencil, seorang jurnalis menemukan rahasia yang mengubah segalanya." }
        : library[index];
      currentTitleIndex = index;
      document.getElementById("detailTitle").textContent = movie.title;
      document.getElementById("detailMeta").textContent = `${movie.year} · ${movie.genre} · HD`;
      document.getElementById("detailDescription").textContent = movie.description;
      document.getElementById("detailArt").style.backgroundImage = `linear-gradient(0deg,#181818 0%,rgba(0,0,0,.18) 76%),url('${imageUrl(movie.image, 1000)}')`;
      document.getElementById("modalBackdrop").classList.add("open");
      document.getElementById("closeModal").focus();
      if (play) showToast(`Preview "${movie.title}" siap ditonton`);
    }

    document.getElementById("closeModal").addEventListener("click", () => document.getElementById("modalBackdrop").classList.remove("open"));
    document.getElementById("modalBackdrop").addEventListener("click", event => {
      if (event.target.id === "modalBackdrop") event.currentTarget.classList.remove("open");
    });
    document.getElementById("modalPlay").addEventListener("click", () => {
      const title = currentTitleIndex === -1 ? "Di Balik Cakrawala" : library[currentTitleIndex].title;
      showToast(`Preview "${title}" siap ditonton`);
    });
    document.querySelectorAll("[data-play], [data-details]").forEach(button => {
      button.addEventListener("click", () => showDetails(button.dataset.play || button.dataset.details, button.hasAttribute("data-play")));
    });
    document.getElementById("searchButton").addEventListener("click", () => {
      const wrap = document.getElementById("searchWrap");
      wrap.classList.toggle("open");
      if (wrap.classList.contains("open")) document.getElementById("searchInput").focus();
      else {
        document.getElementById("searchInput").value = "";
        renderCatalog();
      }
    });
    document.getElementById("searchInput").addEventListener("input", event => renderCatalog(event.target.value));
    document.getElementById("topbar").addEventListener("click", event => {
      const link = event.target.closest(".main-nav a");
      if (link) {
        document.querySelectorAll(".main-nav a").forEach(navLink => navLink.classList.toggle("active", navLink === link));
      }
    });
    document.getElementById("modalBackdrop").addEventListener("keydown", event => {
      if (event.key === "Escape") document.getElementById("modalBackdrop").classList.remove("open");
    });
    window.addEventListener("scroll", () => document.getElementById("topbar").classList.toggle("scrolled", window.scrollY > 24), { passive: true });

    renderCatalog();
  </script>
</body>
</html>
