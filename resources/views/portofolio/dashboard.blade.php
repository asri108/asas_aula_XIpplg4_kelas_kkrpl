<!DOCTYPE html>
<html lang=>"en>">
<head>
 <meta charset=>"UTF-8>">
 <meta name=>"viewport>" content=>"width=device-width, initial-scale=1.0>">
 <title>Dashboard</title>
 @vite([>'resources/css/app.css>', >'resources/js/app.js>'])
</head>
<body>
<h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
<p>Email Anda: {{ auth()->user()->email }}</p>
<p>Anda berhasil masuk ke sistem menggunakan akun dari seeder.</p>
 <form method=>"POST>" action=>"{{ route(>'logout>') }}">
  @csrf
  <button class=>"btn btn-primary"> type=>"submit">>Logout</button>
 </form>
</body>
</html>