<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $title; ?> - HafalanKu
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@400;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3 {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 flex items-center justify-center min-vh-screen p-6 py-12">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8 border border-slate-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-emerald-600">HafalanKu</h1>
            <p class="text-slate-500 mt-2">Buat akun baru</p>
        </div>

        <form action="/register" method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="full_name" required
                    class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                    placeholder="Contoh: Muhammad Ali">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Username</label>
                <input type="text" name="username" required
                    class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                    placeholder="Pilih username unik">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                <input type="password" name="password" required
                    class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition"
                    placeholder="Minimal 6 karakter">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Daftar Sebagai</label>
                <div class="grid grid-cols-2 gap-4">
                    <label
                        class="relative flex items-center p-4 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                        <input type="radio" name="role" value="santri" checked
                            class="w-4 h-4 text-emerald-600 border-slate-300 focus:ring-emerald-500">
                        <span class="ml-3 font-semibold text-slate-700">Santri</span>
                    </label>
                    <label
                        class="relative flex items-center p-4 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                        <input type="radio" name="role" value="guru"
                            class="w-4 h-4 text-emerald-600 border-slate-300 focus:ring-emerald-500">
                        <span class="ml-3 font-semibold text-slate-700">Guru</span>
                    </label>
                </div>
            </div>

            <button type="submit"
                class="w-full py-3 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 transition shadow-lg shadow-emerald-100">
                Daftar Akun
            </button>
        </form>

        <p class="mt-8 text-center text-slate-600 text-sm">
            Sudah punya akun? <a href="/login" class="text-emerald-600 font-bold hover:underline">Masuk</a>
        </p>
    </div>
</body>

</html>