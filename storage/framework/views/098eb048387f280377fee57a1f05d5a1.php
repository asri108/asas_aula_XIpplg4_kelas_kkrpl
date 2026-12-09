
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Portal Jurusan PPLG</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --navy: #123b61;
            --blue: #1689bd;
            --cyan: #e8f7fa;
            --ink: #18344c;
            --muted: #718294;
            --line: #e5edf1;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #fff;
            color: var(--ink);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1120px, 90%);
            margin: auto;
        }

        /* HEADER */
        header {
            min-height: 92px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid #edf2f5;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #1689bd;
            color: white;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .brand small {
            display: block;
            font-size: 9px;
            letter-spacing: 1.5px;
            color: #8193a1;
            font-weight: 600;
        }

        /* NAVBAR */
        nav {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
            font-size: 14px;
            color: #687c8d;
        }

        nav a:hover {
            color: #1689bd;
            font-weight: 700;
        }

        nav a.active {
            color: #1689bd;
            font-weight: 700;
        }

        /* LOGIN */
        .login-btn {
            background: #1689bd;
            color: white;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
        }

        .login-btn:hover {
            background: #116e9a;
            color: white;
        }

        /* LOGOUT */
        .logout-form {
            display: inline;
            margin: 0;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 9px 18px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        /* HERO */
        .hero {
            margin-top: 35px;
            padding: 55px 5%;
            border-radius: 22px;
            background: linear-gradient(110deg, #effbfc, #f5faff);
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 35px;
            min-height: 350px;
        }

        .eyebrow {
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #1689bd;
            font-weight: 800;
            margin-bottom: 15px;
        }

        h1 {
            font-size: clamp(34px, 4.5vw, 48px);
            line-height: 1.12;
            color: #123b61;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 15px;
            color: #6c7e8c;
            max-width: 470px;
            margin-bottom: 24px;
        }

        /* FOTO HERO */
        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image img {
            width: 100%;
            max-width: 400px;
            height: 300px;
            object-fit: cover;
            border-radius: 18px;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            background: #1689bd;
            color: #fff;
            padding: 12px 22px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .btn:hover {
            background: #116e9a;
            transform: translateY(-2px);
        }

        /* SECTION */
        .section {
            padding: 45px 0 55px;
        }

        .section .eyebrow {
            margin-bottom: 5px;
        }

        h2 {
            font-size: 27px;
            color: #183d5c;
            line-height: 1.25;
        }

        .sub {
            color: #82909b;
            font-size: 13px;
            margin-top: 7px;
        }

        /* PROGRAM */
        .programs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 32px;
        }

        .program {
            padding: 14px 18px 16px;
            border-left: 3px solid #d8f0f5;
        }

        .program .ico {
            font-size: 22px;
            color: #1689bd;
            margin-bottom: 9px;
        }

        .program h3 {
            font-size: 16px;
            margin-bottom: 7px;
            color: #193e5b;
        }

        .program p {
            font-size: 12px;
            color: #82909b;
        }

        /* FOOTER FULL WIDTH */
        footer {
            width: 100%;
            background: #123b61;
            color: white;
            padding: 25px 0;
            margin-top: 0;
        }

        .footer-content {
            width: min(1120px, 90%);
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        footer .brand small {
            color: #c5d5e1;
        }

        .contact {
            font-size: 11px;
            color: #d8e6ef;
        }

        .contact strong {
            display: block;
            letter-spacing: 1.5px;
            font-size: 9px;
            margin-bottom: 5px;
        }

        /* RESPONSIVE */
        @media(max-width: 700px) {

            header {
                padding: 18px 0;
                align-items: flex-start;
                flex-direction: column;
            }

            nav {
                gap: 15px;
            }

            .hero {
                grid-template-columns: 1fr;
                padding: 35px 7%;
                gap: 20px;
            }

            .hero-image img {
                height: 220px;
            }

            .programs {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .section {
                padding: 35px 0;
            }

            .footer-content {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER DAN NAVBAR -->
    <div class="container">

        <header>

            <a class="brand" href="<?php echo e(url('/')); ?>">
                <span class="brand-icon">&lt;/&gt;</span>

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

        <!-- KONTEN UTAMA -->
        <main>

            <section class="hero">

                <!-- TEKS -->
                <div>

                    <div class="eyebrow">
                        ✦ Program Keahlian PPLG
                    </div>

                    <h1>
                        Selamat Datang di
                        <br>
                        Website PPLG
                    </h1>

                    <p>
                        Kenali jurusan Pengembangan Perangkat Lunak dan Gim,
                        tempat siswa belajar membangun aplikasi, merancang gim,
                        dan membuat website.
                    </p>

                    <a class="btn" href="<?php echo e(url('/data-guru')); ?>">
                        Lihat Data Guru →
                    </a>

                </div>

                <!-- FOTO SISWA PPLG -->
                <div class="hero-image">

                    <img src="<?php echo e(asset('images/kl.webp')); ?>"
                         alt="Siswa Jurusan PPLG">

                </div>

            </section>

            <!-- BIDANG STUDI -->
            <section class="section">

                <div class="eyebrow">
                    01 / Bidang Studi
                </div>

                <h2>Program Keahlian</h2>

                <p class="sub">
                    Tiga bidang untuk mengembangkan keterampilan digital.
                </p>

                <div class="programs">

                    <!-- PROGRAM 1 -->
                    <article class="program">

                        <div class="ico">&lt;/&gt;</div>

                        <h3>Pemrograman</h3>

                        <p>
                            Pelajari logika, algoritma, dan dasar pembuatan aplikasi.
                        </p>

                    </article>

                    <!-- PROGRAM 2 -->
                    <article class="program">

                        <div class="ico">🎮</div>

                        <h3>Pengembangan Gim</h3>

                        <p>
                            Rancang mekanik gim dan buat ide menjadi prototipe
                            yang bisa dimainkan.
                        </p>

                    </article>

                    <!-- PROGRAM 3 -->
                    <article class="program">

                        <div class="ico">▣</div>

                        <h3>Teknologi Web</h3>

                        <p>
                            Bangun situs responsif dan pelajari cara kerja
                            aplikasi web.
                        </p>

                    </article>

                </div>

            </section>

        </main>

    </div>

    <!-- FOOTER FULL WIDTH -->
    <footer>

        <div class="footer-content">

            <div class="brand">

                <span class="brand-icon">⌘</span>

                <span>
                    PPLG
                    <small>SMKN 4 Tasikmalaya</small>
                </span>

            </div>

            <div class="contact">

                <strong>KONTAK</strong>

                ✉ pplg@smk.example
                <br>
                ⌖ Jl. Pendidikan No. 10 · Alamat contoh

            </div>

        </div>

    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-aulaa-laravel13\resources\views/index.blade.php ENDPATH**/ ?>