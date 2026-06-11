<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard Perpustakaan Digital
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-blue-500 text-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold">Total Buku</h3>
                    <p class="text-3xl mt-2">{{ $totalBuku ?? 0 }}</p>
                </div>

                <div class="bg-green-500 text-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold">Total Kategori</h3>
                    <p class="text-3xl mt-2">{{ $totalKategori ?? 0 }}</p>
                </div>

                <div class="bg-yellow-500 text-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold">Total Anggota</h3>
                    <p class="text-3xl mt-2">{{ $totalAnggota ?? 0 }}</p>
                </div>

                <div class="bg-red-500 text-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold">Total Peminjaman</h3>
                    <p class="text-3xl mt-2">{{ $totalPeminjaman ?? 0 }}</p>
                </div>

            </div>

            <div class="mt-8 bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">
                    Selamat Datang
                </h3>

                <p class="text-gray-600 dark:text-gray-300">
                    Selamat datang di Sistem Informasi Perpustakaan Digital.
                    Gunakan menu navigasi untuk mengelola data buku, kategori,
                    anggota, dan peminjaman buku.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>