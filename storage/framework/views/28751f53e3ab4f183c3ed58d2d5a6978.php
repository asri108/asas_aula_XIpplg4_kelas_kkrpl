
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tentang PPLG | Portal Jurusan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #ffffff;
            color: #18364b;
        }

        a {
            text-decoration: none;
        }

        .wrap {
            width: 92%;
            max-width: 1120px;
            margin: auto;
        }

        /* NAVBAR */
        header {
            min-height: 88px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #123b5d;
            font-weight: bold;
        }

        .logo {
            width: 38px;
            height: 38px;
            background: #1687bd;
            color: white;
            border-radius: 10px;
            display: grid;
            place-items: center;
        }

        .brand small {
            display: block;
            font-size: 9px;
            color: #718391;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav a {
            color: #637987;
            font-size: 13px;
        }

        nav a:hover,
        nav a.active {
            color: #1687bd;
            font-weight: bold;
        }

        /* TOMBOL LOGIN DAN LOGOUT */
        .login-btn {
            background: #1687bd;
            color: white;
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .login-btn:hover {
            background: #116e9a;
            color: white;
        }

        .logout-form {
            display: inline;
            margin: 0;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 10px 17px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        /* CONTENT */
        main {
            padding: 25px 0 60px;
        }

        .eyebrow {
            font-size: 11px;
            letter-spacing: 1.8px;
            color: #4f8aa8;
            font-weight: bold;
        }

        h1 {
            font-size: 45px;
            color: #123b5d;
            margin: 14px 0;
        }

        h2 {
            font-size: 27px;
            color: #123b5d;
            margin: 0 0 10px;
        }

        h3 {
            color: #123b5d;
            margin-bottom: 8px;
        }

        p {
            color: #718391;
            font-size: 14px;
            line-height: 1.7;
        }

        /* BANNER */
        .banner {
            background: #f0f8fb;
            border-radius: 20px;
            padding: 45px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            margin-bottom: 45px;
        }

        .banner-content {
            max-width: 650px;
        }

        .banner p {
            max-width: 550px;
        }

        .symbol {
            font-size: 65px;
            color: #1687bd;
            font-weight: bold;
        }

        /* SECTION */
        .section {
            margin-bottom: 40px;
        }

        .section-head {
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .card {
            padding: 24px 22px;
            border: 1px solid #dce8ee;
            border-radius: 15px;
            background: #ffffff;
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px #123b5d12;
        }

        .card-icon {
            width: 42px;
            height: 42px;
            background: #eef8fc;
            color: #1687bd;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .card p {
            font-size: 13px;
            margin-bottom: 0;
        }

        /* INFORMASI */
        .info-box {
            background: #f0f8fb;
            padding: 30px;
            border-radius: 15px;
            margin-top: 25px;
        }

        .info-box h3 {
            margin-top: 0;
        }

        /* FOOTER */
        footer {
            background: #123b5d;
            color: white;
            padding: 28px 0;
            margin-top: 55px;
        }

        .foot {
            display: flex;
            justify-content: space-between;
            gap: 25px;
        }

        .foot strong {
            font-size: 14px;
        }

        .foot p,
        .foot small {
            color: #d6e5ed;
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media(max-width: 760px) {
            header {
                height: auto;
                padding: 20px 0;
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            nav {
                gap: 18px;
                flex-wrap: wrap;
            }

            .banner {
                padding: 28px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .foot {
                flex-direction: column;
            }
        }

        @media(max-width: 450px) {
            .banner {
                flex-direction: column;
                align-items: flex-start;
            }

            h1 {
                font-size: 34px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="wrap">

        <header>

            <a class="brand" href="<?php echo e(url('/dashboard')); ?>">

                <span class="logo">&lt;/&gt;</span>

                <span>
                    PPLG
                    <small>PORTAL JURUSAN</small>
                </span>

            </a>

            
        <nav>

    <a class="active" href="<?php echo e(url('/')); ?>">
        Dashboard
    </a>

    <a href="<?php echo e(url('/data-guru')); ?>">
        Data Guru
    </a>

    <a href="<?php echo e(url('/about')); ?>">
        About
    </a>

    <?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('login')); ?>" class="login-btn">
            Login Admin
        </a>
    <?php endif; ?>

    <?php if(auth()->guard()->check()): ?>
        <form action="<?php echo e(route('logout')); ?>" method="POST" class="logout-form">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>
    <?php endif; ?>

</nav>
        </header>

    </div>

    <!-- MAIN CONTENT -->
    <main class="wrap">

        <!-- BANNER TENTANG -->
        <section class="banner">

            <div class="banner-content">

                <div class="eyebrow">
                    03 / TENTANG JURUSAN
                </div>

                <h1>Tentang PPLG</h1>

                <p>
                    Pengembangan Perangkat Lunak dan Gim adalah
                    jurusan SMK yang mempelajari cara merancang,
                    membangun, dan menguji produk digital.
                </p>

            </div>

            <div class="symbol">
                &lt;/&gt;
            </div>

        </section>

        <!-- TUJUAN PEMBELAJARAN -->
        <section class="section">

            <div class="section-head">

                <div class="eyebrow">
                    PEMBELAJARAN
                </div>

                <h2>Tujuan Pembelajaran</h2>

                <p>
                    Siswa belajar melalui proyek, mulai dari
                    merumuskan ide hingga menguji hasilnya.
                </p>

            </div>

            <div class="cards">

                <!-- CARD 1 -->
                <div class="card">

                    <div class="card-icon">
                        01
                    </div>

                    <h3>Berpikir Logis</h3>

                    <p>
                        Memecah masalah dan menyusun solusi
                        dengan algoritma dan logika pemrograman.
                    </p>

                </div>

                <!-- CARD 2 -->
                <div class="card">

                    <div class="card-icon">
                        02
                    </div>

                    <h3>Membangun Produk</h3>

                    <p>
                        Membuat aplikasi, situs web, dan
                        prototipe gim yang bisa diuji.
                    </p>

                </div>

                <!-- CARD 3 -->
                <div class="card">

                    <div class="card-icon">
                        03
                    </div>

                    <h3>Bekerja Dalam Tim</h3>

                    <p>
                        Berbagi peran, memberikan umpan balik,
                        dan mempresentasikan hasil proyek.
                    </p>

                </div>

            </div>

        </section>

        <!-- INFORMASI TAMBAHAN -->
        <section class="info-box">

            <h3>✓ Belajar Melalui Proyek</h3>

            <p>
                Latihan di kelas menjadi kesempatan untuk
                mencoba ide dan memperbaiki hasil berdasarkan
                umpan balik.
            </p>

        </section>

    </main>

    <!-- FOOTER -->
    <footer>

        <div class="wrap foot">

            <div>

                <strong>▣ PPLG</strong>

                <p>SMKN 4 Tasikmalaya</p>

                <small>
                    © 2026 PPLG · Portal Jurusan
                </small>

            </div>

            <div>

                <strong>KONTAK</strong>

                <p>
                    ✉ pplg@smk.example
                    <br>
                    ⌖ Jl. Pendidikan No. 10
                </p>

            </div>

        </div>

    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-aulaa-laravel13\resources\views/about.blade.php ENDPATH**/ ?>