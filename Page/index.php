<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PT. Seoul Nikko Indonesia — Distributor Material Las & Suku Cadang Industri</title>
<meta name="description" content="Distributor resmi NICHIA, KISWEL, Hyundai Welding, Harris dan Kennametal. Bahan las khusus, peralatan industri, dan suku cadang pembangkit listrik. Jakarta sejak 2007.">
<style>
/* ============================================================
   LANDING PAGE SEDERHANA — COMPANY PROFILE PT. SNI
   ------------------------------------------------------------
   Struktur halaman:
     1. Navbar      (logo + menu)
     2. Hero        (judul + ajakan / CTA)
     3. Brand       (daftar merek distribusi)
     4. Tentang     (profil singkat perusahaan)
     5. Layanan     (kartu produk/layanan)
     6. Keunggulan  (alasan memilih kami)
     7. Kontak      (alamat, telepon, email)
     8. Footer
   CSS polos tanpa framework agar mudah dipahami dan diubah.
   ============================================================ */

/* --- Warna & variabel global --- */
:root{
  --primary:#0A3A82;      /* warna utama (biru) */
  --primary-dark:#062a5e; /* warna tombol saat hover */
  --accent:#D8A64A;       /* warna aksen (emas) */
  --text:#1f2937;         /* warna teks utama */
  --text-soft:#5b6572;    /* warna teks sekunder */
  --bg-soft:#f4f7fb;      /* latar bagian abu muda */
  --border:#e3e8ef;       /* warna garis pemisah */
  --radius:14px;          /* sudut membulat kartu */
  --shadow:0 10px 30px rgba(10,58,130,.08);
}

*{margin:0;padding:0;box-sizing:border-box;}

html{scroll-behavior:smooth;}

body{
  font-family:"Segoe UI",Arial,Helvetica,sans-serif;
  color:var(--text);
  line-height:1.7;
}

a{text-decoration:none;color:inherit;}
img{max-width:100%;display:block;}

.container{max-width:1100px;margin:0 auto;padding:0 20px;}
section[id]{scroll-margin-top:80px;} /* agar judul tidak tertutup navbar saat di-klik menu */

/* ---------- 1. NAVBAR ---------- */
.navbar{
  position:sticky;top:0;z-index:10;
  background:#fff;
  border-bottom:1px solid var(--border);
}
.navbar .container{
  display:flex;align-items:center;justify-content:space-between;
  height:70px;
}
.logo{font-size:22px;font-weight:800;color:var(--primary);display:flex;align-items:center;}
.logo img{height:40px;width:auto;max-width:100%;display:block;object-fit:contain;}
.logo span{color:var(--accent);}
.nav-menu{display:flex;gap:24px;list-style:none;align-items:center;}
.nav-menu a{font-weight:600;color:var(--text);}
.nav-menu a:hover{color:var(--primary);}
.btn-cta{
  display:inline-block;background:var(--primary);color:#fff;
  padding:10px 20px;border-radius:8px;font-weight:600;
}
.btn-cta:hover{background:var(--primary-dark);}
.nav-toggle{display:none;background:none;border:1px solid var(--border);border-radius:8px;padding:6px 12px;font-size:18px;cursor:pointer;}

