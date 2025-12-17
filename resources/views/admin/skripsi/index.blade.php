<x-app-layout>
    <div class="max-w-6xl mx-auto mt-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Approval Skripsi</h1>
        </div>

        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-800 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow rounded overflow-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Prodi</th>
                        <th class="p-3 text-left">Judul</th>
                        <th class="p-3 text-left">Tahun</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($skripsis as $skripsi)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $skripsi->mahasiswa->nama ?? '-' }}</td>
                            <td class="p-3">{{ $skripsi->mahasiswa->prodi->nama_prodi ?? '-' }}</td>
                            <td class="p-3">{{ $skripsi->judul }}</td>
                            <td class="p-3">{{ $skripsi->tahun }}</td>
                            <td class="p-3 capitalize">{{ $skripsi->status }}</td>
                            <td class="p-3 text-center">
                                <a href="{{ route('admin.skripsi.show', $skripsi->id) }}" class="text-blue-600">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-4 text-center text-gray-500">Tidak ada skripsi pending.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $skripsis->links() }}
        </div>
    </div>
</x-app-layout>
