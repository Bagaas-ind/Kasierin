<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10294b">
    <meta name="google-site-verification" content="JrtW240SXo7PLKj5eX8PqOr2iT8aXCX7Arhzs2LDx4E">
    <title>Kasierin — Aplikasi Kasir (POS) Online untuk UMKM Indonesia</title>
    <meta name="description" content="Aplikasi kasir online untuk UMKM Indonesia. Kelola transaksi penjualan, produk, stok, pembelian, tim kasir, dan laporan usaha melalui Kasierin.">
    <meta name="author" content="Kasierin">
    <meta name="application-name" content="Kasierin">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/kasierin.svg') }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Kasierin">
    <meta property="og:title" content="Kasierin — Aplikasi Kasir Online untuk UMKM">
    <meta property="og:description" content="Aplikasi kasir berbasis web untuk mencatat penjualan, mengelola produk dan stok, mencatat pembelian, serta memantau laporan usaha.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Kasierin — Aplikasi Kasir Online untuk UMKM">
    <meta name="twitter:description" content="Kelola transaksi, produk, persediaan, pembelian, dan laporan usaha dalam satu aplikasi.">
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "SoftwareApplication",
      "name": "Kasierin",
      "applicationCategory": "BusinessApplication",
      "operatingSystem": "Web",
      "inLanguage": "id-ID",
      "description": "Kasierin adalah aplikasi kasir (point of sale) berbasis web untuk membantu usaha kecil dan menengah di Indonesia mencatat transaksi penjualan, mengelola produk dan persediaan, mencatat pembelian, serta memantau laporan operasional.",
      "url": "{{ url('/') }}",
      "publisher": {
        "@@type": "Organization",
        "name": "Kasierin",
        "url": "{{ url('/') }}"
      },
      "featureList": [
        "Transaksi kasir dan penjualan",
        "Manajemen produk dan kategori",
        "Kontrol stok dan persediaan",
        "Pencatatan pembelian dan pemasok",
        "Laporan dan ekspor data",
        "Akses berdasarkan peran pengguna",
        "Akses melalui browser desktop dan ponsel"
      ]
    }
    </script>
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "FAQPage",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "Apa itu Kasierin?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Kasierin adalah aplikasi kasir atau point of sale berbasis web untuk membantu UMKM mencatat transaksi penjualan serta mengelola produk, persediaan, pembelian, dan laporan usaha."
          }
        },
        {
          "@@type": "Question",
          "name": "Apakah Kasierin bisa digunakan melalui ponsel?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Kasierin dirancang sebagai aplikasi web responsif yang dapat dibuka melalui browser desktop maupun ponsel. Aplikasi juga menyediakan dukungan instalasi PWA pada perangkat yang kompatibel."
          }
        },
        {
          "@@type": "Question",
          "name": "Fitur apa saja yang tersedia di Kasierin?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Fitur Kasierin mencakup transaksi kasir, pengelolaan produk dan kategori, persediaan, pencatatan pembelian, laporan, ekspor data, serta pengaturan akses berdasarkan peran pengguna."
          }
        },
        {
          "@@type": "Question",
          "name": "Apakah Kasierin merupakan aplikasi berbasis web?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Ya. Kasierin berjalan melalui browser sehingga pengguna dapat mengakses workspace toko dari perangkat yang terhubung ke internet."
          }
        }
      ]
    }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
      :root{font-family:'DM Sans',sans-serif;color:#172b46;background:#f5f8fd;font-synthesis:none;text-rendering:optimizeLegibility}
      *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:#f5f8fd;color:#172b46}
      a{color:inherit}.wrap{width:min(1120px,calc(100% - 40px));margin:auto}
      header{height:78px;display:flex;align-items:center;justify-content:space-between;gap:20px}
      .logo{font:800 27px 'Plus Jakarta Sans',sans-serif;letter-spacing:-1.5px;text-decoration:none;color:#10294b}.logo span{color:#4778e8}
      nav{display:flex;align-items:center;gap:28px;color:#65758d;font-size:13px;font-weight:600}nav a{text-decoration:none}nav a:hover{color:#356ed8}
      .button{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:12px 19px;border-radius:9px;background:#356ed8;color:#fff;text-decoration:none;font-size:13px;font-weight:700;box-shadow:0 7px 18px #356ed826;transition:background .18s,transform .18s}
      .button:hover{background:#285bb8;transform:translateY(-1px)}.button.secondary{background:#fff;color:#284d82;border:1px solid #dce6f3;box-shadow:none}
      .hero{padding:92px 0 84px;background:radial-gradient(ellipse at 80% 25%,#dce9ff 0,transparent 42%),linear-gradient(180deg,#fff,#f5f8fd)}
      .hero-grid{display:grid;grid-template-columns:1.12fr .88fr;align-items:center;gap:60px}
      .eyebrow{display:inline-flex;align-items:center;gap:8px;padding:7px 11px;border:1px solid #dce7f7;border-radius:99px;background:#fff;color:#4773bd;font-size:10px;font-weight:800;letter-spacing:1.1px}
      .eyebrow:before{content:'';width:7px;height:7px;border-radius:50%;background:#4b83e8}
      h1,h2,h3{font-family:'Plus Jakarta Sans',sans-serif}h1{max-width:650px;margin:22px 0 17px;font-size:clamp(39px,5vw,59px);line-height:1.12;letter-spacing:-2.8px;color:#142b49}
      .hero p{max-width:590px;margin:0;color:#687991;font-size:16px;line-height:1.85}
      .actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}.note{margin-top:18px!important;font-size:11px!important;color:#8b9ab0!important}
      .preview{padding:17px;border:1px solid #dce6f3;border-radius:18px;background:#fff;box-shadow:0 25px 70px #17385f16;transform:rotate(1deg)}
      .preview-top{display:flex;justify-content:space-between;align-items:center;padding:5px 3px 15px;border-bottom:1px solid #edf1f7;font-size:11px;font-weight:700}
      .status{padding:5px 9px;border-radius:99px;background:#eaf6ef;color:#32845b;font-size:9px}
      .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:9px;margin:15px 0}.stat{padding:13px 10px;border:1px solid #edf1f7;border-radius:10px;background:#fbfcff}.stat small{display:block;color:#8290a4;font-size:9px}.stat strong{display:block;margin-top:6px;color:#1e385b;font:800 17px 'Plus Jakarta Sans',sans-serif}
      .chart{height:130px;padding:14px;border:1px solid #edf1f7;border-radius:10px;background:linear-gradient(180deg,#f8faff,#fff);display:flex;align-items:end;gap:9px}
      .bar{flex:1;border-radius:5px 5px 2px 2px;background:linear-gradient(180deg,#76a1ee,#356ed8)}.bar:nth-child(1){height:34%}.bar:nth-child(2){height:53%}.bar:nth-child(3){height:43%}.bar:nth-child(4){height:76%}.bar:nth-child(5){height:60%}.bar:nth-child(6){height:92%}.bar:nth-child(7){height:70%}
      .preview-foot{display:flex;justify-content:space-between;padding:13px 3px 2px;color:#8795a8;font-size:9px}
      section.content{padding:78px 0}.section-head{max-width:650px;margin:0 auto 36px;text-align:center}.section-head span{color:#4778d5;font-size:10px;font-weight:800;letter-spacing:1.7px}.section-head h2{margin:12px 0;font-size:31px;letter-spacing:-1.2px}.section-head p{margin:0;color:#7a899e;font-size:13px;line-height:1.8}
      .features{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}.feature{padding:24px;border:1px solid #e2eaf5;border-radius:13px;background:#fff}.icon{width:39px;height:39px;display:grid;place-items:center;border-radius:10px;background:#edf3ff;color:#356ed8;font-size:18px;font-weight:800}.feature h3{margin:17px 0 8px;font-size:15px}.feature p{margin:0;color:#7a899e;font-size:12px;line-height:1.8}
      .band{padding:45px;border-radius:17px;background:linear-gradient(120deg,#10294b,#1d477c);color:#fff;display:flex;justify-content:space-between;align-items:center;gap:24px}.band h2{margin:0 0 8px;font-size:24px}.band p{margin:0;color:#bfd0e7;font-size:12px;line-height:1.7}.band .button{background:#fff;color:#244f8c;box-shadow:none;white-space:nowrap}
      .details-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
      .detail{padding:25px;border:1px solid #e2eaf5;border-radius:13px;background:#fff}
      .detail h3{margin:0 0 10px;font-size:16px;color:#1b3557}
      .detail p,.detail li{color:#718198;font-size:13px;line-height:1.85}
      .detail p{margin:0}.detail ul{margin:12px 0 0;padding-left:19px}
      .steps{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;counter-reset:step}
      .step{padding:23px;border:1px solid #e2eaf5;border-radius:13px;background:#fff}
      .step:before{counter-increment:step;content:"0" counter(step);display:block;margin-bottom:15px;color:#4778d5;font:800 20px 'Plus Jakarta Sans',sans-serif}
      .step h3{margin:0 0 8px;font-size:15px}.step p{margin:0;color:#7a899e;font-size:12px;line-height:1.8}
      .faq-list{max-width:820px;margin:auto;display:grid;gap:12px}
      .faq-item{padding:20px 22px;border:1px solid #e2eaf5;border-radius:12px;background:#fff}
      .faq-item h3{margin:0 0 8px;font-size:14px}.faq-item p{margin:0;color:#718198;font-size:13px;line-height:1.8}
      .content-alt{background:#f0f5fc}
      footer{padding:28px 0;border-top:1px solid #e4ebf4;color:#8795a8;font-size:11px}.footer-inner{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap}
      @@media(max-width:800px){.hero{padding:58px 0}.hero-grid{grid-template-columns:1fr;gap:38px}.preview{max-width:530px;width:100%;margin:auto}.features{grid-template-columns:1fr 1fr}nav{gap:14px}.hero p{font-size:14px}.band{padding:30px;align-items:flex-start;flex-direction:column}}
      @@media(max-width:800px){.steps{grid-template-columns:1fr}.details-grid{grid-template-columns:1fr}}
      @@media(max-width:520px){.wrap{width:min(100% - 28px,1120px)}header{height:68px}nav a:not(.button){display:none}h1{font-size:39px;letter-spacing:-1.9px}.hero{padding:45px 0 55px}section.content{padding:57px 0}.features{grid-template-columns:1fr}.section-head h2{font-size:26px}.stats{gap:6px}.stat strong{font-size:14px}.band{padding:25px}.detail,.faq-item{padding:19px}}
      @@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*,*:before,*:after{transition:none!important}}
    </style>
</head>
<body>
<header class="wrap">
    <a class="logo" href="{{ route('home') }}">kasierin<span>.</span></a>
    <nav aria-label="Navigasi utama">
        <a href="#fitur">Fitur</a>
        <a href="#tentang">Tentang</a>
        <a class="button" href="{{ route('login') }}">Masuk <span aria-hidden="true">→</span></a>
    </nav>
</header>
<main>
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                <span class="eyebrow">POINT OF SALE UNTUK UMKM INDONESIA</span>
                <h1>Operasional toko lebih rapi, dalam satu tempat.</h1>
                <p>Kasierin adalah aplikasi kasir (POS) berbasis web untuk membantu usaha kecil dan menengah mengelola transaksi, produk, persediaan, pembelian, dan laporan tanpa berpindah-pindah aplikasi.</p>
                <div class="actions">
                    <a class="button" href="{{ route('login') }}">Buka Kasierin <span aria-hidden="true">→</span></a>
                    <a class="button secondary" href="https://github.com/Bagaas-ind/Kasierin" target="_blank" rel="noopener noreferrer">Lihat source code</a>
                </div>
                <p class="note">Berbasis web · Antarmuka responsif · Open source</p>
            </div>
            <div class="preview" aria-label="Ilustrasi ringkasan dashboard Kasierin">
                <div class="preview-top"><span>Ringkasan toko</span><span class="status">● Workspace</span></div>
                <div class="stats"><div class="stat"><small>Penjualan hari ini</small><strong>Rp 2,4 jt</strong></div><div class="stat"><small>Transaksi</small><strong>48</strong></div><div class="stat"><small>Produk</small><strong>126</strong></div></div>
                <div class="chart" aria-hidden="true"><i class="bar"></i><i class="bar"></i><i class="bar"></i><i class="bar"></i><i class="bar"></i><i class="bar"></i><i class="bar"></i></div>
                <div class="preview-foot"><span>Aktivitas penjualan</span><span>Ilustrasi tampilan</span></div>
            </div>
        </div>
    </section>
    <section class="content" id="fitur">
        <div class="wrap">
            <div class="section-head"><span>FITUR UTAMA</span><h2>Hal penting untuk operasional harian</h2><p>Fitur inti untuk membantu pemilik dan tim toko memantau aktivitas usaha dengan alur kerja yang lebih terstruktur.</p></div>
            <div class="features">
                <article class="feature"><div class="icon">▤</div><h3>Kasir dan penjualan</h3><p>Catat transaksi, kelola item penjualan, dan akses struk sesuai alur operasional toko.</p></article>
                <article class="feature"><div class="icon">▦</div><h3>Produk dan persediaan</h3><p>Kelola produk, kategori, harga, dan pantau stok agar data barang lebih tertata.</p></article>
                <article class="feature"><div class="icon">↗</div><h3>Laporan usaha</h3><p>Lihat ringkasan aktivitas dan ekspor laporan untuk membantu evaluasi operasional.</p></article>
                <article class="feature"><div class="icon">＋</div><h3>Pembelian dan pemasok</h3><p>Catat pembelian barang dan informasi pemasok dalam satu workspace toko.</p></article>
                <article class="feature"><div class="icon">♙</div><h3>Akses berbasis peran</h3><p>Pemisahan akses Owner, Admin, dan Kasir membantu membatasi tindakan sesuai tanggung jawab.</p></article>
                <article class="feature"><div class="icon">▣</div><h3>Akses lintas perangkat</h3><p>Gunakan aplikasi melalui browser desktop maupun ponsel dengan tampilan responsif dan dukungan instalasi PWA.</p></article>
            </div>
        </div>
    </section>
    <section class="content content-alt" aria-labelledby="alur-title">
        <div class="wrap">
            <div class="section-head"><span>ALUR PENGGUNAAN</span><h2 id="alur-title">Mulai dari pencatatan transaksi</h2><p>Kasierin menyatukan aktivitas dasar toko dalam satu workspace agar data operasional lebih mudah ditata.</p></div>
            <div class="steps">
                <article class="step"><h3>Siapkan katalog produk</h3><p>Masukkan nama produk, kategori, harga jual, dan informasi stok sebagai dasar pencatatan penjualan.</p></article>
                <article class="step"><h3>Catat penjualan</h3><p>Gunakan halaman kasir untuk memasukkan item transaksi dan menyimpan catatan penjualan toko.</p></article>
                <article class="step"><h3>Pantau operasional</h3><p>Periksa ringkasan, riwayat transaksi, persediaan, pembelian, dan laporan untuk membantu evaluasi usaha.</p></article>
            </div>
        </div>
    </section>
    <section class="content" aria-labelledby="manfaat-title">
        <div class="wrap">
            <div class="section-head"><span>UNTUK OPERASIONAL TOKO</span><h2 id="manfaat-title">Satu aplikasi untuk beberapa kebutuhan usaha</h2><p>Informasi operasional tersusun dalam modul yang saling mendukung, bukan tersebar di banyak catatan terpisah.</p></div>
            <div class="details-grid">
                <article class="detail"><h3>Untuk pemilik usaha</h3><p>Pemilik dapat meninjau ringkasan aktivitas toko, mengelola katalog, mencatat pembelian, melihat laporan, dan mengatur akses anggota tim sesuai peran.</p></article>
                <article class="detail"><h3>Untuk admin dan kasir</h3><p>Anggota tim menggunakan workspace sesuai hak aksesnya. Aktivitas kasir berfokus pada transaksi, sedangkan pengelolaan tertentu dibatasi untuk peran yang berwenang.</p></article>
                <article class="detail"><h3>Pengelolaan produk dan stok</h3><p>Data produk, kategori, harga, serta persediaan dikelola melalui modul yang tersedia agar pencatatan barang lebih konsisten.</p></article>
                <article class="detail"><h3>Laporan dan pencatatan</h3><p>Riwayat penjualan dan pembelian membantu pemilik meninjau aktivitas usaha. Data laporan juga dapat diekspor melalui fitur yang tersedia.</p></article>
            </div>
        </div>
    </section>
    <section class="content content-alt" aria-labelledby="faq-title">
        <div class="wrap">
            <div class="section-head"><span>PERTANYAAN UMUM</span><h2 id="faq-title">Pertanyaan tentang Kasierin</h2><p>Informasi singkat mengenai aplikasi kasir Kasierin dan cara mengaksesnya.</p></div>
            <div class="faq-list">
                <article class="faq-item"><h3>Apa itu Kasierin?</h3><p>Kasierin adalah aplikasi kasir atau point of sale (POS) berbasis web untuk membantu UMKM mencatat transaksi penjualan serta mengelola produk, persediaan, pembelian, dan laporan usaha.</p></article>
                <article class="faq-item"><h3>Apakah Kasierin bisa dibuka melalui ponsel?</h3><p>Ya. Antarmuka Kasierin dirancang responsif untuk browser desktop maupun ponsel. Dukungan instalasi PWA tersedia pada perangkat dan browser yang kompatibel.</p></article>
                <article class="faq-item"><h3>Siapa yang dapat menggunakan fitur pengelolaan toko?</h3><p>Kasierin menyediakan pembagian peran seperti Owner, Admin, dan Kasir. Akses terhadap tindakan tertentu mengikuti peran pengguna yang diberikan.</p></article>
                <article class="faq-item"><h3>Apakah Kasierin menyediakan laporan usaha?</h3><p>Kasierin memiliki modul laporan untuk meninjau aktivitas usaha dan menyediakan ekspor data pada fitur yang tersedia.</p></article>
                <article class="faq-item"><h3>Bagaimana cara mencoba Kasierin?</h3><p>Buka halaman masuk Kasierin untuk mengakses aplikasi. Ketersediaan akun dan pendaftaran mengikuti pengaturan layanan yang sedang berlaku.</p></article>
            </div>
        </div>
    </section>
    <section class="content" id="tentang" style="padding-top:0">
        <div class="wrap band">
            <div><h2>Kenali Kasierin lebih dekat</h2><p>Kasierin adalah aplikasi POS berbasis web yang dikembangkan menggunakan Laravel dan Livewire. Jelajahi aplikasi serta kode sumbernya untuk mengetahui pendekatan dan fitur yang tersedia.</p></div>
            <a class="button" href="https://github.com/Bagaas-ind/Kasierin" target="_blank" rel="noopener noreferrer">Jelajahi GitHub →</a>
        </div>
    </section>
</main>
<footer><div class="wrap footer-inner"><span>© {{ date('Y') }} Kasierin. Dibuat untuk operasional UMKM Indonesia.</span><span>Laravel · Livewire · Bootstrap</span></div></footer>
</body>
</html>
