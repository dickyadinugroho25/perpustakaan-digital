<x-app-layout>

<div class="p-6">

<h2 class="text-xl font-bold mb-4">
Tambah Buku
</h2>

<form action="{{ route('buku.store') }}" method="POST">

@csrf

<input type="text"
name="kode_buku"
placeholder="Kode Buku"
class="border p-2 w-full mb-2">

<input type="text"
name="judul"
placeholder="Judul Buku"
class="border p-2 w-full mb-2">

<input type="text"
name="penulis"
placeholder="Penulis"
class="border p-2 w-full mb-2">

<input type="text"
name="penerbit"
placeholder="Penerbit"
class="border p-2 w-full mb-2">

<input type="number"
name="tahun_terbit"
placeholder="Tahun Terbit"
class="border p-2 w-full mb-2">

<input type="number"
name="stok"
placeholder="Stok"
class="border p-2 w-full mb-2">

<button
class="bg-blue-500 text-white px-4 py-2 rounded">

Simpan

</button>

</form>

</div>

</x-app-layout>