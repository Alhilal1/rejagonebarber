<?php
// ======================
// Handler PHP (tidak mengubah HTML di bawah)
// ======================
// Catatan: blok ini aman—tidak menghasilkan output apa pun.
// Kalau nanti kamu menambahkan form (POST), tinggal pakai handler ini.
// Sekarang dia hanya contoh minimal: simpan booking & redirect ke WhatsApp bila ada POST.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // KONFIG DATABASE (sesuaikan)
    $dbHost = "localhost";
    $dbUser = "root";
    $dbPass = "";
    $dbName = "rejagone";

    // Koneksi
    $conn = @new mysqli("localhost", "root", "Asmoking123", "rejagone");
    if ($conn->connect_error) {
        // Jangan ganggu tampilan HTML: cukup stop kalau ada POST yang gagal
        http_response_code(500);
        exit("Koneksi DB gagal: " . $conn->connect_error);
    }

    // Ambil data POST (gunakan nama field sesuai form kamu nanti)
    $name    = $_POST['name']    ?? '';
    $wa      = $_POST['wa']      ?? '';
    $service = $_POST['service'] ?? '';
    $date    = $_POST['date']    ?? '';
    $time    = $_POST['time']    ?? '';
    $note    = $_POST['note']    ?? '';

    // Simpan ke DB (opsional—boleh kamu hapus kalau belum perlu)
    // Pastikan sudah punya tabel:
    // CREATE DATABASE rejagone;
    // USE rejagone;
    // CREATE TABLE bookings (
    //   id INT AUTO_INCREMENT PRIMARY KEY,
    //   name VARCHAR(100), wa VARCHAR(20), service VARCHAR(100),
    //   date DATE, time TIME, note TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    // );
    $stmt = $conn->prepare("INSERT INTO bookings (name, wa, service, date, time, note) VALUES (?,?,?,?,?,?)");
    if ($stmt) {
        $stmt->bind_param("ssssss", $name, $wa, $service, $date, $time, $note);
        $stmt->execute();
        $stmt->close();
    }

    // Redirect ke WhatsApp (ubah nomor di bawah)
    $targetNumber = "62895605878274";
    $msg = "Halo Rejagone,%0ASaya mau booking:%0A"
         . "Nama: $name%0A"
         . "WA: $wa%0A"
         . "Layanan: $service%0A"
         . "Tanggal: $date%0A"
         . "Jam: $time%0A"
         . "Catatan: $note";

    $conn->close();
    header("Location: https://wa.me/$targetNumber?text=$msg");
    exit;
}
// ======================
// Akhir handler PHP
// ======================
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Rejagone Barbershop</title>
    <style>
        :root {
            --bg: #fafafa;
            --fg: #111827;
            --muted: #6b7280;
            --card: #ffffff;
            --line: #e5e7eb;
            --brand: #2563eb;
            --brand-2: #111827;
            --accent: #0ea5e9;
            --gold: #f59e0b;
            --dark: #1f1f1f;
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
            background: var(--bg);
            color: var(--fg)
        }

        a {
            color: inherit;
            text-decoration: none
        }

        .container {
            max-width: 1120px;
            margin: auto;
            padding: 0 16px
        }

        .bar {
            background: var(--brand);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            padding: 10px 12px
        }

        header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(255, 255, 255, .9);
            backdrop-filter: saturate(180%) blur(8px);
            border-bottom: 1px solid var(--line)
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 24px;
            margin-left: auto
        }

        .menu {
            display: flex;
            gap: 24px
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            padding: 10px 16px;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer
        }

        .btn-primary {
            background: var(--brand);
            color: #fff
        }

        .btn-ghost {
            border-color: #d1d5db;
            background: #fff
        }

        .booking .btn {
            margin-left: 12px
        }

        .booking .btn-ghost {
            padding: 6px 18px;
            margin: 4px 0;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            font-weight: 600;
            transition: all .2s
        }

        .booking .btn-ghost:hover {
            border-color: var(--brand);
            color: var(--brand);
            box-shadow: 0 2px 6px rgba(37, 99, 235, .2)
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .logo span {
            font-weight: 700;
            letter-spacing: -.01em
        }

        .hero {
            background: linear-gradient(140deg, #f5f5f5, #fff 40%, #dbeafe 90%)
        }

        .grid {
            display: grid;
            gap: 24px
        }

        .hero-wrap {
            padding: 64px 0
        }

        .h1 {
            font-size: clamp(32px, 4vw, 52px);
            line-height: 1.05;
            margin: 10px 0 0;
            font-weight: 900
        }

        .h1 .brand {
            color: var(--brand)
        }

        p.lead {
            color: #374151;
            margin: 14px 0 0;
            max-width: 48ch
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .04)
        }

        .hero-card {
            padding: 20px
        }

        .hero-art {
            aspect-ratio: 4/3;
            border-radius: 18px;
            background: conic-gradient(at 20% 20%, #f3f4f6, #f3f4f6, #f3f4f6);
            display: flex;
            align-items: center;
            justify-content: center
        }

        .section {
            padding: 72px 0;
            border-top: 1px solid var(--line);
            background: #fff
        }

        .section.alt {
            background: var(--bg)
        }

        .section h2 {
            font-size: clamp(22px, 2.6vw, 32px);
            margin: 0 0 8px
        }

        .muted {
            color: var(--muted)
        }

        .pricing-showcase {
            display: grid;
            gap: 32px;
            align-items: center;
            grid-template-columns: 1fr auto 1fr;
            /* kiri | ikon | kanan */
            margin: 40px 0;
            margin-left: -80px;
            /* geser semua lebih ke kiri */
        }


        .rate-card h3 {
            font-size: 20px;
            font-weight: 700;
            margin: 0 0 4px
        }

        .rate-card p {
            color: var(--muted);
            font-size: 14px;
            margin: 0 0 6px
        }

        .rate-card .price {
            color: var(--gold);
            font-weight: 700;
            font-size: 16px
        }

        .center-icons {
            display: grid;
            grid-template-columns: repeat(2, 150px);
            /* perbesar ikon */
            gap: 28px;
            /* jarak antar ikon */
            justify-content: center;
            align-items: center;
        }

        .center-icons img {
            width: 150px;
            /* perbesar */
            height: 150px;
            /* perbesar */
            object-fit: contain;
            padding: 18px;
            border-radius: 8px;
            display: block;
        }

        .book-now {
            display: inline-block;
            margin: 12px auto 0;
            background: var(--brand);
            color: #fff;
            font-weight: 800;
            padding: 14px 32px;
            border-radius: 10px;
            text-align: center
        }

        .book-now:hover {
            background: #1d4ed8
        }

        .gallery {
            grid-template-columns: repeat(6, 1fr)
        }

        .tile {
            aspect-ratio: 1/1;
            border-radius: 14px;
            border: 1px solid var(--line);
            background: radial-gradient(circle at 30% 30%, #e5e7eb, #fff);
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        footer {
            border-top: 1px solid var(--line);
            background: var(--bg)
        }

        /* RATAKAN TEKS KOLOM KIRI KE KANAN (desktop & mobile) */
        .rate-card.left {
            text-align: right;
        }

        /* opsional: pastikan subteks ikut rata kanan */
        .rate-card.left h3,
        .rate-card.left p,
        .rate-card.left .price {
            text-align: right;
        }

        .wa-float {
            position: fixed;
            right: 16px;
            bottom: 16px;
            border-radius: 999px;
            background: var(--accent);
            color: #fff;
            font-weight: 800;
            padding: 12px 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 12px 34px rgba(14, 165, 233, .45)
        }

        @media (min-width:980px) {
            .grid.cols-2 {
                grid-template-columns: 1.1fr 1fr
            }
        }

        @media (max-width:880px) {
            .gallery {
                grid-template-columns: repeat(3, 1fr)
            }

            .pricing-showcase {
                display: grid;
                gap: 32px;
                align-items: center;
                grid-template-columns: 1fr auto 1fr;
                /* kiri | ikon | kanan */
                margin: 40px 0;
                margin-left: -80px;
                /* geser semua lebih ke kiri */
            }

            .center-icons {
                grid-template-columns: repeat(2, 72px)
            }

            .center-icons img {
                width: 72px;
                height: 72px;
                padding: 12px;
                margin: 8px auto
            }

            .rate-card.left {
                text-align: right;
                /* teks rata kanan */
                padding-right: 0;
                /* hilangin padding ekstra kanan */
            }

        }
    </style>
</head>

<body>
    <div class="bar">✂️ Promo Grand Opening: Potong + Cuci hanya <strong>Rp35.000</strong> minggu ini!</div>

    <!-- Header -->
    <header>
        <div class="container nav">
            <a href="#home" class="logo">
                <img src="logo-rejagone.jpg" alt="Rejagone Logo" style="height:40px" />
                <span>Rejagone</span>
            </a>
            <div class="nav-right">
                <nav class="menu">
                    <a href="#services">Layanan</a>
                    <a href="#pricing">Harga</a>
                    <a href="#gallery">Galeri</a>
                    <a href="#contact">Kontak</a>
                </nav>
                <nav class="booking">
                    <a id="bookTop" class="btn btn-ghost">Booking WhatsApp</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero (TIDAK diubah) -->
    <main id="home" class="hero">
        <div class="container hero-wrap grid cols-2">
            <div>
                <h1 class="h1">Potongan Rapi, Gaya Pasti. <span class="brand">Rejagone Barbershop</span></h1>
                <p class="lead">Barbershop modern dengan sentuhan klasik. Nikmati pengalaman cukur yang nyaman,
                    higienis, dan profesional oleh barber berpengalaman.</p>
                <div style="display:flex;gap:12px;margin-top:18px">
                    <a href="#pricing" class="btn btn-primary">Lihat Paket & Harga</a>
                </div>
            </div>

            <div class="card hero-card">
                <div class="hero-art">
                    <video src="rejagone.mp4" controls autoplay muted loop
                        style="width:100%;height:100%;object-fit:cover;"></video>
                </div>
                <h3>Rejagone Signature Cut</h3>
                <p class="muted">Blend rapi, neck shave bersih, styling sesuai bentuk wajah.</p>
                <div style="display:flex;justify-content:space-between;margin-top:12px">
                    <span style="font-size:26px;font-weight:900">Rp35.000</span>
                    <a id="bookCard" class="btn btn-primary">Pesan</a>
                </div>
            </div>
        </div>
    </main>

    <!-- PRICING -->
    <section id="pricing" class="section alt">
        <div class="container">
            <h2>Paket & Harga</h2>

            <!-- Baris 1 -->
            <div class="pricing-showcase">
                <!-- teks kiri -->
                <div class="rate-card left">
                    <h3>Men's Haircut</h3>
                    <p>Usia 16+<br>Neck shave, ear & eyebrow trim</p>
                    <div class="price">50K</div>
                </div>

                <!-- ikon tengah -->
                <div class="center-icons">
                    <img src="gunting1.png" alt="Ikon 1">
                    <img src="gunting2.png" alt="Ikon 2">
                </div>

                <!-- teks kanan -->
                <div class="rate-card">
                    <h3>Boy's & Senior's Haircut</h3>
                    <p>Usia ≤15 & ≥60<br>Neck shave & eyebrow trim</p>
                    <div class="price">40K</div>
                </div>
            </div>

            <!-- Baris 2 -->
            <div class="pricing-showcase">
                <div class="rate-card left">
                    <h3>CUKUR JEMBUT</h3>
                    <p>ENAK POKOKNYA GAN SPESIAL</p>
                    <div class="price">25KK</div>
                </div>

                <div class="center-icons">
                    <img src="gunting3.png" alt="Ikon 3">
                    <img src="gunting4.png" alt="Ikon 4">
                </div>

                <div class="rate-card">
                    <h3>Men's Haircut & Shave</h3>
                    <p>Haircut + beard trim with razor outline</p>
                    <div class="price">70K</div>
                </div>
            </div>


            <!-- Book Now biru (link WA) -->
            <div style="text-align:center;margin-top:32px;">
                <a id="bookNow" class="book-now" target="_blank" rel="noopener">BOOK NOW</a>
            </div>
        </div>
    </section>

    <!-- Booking Form (tempelkan setelah #pricing atau sebelum footer) -->
    <section id="booking" class="section">
        <div class="container">
            <h2>Booking Online</h2>
            <p class="muted">Isi data di bawah, lalu kamu akan diarahkan ke WhatsApp kami untuk konfirmasi.</p>

            <form action="" method="post" style="max-width:680px;display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <input name="name" placeholder="Nama" required
                    style="grid-column:1/3;padding:10px 12px;border:1px solid #d1d5db;border-radius:12px;outline:none">
                <input name="wa" placeholder="WhatsApp (628xxxxxxxxxx)" required
                    style="grid-column:1/3;padding:10px 12px;border:1px solid #d1d5db;border-radius:12px;outline:none">

                <select name="service" required
                    style="grid-column:1/3;padding:10px 12px;border:1px solid #d1d5db;border-radius:12px;outline:none;background:#fff">
                    <option value="">Pilih Layanan</option>
                    <option value="Men's Haircut">Men's Haircut - 50K</option>
                    <option value="Boy's & Senior's Haircut">Boy's & Senior's Haircut - 40K</option>
                    <option value="Face Shave">Face Shave - 25K</option>
                    <option value="Men's Haircut & Shave">Men's Haircut & Shave - 70K</option>
                </select>

                <input type="date" name="date" required
                    style="padding:10px 12px;border:1px solid #d1d5db;border-radius:12px;outline:none">
                <input type="time" name="time" required
                    style="padding:10px 12px;border:1px solid #d1d5db;border-radius:12px;outline:none">

                <input name="note" placeholder="Catatan (opsional)"
                    style="grid-column:1/3;padding:10px 12px;border:1px solid #d1d5db;border-radius:12px;outline:none">

                <button class="btn btn-primary" style="grid-column:1/3">Kirim Booking</button>
            </form>
        </div>
    </section>


    <!-- Gallery -->
    <section id="gallery" class="section">
        <div class="container">
            <h2>Galeri Hasil</h2>
            <div class="grid gallery" style="gap:12px;margin-top:16px">
                <img src="reza1.jpg" alt="Hasil cukur 1" class="tile">
                <div class="tile"></div>
                <div class="tile"></div>
                <div class="tile"></div>
                <div class="tile"></div>
                <div class="tile"></div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="section">
        <div class="container">
            <h2>Kontak & Lokasi</h2>
            <p class="muted">Silakan hubungi kami untuk booking.</p>
            <ul>
                <li>WhatsApp: <a id="waNumber">+62 812-3456-7890</a></li>
                <li>Instagram: @rejagone.barber</li>
                <li>Alamat: JL. Barbershop No. 1, Malang</li>
            </ul>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container" style="padding:26px 0;display:flex;justify-content:space-between">
            <div style="display:flex;align-items:center;gap:10px">
                <img src="logo-rejagone.jpg" alt="Rejagone Logo" style="height:28px" />
                <strong>Rejagone</strong>
            </div>
            <small class="muted">© <span id="year"></span> Rejagone Barbershop. All rights reserved.</small>
        </div>
    </footer>

    <a id="waFloat" class="wa-float">💬 Chat WhatsApp</a>

    <script>
        const WA_NUMBER = '62895605878274'; // ganti ke nomor kamu
        const WA_MSG = 'woi reja anjing gw mauu nyukuur';

        function waUrl(text) { return `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(text)}`; }

        document.getElementById('year').textContent = new Date().getFullYear();

        // Set semua tombol ke WA (termasuk BOOK NOW)
        const ids = ['bookTop', 'bookCard', 'waFloat', 'waNumber', 'bookNow'];
        ids.forEach(id => {
            const el = document.getElementById(id);
            if (el) { el.setAttribute('href', waUrl(WA_MSG)); el.setAttribute('target', '_blank'); }
        });
    </script>
</body>

</html>