/* ---------- 2. HERO ---------- */
.hero{
  background:
    linear-gradient(135deg,rgba(10,58,130,.82),rgba(6,42,94,.88)),
    url('<?= BASE_URL ?>/Public/assets/images/hero-welding.jpg') center/cover no-repeat;
  color:#fff;text-align:center;padding:90px 20px;
}
.hero h1{font-size:clamp(28px,5vw,48px);line-height:1.25;margin-bottom:16px;}
.hero p{max-width:640px;margin:0 auto 30px;font-size:18px;color:#dbe4f5;}
.btn-hero{
  display:inline-block;padding:14px 28px;border-radius:8px;
  font-weight:700;margin:6px;
}
.btn-hero.filled{background:var(--accent);color:var(--primary);}
.btn-hero.filled:hover{filter:brightness(1.05);}
.btn-hero.outline{border:2px solid #fff;color:#fff;}
.btn-hero.outline:hover{background:#fff;color:var(--primary);}

/* ---------- 3. BRAND / DISTRIBUTOR (logo merek) ---------- */
.brands{background:#fff;padding:70px 0;border-top:2px solid var(--border);}
.brands .dist-title{text-align:center;margin-bottom:44px;}
.brands .dist-title h2{font-size:30px;color:var(--primary);margin-bottom:8px;}
.brands .dist-title p{color:var(--text-soft);max-width:560px;margin:0 auto;font-size:15px;}
.brands .dist-logos{display:grid;grid-template-columns:repeat(6,1fr);gap:20px;align-items:center;}
.brands .dist-logos img{
  height:60px;width:auto;max-width:170px;object-fit:contain;justify-self:center;
}

/* ---------- BAGIAN UMUM ---------- */
.section{padding:80px 0;}
.section .title{text-align:center;margin-bottom:48px;}
.section .title h2{font-size:32px;color:var(--primary);margin-bottom:8px;}
.section .title p{color:var(--text-soft);max-width:620px;margin:0 auto;}

/* ---------- 4. TENTANG ---------- */
.about{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center;}
.about-text h2{color:var(--primary);font-size:30px;margin-bottom:16px;}
.about-text p{margin-bottom:16px;color:var(--text-soft);}
.about-text strong{color:var(--text);}
.about-cards{display:grid;gap:16px;}
.about-card{
  background:var(--bg-soft);border-radius:var(--radius);padding:24px;
  border-left:4px solid var(--accent);
}
.about-card h3{color:var(--primary);margin-bottom:8px;}

/* ---------- 5. LAYANAN (kartu) ---------- */
.services{background:var(--bg-soft);}
.card-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
.card{
  background:#fff;border-radius:var(--radius);padding:28px;
  box-shadow:var(--shadow);border:1px solid var(--border);
}
.card .icon{
  width:52px;height:52px;border-radius:12px;background:var(--primary);
  color:#fff;display:flex;align-items:center;justify-content:center;
  font-size:24px;margin-bottom:16px;
}
.card h3{margin-bottom:10px;color:var(--primary);}
.card p{color:var(--text-soft);font-size:15px;}
.spec-title{font-size:18px;color:var(--primary);margin:40px 0 16px;display:flex;align-items:center;gap:10px;}
.spec-title::before{content:"";width:6px;height:20px;border-radius:3px;background:var(--accent);}
.spec-table{
  width:100%;border-collapse:collapse;background:#fff;border-radius:var(--radius);
  overflow:hidden;box-shadow:var(--shadow);border:1px solid var(--border);
}
.spec-table tr{border-bottom:1px solid var(--border);}
.spec-table tr:last-child{border-bottom:none;}
.spec-table td{padding:16px 22px;vertical-align:top;}
.spec-table td.label{font-weight:700;color:var(--primary);width:34%;white-space:nowrap;}
.spec-table td.desc{color:var(--text-soft);font-size:15px;}

/* ---------- 5b. POWER PLANT SOLUTIONS ---------- */
.powerplant{
  background:
    linear-gradient(135deg,rgba(10,58,130,.92),rgba(6,42,94,.95)),
    url('<?= BASE_URL ?>/Public/assets/images/hero-welding.jpg') center/cover no-repeat;
  color:#fff;
}
.powerplant .container{max-width:820px;text-align:center;}
.powerplant h2{font-size:32px;margin-bottom:16px;}
.powerplant p{font-size:17px;color:#dbe4f5;max-width:640px;margin:0 auto;}

/* ---------- 6. KEUNGGULAN ---------- */
.values{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;text-align:center;}
.values .item{padding:24px;}
.values .num{font-size:40px;font-weight:800;color:var(--accent);display:block;margin-bottom:8px;}
.values h3{margin-bottom:8px;}
.values p{color:var(--text-soft);font-size:15px;}

/* ---------- 7. KONTAK ---------- */
.contact{background:var(--primary);color:#fff;}
.contact .section-inner{display:grid;grid-template-columns:1.2fr 1fr;gap:40px;}
.contact h2{font-size:30px;margin-bottom:12px;}
.contact p{color:#cdd9ef;margin-bottom:24px;}
.contact-info{list-style:none;}
.contact-info li{padding:10px 0;border-bottom:1px solid rgba(255,255,255,.15);}
.contact-info strong{color:var(--accent);display:block;font-size:13px;text-transform:uppercase;letter-spacing:.5px;}
.contact-info a:hover{color:var(--accent);}
.address-link{display:inline-block;text-decoration:underline;text-underline-offset:3px;transition:color .2s;}
.address-link:hover{color:var(--accent);}
.wa-btn{
  display:inline-block;margin-top:24px;background:#25D366;color:#fff;
  padding:14px 26px;border-radius:8px;font-weight:700;
}
.wa-btn:hover{background:#1eb958;}
.text-minta-penawaran{color: #fefefe;}

/* ---------- 8. FOOTER ---------- */
footer{background:#06213f;color:#9fb0c8;text-align:center;padding:24px 0;font-size:14px;}

/* ---------- RESPONSIVE (layar kecil / HP) ---------- */
@media (max-width:760px){
  .nav-menu{
    display:none;position:absolute;top:70px;left:0;right:0;
    background:#fff;flex-direction:column;padding:16px 20px;
    border-bottom:1px solid var(--border);
  }
  .nav-menu.open{display:flex;}
  .nav-toggle{display:inline-block;}
  .about,.card-grid,.values,.contact .section-inner{grid-template-columns:1fr;}
    .brands .dist-logos{grid-template-columns:repeat(2,1fr);}
    .spec-table td{display:block;width:100%;padding:12px 16px;}
    .spec-table td.label{white-space:normal;}
}

/* ---------- PRODUCT ACCORDION ---------- */
.product-accordion {
    margin-bottom: 16px;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    background: #fff;
    box-shadow: var(--shadow);
}

.product-toggle {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border: none;
    background: #fff;
    color: var(--primary);
    font-size: 18px;
    font-weight: 700;
    text-align: left;
    cursor: pointer;
    transition: background .2s;
}

.product-toggle:hover,
.product-toggle.active {
    background: var(--bg-soft);
}

.product-toggle .arrow {
    transition: transform .3s ease;
}

.product-toggle.active .arrow {
    transform: rotate(180deg);
}

.product-content {
    display: none;
    padding: 0 20px 20px;
}

.product-content.show {
    display: block;
}

.product-description {
    color: var(--text-soft);
    font-size: 14px;
    margin: -5px 0 12px;
}

/* //contact section */
.contact .section-inner {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 35px;
    align-items: stretch;
}

.company-contact {
    padding: 25px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 14px;
    background: rgba(255,255,255,.06);
}

.sales-section,
.company-contact {
    min-width: 0;
    height: 100%;
}

@media (max-width: 760px) {
    .contact .section-inner {
        grid-template-columns: 1fr;
        gap: 35px;
    }
}

/* ---------- SALES TABLE ---------- */
.sales-list {
    margin-top: 15px;
    overflow-x: auto;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 10px;
}

.sales-table {
    width: 100%;
    border-collapse: collapse;
    color: #fff;
    font-size: 14px;
}

.sales-table th {
    background: rgba(255,255,255,.12);
    color: var(--accent);
    text-align: left;
    padding: 14px 18px;
}

.sales-table td {
    padding: 14px 18px;
    border-top: 1px solid rgba(255,255,255,.15);
}

.sales-table td:first-child {
    font-weight: 600;
}

.sales-table th:last-child,
.sales-table td:last-child {
    text-align: center;
    width: 35%;
}

.sales-table tbody tr:hover {
    background: rgba(255,255,255,.1);
}

/* WHATSAPP BUTTON */
.sales-wa {
    display: inline-block;
    background: #25D366;
    color: #fff;
    padding: 7px 13px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.sales-wa:hover {
    background: #1eb958;
    color: #fff;
}

/* RESPONSIVE SALES TABLE */
@media (max-width: 480px) {
    .sales-table {
        font-size: 12px;
    }

    .sales-table th,
    .sales-table td {
        padding: 12px 10px;
    }
}
</style>
</head>
<body>

<!-- ========== 1. NAVBAR ========== -->
<nav class="navbar">
  <div class="container">
    <!-- Ganti teks ini dengan <img src="logo.png"> bila sudah punya file logo -->
    <a href="#" class="logo"><img src="<?= BASE_URL ?>/Public/assets/images/sni.jpg" alt="PT. Seoul Nikko Indonesia" /></a>
    <button class="nav-toggle" id="nav-toggle" aria-label="Buka menu">&#9776;</button>
    <ul class="nav-menu" id="nav-menu">
      <li><a href="#tentang">About us</a></li>
      <li><a href="#layanan">Product</a></li>
      <!-- <li><a href="#powerplant">Power Plants</a></li> -->
      <!-- <li><a href="#keunggulan">Superiority</a></li> -->
      <li><a href="#kontak">Contact</a></li>
      <li><a href="#kontak" class="btn-cta"><p class="text-minta-penawaran">Request Quote</p></a></li>
    </ul>
  </div>
</nav>

<!-- ========== 2. HERO (judul utama) ========== -->
<header class="hero">
  <h1>Ultimate Welding Materials <br> for Special Applications</h1>
  <p>Special welding consumables, industrial tools, and power plant parts for factories, shipyards, and industrial projects across Indonesia. Based at LTC Glodok, Jakarta, since 2007.</p>
  <a href="https://wa.me/62XXXXXXXXXX" class="btn-hero filled">Chat WhatsApp</a>
  <a href="#layanan" class="btn-hero outline">View Products</a>
</header>

<!-- ========== 4. TENTANG (profil singkat) ========== -->
<section class="section" id="tentang">
  <div class="container about">
    <div class="about-text">
      <h2>About Us</h2>
      <p><strong>To be Indonesia's most trusted partner for welding materials and industrial parts.</strong></p>
    </div>
    <div class="about-cards">
          <div class="about-card">
            <h3>The right material</h3>
            <p>We don't just sell products. We recommend the material that fits your application and working conditions.</p>
          </div>
          <div class="about-card">
            <h3>Fast, reliable supply</h3>
            <p>Quick quotations and delivery dates we keep, because plant downtime is expensive.</p>
          </div>
          <div class="about-card">
            <h3>Long-term partnership</h3>
            <p>From small workshops to national projects, we aim to grow together with Indonesian industry.</p>
          </div>
        </div>
    </div>
  </div>
</section>

<!-- ========== 5. LAYANAN (kartu produk) ========== -->
<section class="section services" id="layanan">
  <div class="container">
    <div class="title">
      <h2>Products</h2>
      <p>From mild steel electrodes to nickel and titanium alloys, plus the tools and supporting materials your workshop or site needs.</p>
    </div>

    <div class="product-accordion">

        <!-- WELDING CONSUMABLE -->
        <button class="product-toggle" type="button">
            <span>Welding Consumable</span>
            <span class="arrow">&#9660;</span>
        </button>

        <div class="product-content">
            <table class="spec-table">
                <tr>
                    <td class="label">Mild &amp; High-Tensile Steel</td>
                    <td class="desc">Including low-alloy steel for structures and pressure vessels.</td>
                </tr>
                <tr>
                    <td class="label">Stainless Steel</td>
                    <td class="desc">Stainless, duplex, and super duplex.</td>
                </tr>
                <tr>
                    <td class="label">Hard Surfacing</td>
                    <td class="desc">Wear-resistant overlays for parts &amp; moulding.</td>
                </tr>
                <tr>
                    <td class="label">Heat-Resistant Steel</td>
                    <td class="desc">For boilers, steam piping, and high temperatures.</td>
                </tr>
                <tr>
                    <td class="label">Cast Iron</td>
                    <td class="desc">Repair of cast iron components.</td>
                </tr>
                <tr>
                    <td class="label">Non-Ferrous Metals</td>
                    <td class="desc">Nickel, copper, aluminium, and titanium.</td>
                </tr>
                <tr>
                    <td class="label">Brazing &amp; Thermal Spray</td>
                    <td class="desc">Including wire for micro laser welding.</td>
                </tr>
            </table>
        </div>

    </div>
    <div class="product-accordion">
        <!-- TOOLS & MATERIALS -->
        <button class="product-toggle" type="button">
            <span>Tools &amp; Materials</span>
            <span class="arrow">&#9660;</span>
        </button>

        <div class="product-content">
            <table class="spec-table">
                <tr>
                    <td class="label" colspan="2">Welding Accessories &amp; Machines</td>
                </tr>
                <tr>
                    <td class="label">Machines &amp; Tools</td>
                    <td class="desc">Compressors, generators, hand tools.</td>
                </tr>
                <tr>
                    <td class="label" colspan="2">Measuring Tools</td>
                </tr>
                <tr>
                    <td class="label">Industrial Safety</td>
                    <td class="desc">Fire-fighting and safety equipment.</td>
                </tr>
                <tr>
                    <td class="label">Steel Materials</td>
                    <td class="desc">Steel plate, H-beam, scaffolding.</td>
                </tr>
                <tr>
                    <td class="label" colspan="2">Lifting &amp; Handling Equipment</td>
                </tr>
            </table>
        </div>
    </div>

<!-- POWER PLANT SOLUTIONS -->
<div class="product-accordion">

    <button class="product-toggle" type="button">
        <span>Power Plant Solutions</span>
        <span class="arrow">&#9660;</span>
    </button>

    <div class="product-content">

        <!-- Coal Mill / Pulverizer Parts -->
        <h3 class="spec-title">Coal Mill / Pulverizer Parts</h3>
        <p class="product-description">
            New wear parts, plus hardfacing of worn parts for longer service life.
        </p>

        <table class="spec-table">
            <tr>
                <td class="label">Roll Tire</td>
                <td class="desc">Grinding roller for coal; supplied new or re-hardfaced.</td>
            </tr>
            <tr>
                <td class="label">Table Liner</td>
                <td class="desc">Liner for the grinding table where the rolls crush the coal.</td>
            </tr>
            <tr>
                <td class="label">Throat Ring</td>
                <td class="desc">Directs primary air flow around the grinding table.</td>
            </tr>
            <tr>
                <td class="label">Dynamic Classifier</td>
                <td class="desc">Separates pulverized coal by fineness before it goes to the burners.</td>
            </tr>
            <tr>
                <td class="label">Grinding Segment</td>
                <td class="desc">Cast and machined grinding segments, ready to install.</td>
            </tr>
            <tr>
                <td class="label">Hardfaced Liner</td>
                <td class="desc">Hardfaced liners for fast-wearing areas.</td>
            </tr>
            <tr>
                <td class="label">Joint Assembly</td>
                <td class="desc">Mill tie rod and joint assemblies, dimension-checked before delivery.</td>
            </tr>
        </table>

        <!-- Boiler Burner Parts -->
        <h3 class="spec-title">Boiler Burner Parts</h3>
        <p class="product-description">
            Heat- and wear-resistant steel castings, machined and assembled,
            made to drawing or sample.
        </p>

        <table class="spec-table">
            <tr>
                <td class="label">PC Concentrator</td>
                <td class="desc">Concentrates the pulverized-coal stream at the burner tip.</td>
            </tr>
            <tr>
                <td class="label">Flame Stabilizing Ring</td>
                <td class="desc">Keeps the flame stable at the burner mouth.</td>
            </tr>
            <tr>
                <td class="label">Venturi</td>
                <td class="desc">Evens out the flow of the air and coal mixture.</td>
            </tr>
            <tr>
                <td class="label">Primary Elbow</td>
                <td class="desc">Primary air pipe elbow, resistant to wear from coal flow.</td>
            </tr>
            <tr>
                <td class="label">Wearing Plate</td>
                <td class="desc">Replaceable plates at the burner's heaviest wear points.</td>
            </tr>
            <tr>
                <td class="label">Rod Protector</td>
                <td class="desc">Protective sleeves that shield burner rods from heat and abrasion.</td>
            </tr>
        </table>

        <!-- Valves -->
        <h3 class="spec-title">Valves</h3>
        <p class="product-description">
            Equivalent replacements by tag, size, pressure class and material:
            ASME Class 150–4500, A105, A182 F22/F91/F92 and stainless steel.
        </p>

        <table class="spec-table">
            <tr>
                <td class="label">Gate Valve</td>
                <td class="desc">Full open/close service on high-pressure steam and feedwater lines.</td>
            </tr>
            <tr>
                <td class="label">Globe Valve</td>
                <td class="desc">Flow regulation on steam, boiler drain and vent lines.</td>
            </tr>
            <tr>
                <td class="label">Check Valve</td>
                <td class="desc">Prevents backflow in water and steam systems.</td>
            </tr>
            <tr>
                <td class="label">Ball &amp; Butterfly Valve</td>
                <td class="desc">For cooling water and auxiliary lines; metal-seated ball valves for severe service.</td>
            </tr>
        </table>

        <!-- Wear & Corrosion Protection -->
        <h3 class="spec-title">Wear &amp; Corrosion Protection</h3>
        <p class="product-description">
            Overlays and coatings that extend the life of high-wear power plant components.
        </p>

        <table class="spec-table">
            <tr>
                <td class="label">Hardfacing Plate</td>
                <td class="desc">Steel plate with chromium carbide overlay for high-abrasion areas.</td>
            </tr>
            <tr>
                <td class="label">Overlay Pipe</td>
                <td class="desc">Hardfaced pipe for coal and ash transport lines.</td>
            </tr>
            <tr>
                <td class="label">Ceramic Lining</td>
                <td class="desc">Wear and impact protection for chutes, elbows and ducts.</td>
            </tr>
            <tr>
                <td class="label">Thermal Spray Coating</td>
                <td class="desc">Anti-oxidation and anti-corrosion coating for boiler tubes.</td>
            </tr>
        </table>

    </div>
</div>


  </div>
</section>


<!-- ========== 6. KEUNGGULAN (alasan memilih) ========== -->
<!-- <section class="section" id="keunggulan">
  <div class="container">
    <div class="title">
      <h2>Kenapa Memilih Kami?</h2>
      <p>Tiga alasan pelanggan mempercayakan kebutuhan materialnya kepada kami.</p>
    </div>
    <div class="values">
      <div class="item">
        <span class="num">01</span>
        <h3>Material yang Tepat</h3>
        <p>Kami merekomendasikan material sesuai aplikasi dan kondisi kerja Anda — bukan sekadar menjual.</p>
      </div>
      <div class="item">
        <span class="num">02</span>
        <h3>Pasokan Cepat &amp; Pasti</h3>
        <p>Penawaran cepat dan jadwal pengiriman yang ditepati, karena waktu henti pabrik sangat mahal.</p>
      </div>
      <div class="item">
        <span class="num">03</span>
        <h3>Kemitraan Jangka Panjang</h3>
        <p>Dari bengkel kecil sampai proyek nasional, kami ingin tumbuh bersama industri Indonesia.</p>
      </div>
    </div>
  </div>
</section> -->

<!-- ========== 7. KONTAK ========== -->

<section class="section contact" id="kontak">
    <div class="container section-inner">
        <!-- KOLOM KIRI: SALES -->
        <div class="sales-section">
            <!-- <h2>Butuh Penawaran?</h2>
            <p>
                Kirim daftar kebutuhan, nomor part, atau gambar teknis Anda.
                Tim kami akan segera membalas dengan penawaran harga.
            </p> -->

            <div class="sales-contact">
                <h3>Contact Our Sales Team</h3>
                <p>Please select a sales representative.</p>
                
              <div class="sales-list">

                  <table class="sales-table">
                      <thead>
                          <tr>
                              <th>Sales Name</th>
                              <th>Division</th>
                              <th>Contact</th>
                          </tr>
                      </thead>

                      <tbody>
                          <tr>
                              <td>Nama Sales 1</td>
                              <td>Division 1</td>
                              <td>
                                  <a href="https://wa.me/6281234567890"
                                    target="_blank" rel="noopener"
                                    class="sales-wa">
                                      <span>WhatsApp ↗</span>
                                  </a>
                              </td>
                          </tr>

                          <tr>
                              <td>Nama Sales 2</td>
                              <td>Division 2</td>
                              <td>
                                  <a href="https://wa.me/6281234567891"
                                    target="_blank" rel="noopener"
                                    class="sales-wa">
                                      <span>WhatsApp ↗</span>
                                  </a>
                              </td>
                          </tr>

                          <tr>
                              <td>Nama Sales 3</td>
                              <td>Division 3</td>
                              <td>
                                  <a href="https://wa.me/6281234567892"
                                    target="_blank" rel="noopener"
                                    class="sales-wa">
                                      <span>WhatsApp ↗</span>
                                  </a>
                              </td>
                          </tr>

                          <tr>
                              <td>Nama Sales 4</td>
                              <td>Division 4</td>
                              <td>
                                  <a href="https://wa.me/6281234567893"
                                    target="_blank" rel="noopener"
                                    class="sales-wa">
                                      <span>WhatsApp ↗</span>
                                  </a>
                              </td>
                          </tr>

                          <tr>
                              <td>Nama Sales 5</td>
                              <td>Division 5</td>
                              <td>
                                  <a href="https://wa.me/6281234567894"
                                    target="_blank" rel="noopener"
                                    class="sales-wa">
                                      <span>WhatsApp ↗</span>
                                  </a>
                              </td>
                          </tr>
                      </tbody>
                  </table>
              </div>
            </div>
        </div>

        <!-- KOLOM KANAN: INFORMASI PERUSAHAAN -->
        <div class="company-contact">
            <h2>Our Office</h2>
            <p>Contact information PT. Seoul Nikko Indonesia.</p>

            <ul class="contact-info">
                <li>
                    <strong>Address</strong>
                    <a href="https://www.google.com/maps/search/?api=1&query=Lindeteves%20Trade%20Center%20Glodok%2C%20Jl.%20Hayam%20Wuruk%20No.%20127%2C%20Jakarta%20Barat"
                       target="_blank" rel="noopener"
                       class="address-link"
                       title="Buka di Google Maps">
                        Lindeteves Trade Center (LTC) Glodok, Jl. Hayam Wuruk No. 127 Blok RA70 & Blok C10 No. 30, Jakarta Barat, DKI Jakarta. ↗
                    </a>
                </li>

                <li>
                    <strong>Phone</strong>
                    <a href="tel:+622126071148">021 2607 1148</a> /
                    <a href="tel:+622126071158">021 2607 1158</a>
                </li>
                <li>
                    <strong>Email</strong>
                    <a href="mailto:adm@seoulnikko.com">
                        adm@seoulnikko.com
                    </a>
                </li>
            </ul>
        </div>

    </div>
</section>


<!-- ========== 8. DISTRIBUTOR (logo merek) ========== -->
<section class="brands" id="distributor">
  <div class="container">
    <div class="dist-title">
      <h2>Official Distributor</h2>
    </div>
    <div class="dist-logos">
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/nicia.png" alt="NICHIA" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/nikeial.png" alt="Nikkei Aluminium" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/kiswel.png" alt="KISWEL" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/hyundai.png" alt="Hyundai Welding" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/harris.png" alt="Harris" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/kenna_metal.jpeg" alt="Kenna Metal" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/elektrosa.png" alt="Elektrosa" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/jpn.png" alt="JPN" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/kobelco.png" alt="Kobelco" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/oxford.png" alt="Oxford" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/sorex.png" alt="Sorex" />
      <img src="<?= BASE_URL ?>/Public/assets/images/distributor/yunchang.png" alt="Yunchang" />
    </div>
  </div>
</section>

<!-- ========== 9. FOOTER ========== -->
<footer>
  <p>&copy; 2026 PT. Seoul Nikko Indonesia — Jakarta, Indonesia</p>
</footer>

<!-- JS kecil: hanya untuk menu di layar HP -->
<script>
  var toggle = document.getElementById('nav-toggle');
  var menu = document.getElementById('nav-menu');
  toggle.addEventListener('click', function () {
    menu.classList.toggle('open');
  });

  // Product Accordion
  var productToggles = document.querySelectorAll('.product-toggle');
  productToggles.forEach(function(button) {

      button.addEventListener('click', function() {

          var content = this.nextElementSibling;

          // Toggle hanya elemen yang diklik
          this.classList.toggle('active');
          content.classList.toggle('show');

      });

  });
</script>
</body>
</html>