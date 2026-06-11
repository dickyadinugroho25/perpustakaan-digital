<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Data Buku
        </h2>
    </x-slot>

    <div class="p-6">

        <a href="{{ route('buku.create') }}"
            class="bg-green-500 text-white px-4 py-2 rounded">
            Tambah Buku
        </a>

        <table class="table-auto w-full mt-4 border">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($buku as $item)

                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->kode_buku }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ $item->penerbit }}</td>
                    <td>{{ $item->tahun_terbit }}</td>
                    <td>{{ $item->stok }}</td>

                    <td>

                        <a href="{{ route('buku.edit',$item->id) }}"
                            class="bg-yellow-500 text-white px-2 py-1 rounded">
                            Edit
                        </a>

                        <form action="{{ route('buku.destroy',$item->id) }}"
                            method="POST"
                            style="display:inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Yakin hapus data?')"
                                class="bg-red-500 text-white px-2 py-1 rounded">

                                Hapus

                            </button>

                        </form>

                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>
</x-app-layout>