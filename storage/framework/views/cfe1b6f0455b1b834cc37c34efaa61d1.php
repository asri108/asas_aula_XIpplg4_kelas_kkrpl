
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Guru | PPLG</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff;
            color: #18364b;
        }

        .wrap {
            width: 92%;
            max-width: 1120px;
            margin: auto;
        }

        header {
            min-height: 88px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #123b5d;
            font-weight: bold;
            text-decoration: none;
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
            gap: 20px;
        }

        nav a {
            color: #637987;
            text-decoration: none;
            font-size: 13px;
        }

        nav a:hover {
            color: #1687bd;
        }

        /* TOMBOL LOGOUT */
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

        main {
            padding: 30px 0 60px;
        }

        .eyebrow {
            color: #4f8aa8;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        h1 {
            color: #123b5d;
            font-size: 38px;
            margin: 12px 0;
        }

        p {
            color: #718391;
            font-size: 14px;
            line-height: 1.7;
        }

        .form-card {
            max-width: 700px;
            margin: 35px auto;
            padding: 32px;
            border: 1px solid #dce8ee;
            border-radius: 18px;
            box-shadow: 0 10px 30px #123b5d0b;
        }

        .form-card h2 {
            color: #18364b;
            margin-top: 0;
        }

        .field {
            display: block;
            width: 100%;
            margin: 20px 0;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
            color: #18364b;
        }

        .field input,
        .field select,
        .field textarea {
            display: block;
            width: 100%;
            padding: 14px;
            border: 1px solid #d4e1e8;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            background: white;
            font-family: Arial, sans-serif;
            color: #18364b;
        }

        .field select {
            cursor: pointer;
        }

        .field textarea {
            min-height: 100px;
            resize: vertical;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: #1687bd;
            box-shadow: 0 0 0 3px #1687bd18;
        }

        .alert {
            background: #fff0f0;
            color: #9b2929;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .alert ul {
            margin-bottom: 0;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 13px 20px;
            background: #1687bd;
            color: white;
            border: none;
            border-radius: 9px;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #106d99;
        }

        .btn-light {
            background: #edf5f8;
            color: #123b5d;
        }

        .btn-light:hover {
            background: #dcecf3;
        }

        footer {
            background: #123b5d;
            color: white;
            padding: 25px 0;
        }

        .foot {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .foot p,
        .foot small {
            color: #d6e5ed;
            font-size: 11px;
        }

        @media(max-width: 600px) {
            header {
                padding: 20px 0;
                align-items: flex-start;
                flex-direction: column;
                gap: 20px;
            }

            nav {
                gap: 15px;
                flex-wrap: wrap;
            }

            h1 {
                font-size: 30px;
            }

            .form-card {
                padding: 20px;
            }

            .actions {
                flex-wrap: wrap;
            }

            .foot {
                flex-direction: column;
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
                <a href="<?php echo e(url('/dashboard')); ?>">Dashboard</a>
                <a href="<?php echo e(url('/data-guru')); ?>">Data Guru</a>
                <a href="<?php echo e(url('/about')); ?>">About</a>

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

    <!-- FORM TAMBAH GURU -->
    <main class="wrap">

        <div class="eyebrow">
            DATA GURU / FORMULIR
        </div>

        <h1>Tambah Data Guru</h1>

        <p>
            Masukkan informasi guru untuk ditampilkan
            pada halaman Data Guru.
        </p>

        <div class="form-card">

            <h2>Formulir Data Guru</h2>

            <p>Lengkapi data guru dengan benar.</p>

            <!-- FORM -->
            <form action="<?php echo e(route('guru.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <!-- PESAN ERROR -->
                <?php if($errors->any()): ?>
                    <div class="alert">
                        <strong>Data belum berhasil disimpan!</strong>

                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- NIP -->
                <div class="field">
                    <label for="nip">NIP</label>

                    <input
                        type="text"
                        id="nip"
                        name="nip"
                        value="<?php echo e(old('nip')); ?>"
                        placeholder="Masukkan NIP guru"
                    >
                </div>

                <!-- NAMA -->
                <div class="field">
                    <label for="nama">Nama Lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="<?php echo e(old('nama')); ?>"
                        placeholder="Contoh: Budi Santoso, S.Kom."
                        required
                    >
                </div>

                <!-- BIDANG KEAHLIAN -->
                <div class="field">
                    <label for="mata_pelajaran">
                        Bidang Keahlian / Mata Pelajaran
                    </label>

                    <select
                        id="mata_pelajaran"
                        name="mata_pelajaran"
                        required
                    >
                        <option value="">Pilih bidang keahlian</option>

                        <option value="Pemrograman Dasar"
                            <?php echo e(old('mata_pelajaran') == 'Pemrograman Dasar' ? 'selected' : ''); ?>>
                            Pemrograman Dasar
                        </option>

                        <option value="Database"
                            <?php echo e(old('mata_pelajaran') == 'Database' ? 'selected' : ''); ?>>
                            Database
                        </option>

                        <option value="Pengembangan Gim"
                            <?php echo e(old('mata_pelajaran') == 'Pengembangan Gim' ? 'selected' : ''); ?>>
                            Pengembangan Gim
                        </option>

                        <option value="Teknologi Web"
                            <?php echo e(old('mata_pelajaran') == 'Teknologi Web' ? 'selected' : ''); ?>>
                            Teknologi Web
                        </option>

                        <option value="Lainnya"
                            <?php echo e(old('mata_pelajaran') == 'Lainnya' ? 'selected' : ''); ?>>
                            Lainnya
                        </option>
                    </select>
                </div>

                <!-- TOMBOL -->
                <div class="actions">

                    <button type="submit" class="btn">
                        Simpan Data Guru
                    </button>

                    <a href="<?php echo e(route('guru.index')); ?>" class="btn btn-light">
                        Batal
                    </a>

                </div>

            </form>

        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <div class="wrap foot">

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
                    ⌖ Jl. Pendidikan No. 10
                </p>
            </div>

        </div>
    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-aulaa-laravel13\resources\views/tambah-guru.blade.php ENDPATH**/ ?>