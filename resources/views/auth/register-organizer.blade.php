<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Organizer - AmikomEventHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'city': { 'blue': '#6CABDD', 'navy': '#1C2F5B' },
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-city-navy text-white min-h-screen flex items-center justify-center p-6">
    <div class="max-w-lg w-full bg-white text-slate-900 rounded-[2rem] p-8 shadow-2xl">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-city-navy rounded-2xl flex items-center justify-center text-white font-bold text-2xl mx-auto mb-4">AH</div>
            <h1 class="text-2xl font-black">Daftar Organizer</h1>
            <p class="text-slate-500">Buat kepanitiaan / HIMA Anda sendiri</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-600 p-4 rounded-xl mb-6 font-bold text-sm text-center">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-600 p-4 rounded-xl mb-6 font-bold text-sm">
                <ul class="list-disc pl-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.register-organizer.post') }}" method="POST" class="space-y-5">
            @csrf
            <div class="border-b pb-6 mb-2">
                <h3 class="font-bold text-sm uppercase tracking-wide text-city-blue mb-4">Informasi Organisasi</h3>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Organisasi / HIMA</label>
                    <input type="text" name="organization_name" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required value="{{ old('organization_name') }}">
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Deskripsi (opsional)</label>
                    <textarea name="organization_description" rows="2" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium">{{ old('organization_description') }}</textarea>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-sm uppercase tracking-wide text-city-blue mb-4">Akun Admin Organizer</h3>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Lengkap</label>
                    <input type="text" name="name" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required value="{{ old('name') }}">
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Email</label>
                    <input type="email" name="email" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required value="{{ old('email') }}">
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">No. WhatsApp (opsional)</label>
                    <input type="tel" name="phone" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" value="{{ old('phone') }}">
                </div>
                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Password</label>
                        <input type="password" name="password" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-4 bg-city-navy text-white rounded-2xl font-black text-xl shadow-lg shadow-blue-200 hover:bg-blue-800 transition">Daftar Sekarang</button>
            <p class="text-center text-sm text-slate-500">Sudah punya akun? <a href="{{ route('login') }}" class="text-city-blue font-bold hover:underline">Login di sini</a></p>
        </form>
    </div>
</body>
</html>
