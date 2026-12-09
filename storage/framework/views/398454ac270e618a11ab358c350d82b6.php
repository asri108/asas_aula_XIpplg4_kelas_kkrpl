
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru | PPLG</title>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: Arial, sans-serif;
            background: #fff;
            color: #18364b;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .wrap {
            width: 92%;
            max-width: 1120px;
            margin: auto;
        }

        /* HEADER */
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
            font-weight: bold;
            color: #123b5d;
        }

        .logo {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #1687bd;
            color: white;
            display: grid;
            place-items: center;
        }

        .brand small {
            display: block;
            font-size: 9px;
            color: #718391;
        }

        /* NAVBAR */
        nav {
            display: flex;
            align-items: center;
            gap: 25px;
            font-size: 13px;
            flex-wrap: wrap;
        }

        nav a {
            color: #637987;
        }

        nav a.active,
        nav a:hover {
            color: #1687bd;
            font-weight: bold;
        }

        /* LOGIN ADMIN */
        .login-btn {
            background: #1687bd;
            color: white !important;
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
            text-decoration: none;
            transition: 0.2s;
        }

        .login-btn:hover {
            background: #116e9a;
            color: white !important;
        }

        /* LOGOUT */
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

        /* MAIN */
        main {
            flex: 1;
            padding: 18px 0 60px;
        }

        h1 {
            font-size: 45px;
            color: #123b5d;
            margin: 14px 0;
        }

        h2 {
            font-size: 26px;
            color: #123b5d;
        }

        p {
            color: #718391;
            line-height: 1.7;
            font-size: 14px;
        }

        .eyebrow {
            font-size: 10px;
            letter-spacing: 1.8px;
            color: #4f8aa8;
            font-weight: bold;
        }

        /* BANNER */
        .banner {
            background: #f0f8fb;
            border-radius: 20px;
            padding: 35px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 18px 0 30px;
        }

        .symbol {
            font-size: 42px;
            color: #1687bd;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            background: #1687bd;
            color: white;
            padding: 13px 21px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        /* GRID GURU */
        .teacher-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 22px;
        }

        .teacher {
            border: 1px solid #dce8ee;
            border-radius: 14px;
            padding: 20px;
            background: white;
        }

        .avatar {
            height: 48px;
            width: 48px;
            border-radius: 50%;
            background: #e4f4fa;
            color: #1687bd;
            display: grid;
            place-items: center;
            font-weight: bold;
            margin-bottom: 14px;
        }

        .teacher p {
            font-size: 12px;
            margin: 4px 0;
        }

        .teacher strong {
            font-size: 14px;
        }

        /* ALERT */
        .alert {
            padding: 12px 15px;
            background: #eaf8ef;
            color: #23643b;
            border-radius: 9px;
            margin: 15px 0;
        }

        /* ACTIONS */
        .actions {
            display: flex;
            gap: 8px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .btn-edit {
            background: #edf5f8;
            color: #123b5d;
            padding: 9px 13px;
        }

        .btn-delete {
            background: #fff0f0;
            color: #b52c2c;
            padding: 9px 13px;
        }

        /* EMPTY */
        .empty {
            padding: 35px;
            text-align: center;
            background: #f0f8fb;
            border-radius: 14px;
            margin-top: 22px;
        }

        /* FOOTER FULL WIDTH */
        footer {
            width: 100%;
            min-height: 150px;
            background: #123b5d;
            color: white;
            padding: 30px 0;
            margin-top: 55px;
        }

        .foot {
            width: 92%;
            max-width: 1120px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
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
                padding: 18px 0;
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .teacher-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .banner,
            .foot {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media(max-width: 430px) {
            .teacher-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="wrap">

        <header>

            <a class="brand" href="<?php echo e(url('/')); ?>">
                <span class="logo">P</span>

                <span>
                    PPLG
                    <small>PORTAL JURUSAN</small>
                </span>
            </a>

            <nav>

                <a href="<?php echo e(url('/')); ?>">
                    Dashboard
                </a>

                <a class="active" href="<?php echo e(url('/data-guru')); ?>">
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

    <!-- KONTEN UTAMA -->
    <main class="wrap">

        <!-- HEADER DATA GURU -->
        <section class="banner">

            <div>
                <div class="eyebrow">02 / TENAGA PENDIDIK</div>

                <h1>Data Guru</h1>

                <p>
                    Kenali guru yang membimbing siswa dalam
                    pemrograman, pengembangan gim,
                    dan teknologi web.
                </p>
            </div>

            <div class="symbol">♙</div>

        </section>

        <!-- PROFIL PENGAJAR -->
        <section>

            <div style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">

                <div>
                    <h2>Profil Pengajar</h2>
                    <p>Daftar guru Program Keahlian PPLG.</p>
                </div>

                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('guru.create')); ?>" class="btn">
                        + Tambah Data Guru
                    </a>
                <?php endif; ?>

            </div>

            <!-- NOTIFIKASI -->
            <?php if(session('success')): ?>
                <div class="alert">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <!-- DATA GURU -->
            <?php if($gurus->count() > 0): ?>

                <div class="teacher-grid">

                    <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <div class="teacher">

                            <div class="avatar">
                                <?php echo e(strtoupper(substr($guru->nama, 0, 1))); ?>

                            </div>

                            <strong><?php echo e($guru->nama); ?></strong>

                            <p>◉ <?php echo e($guru->mata_pelajaran); ?></p>

                            <!-- EDIT DAN HAPUS KHUSUS ADMIN -->
                            <?php if(auth()->guard()->check()): ?>
                                <div class="actions">

                                    <a href="<?php echo e(route('guru.edit', $guru->id)); ?>"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="<?php echo e(route('guru.destroy', $guru->id)); ?>"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">

                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            <?php endif; ?>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

            <?php else: ?>

                <div class="empty">
                    <h3>Belum Ada Data Guru</h3>
                    <p>Data guru belum tersedia di database.</p>
                </div>

            <?php endif; ?>

        </section>

    </main>

    <!-- FOOTER -->
    <footer>

        <div class="foot">

            <div>
                <strong>▣ PPLG</strong>
                <p>SMKN 4 Tasikmalaya</p>
                <small>© 2026 PPLG · Portal Jurusan</small>
            </div>

            <div>
                <strong>KONTAK</strong>
                <p>
                    ✉ pplg@smk.example
                    <br>
                    ⌖ Jl. Pendidikan No. 10 · Alamat sekolah
                </p>
            </div>

        </div>

    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-aulaa-laravel13\resources\views/data-guru.blade.php ENDPATH**/ ?>