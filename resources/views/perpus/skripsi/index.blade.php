<x-app-layout>

    <h2 class="text-xl font-bold mb-4">Penyimpanan Skripsi Terverifikasi</h2>

    <form method="GET" class="mb-4">
        <input type="text" name="keyword" placeholder="Cari nama mahasiswa..."
               value="{{ request('keyword') }}"
               class="border rounded p-2 w-1/3">
        <button class="px-4 py-2 bg-blue-600 text-white rounded">Cari</button>
    </form>

    <div class="bg-white shadow rounded p-4">
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Nama Mahasiswa</th>
                    <th class="p-2 border">Judul</th>
                    <th class="p-2 border">Tahun</th>
                    <th class="p-2 border">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($skripsis as $skripsi)
                    <tr>
                        <td class="p-2 border">{{ $skripsi->mahasiswa->nama }}</td>
                        <td class="p-2 border">{{ $skripsi->judul }}</td>
                        <td class="p-2 border">{{ $skripsi->tahun }}</td>
                        <td class="p-2 border">
                            <a href="{{ route('perpus.skripsi.show', $skripsi->id) }}"
                               class="text-blue-600 font-semibold">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">
                            Tidak ada skripsi terverifikasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $skripsis->links() }}
        </div>
    </div>

</x-app-layout>
