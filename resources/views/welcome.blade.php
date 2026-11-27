<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Web Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 text-zinc-100 font-sans antialiased">

    <nav class="border-b border-zinc-800 px-6 py-4">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight">Nadeep Web</a>
            <div class="space-x-4 text-sm text-zinc-400">
                <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold mb-4">Selamat Datang di Proyek Laravel</h1>
        <p class="text-zinc-400 mb-8">Halaman ini terhubung dengan tabel posts di database.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse ($posts as $post)
                <div class="p-6 rounded-xl bg-zinc-900 border border-zinc-800">
                    <h2 class="text-lg font-semibold mb-2">{{ $post->judul }}</h2>
                    <p class="text-sm text-zinc-400">{{ $post->deskripsi }}</p>
                </div>
            @empty
                <div class="col-span-2 p-6 rounded-xl bg-zinc-900/50 border border-dashed border-zinc-800 text-center text-zinc-500">
                    Belum ada data di tabel posts.
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>