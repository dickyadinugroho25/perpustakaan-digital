<x-app-layout>

<div class="p-6">

<h2 class="text-xl font-bold mb-4">
Edit Buku
</h2>

<form action="{{ route('buku.update',$buku->id) }}"
method="POST">

@csrf
@method('PUT')

<input type="text"
name="kode_buku"
value="{{ $buku->kode_buku }}"
class="border p-2 w-full mb-2">

<input type="text"
name="judul"
value="{{ $buku->judul }}"
class="border p-2 w-full mb-2">

<input type="text"
name="penulis"
value="{{ $buku->penulis }}"
class="border p-2 w-full mb-2">

<input type="text"
name="penerbit"
value="{{ $buku->penerbit }}"
class="border p-2 w-full mb-2">

<input type="number"
name="tahun_terbit"
value="{{ $buku->tahun_terbit }}"
class="border p-2 w-full mb-2">

<input type="number"
name="stok"
value="{{ $buku->stok }}"
class="border p-2 w-full mb-2">

<button
class="bg-green-500 text-white px-4 py-2 rounded">

Update

</button>

</form>

</div>

</x-app-layout>