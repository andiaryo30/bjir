<x-app-layout>
    <div class="max-w-6xl mx-auto mt-6">
        <h1 class="text-2xl font-bold mb-4">Cari Referensi Skripsi</h1>

        <form method="GET" action="{{ route('skripsi.referensi') }}" class="mb-4 flex gap-2">
            <input type="text" name="keyword" value="{{ $keyword }}" placeholder="Kata kunci judul atau nama mahasiswa"
                   class="w-full p-2 border rounded">
            <button class="px-4 py-2 bg-blue-600 text-white rounded">Cari</button>
        </form>

        <div class="bg-white shadow rounded overflow-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-3 text-left">Judul</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Prodi</th>
                        <th class="p-3 text-left">Tahun</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($skripsis as $skripsi)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $skripsi->judul }}</td>
                            <td class="p-3">{{ $skripsi->mahasiswa->nama ?? '-' }}</td>
                            <td class="p-3">{{ $skripsi->mahasiswa->prodi->nama_prodi ?? '-' }}</td>
                            <td class="p-3">{{ $skripsi->tahun }}</td>
                            <td class="p-3 text-center">
                                <a href="{{ asset('storage/'.$skripsi->file_skripsi) }}" target="_blank" class="text-blue-600 underline">
                                    Lihat PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-4 text-center text-gray-500">Tidak ada data yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $skripsis->links() }}
        </div>
    </div>
</x-app-layout>
