<x-app-layout>
    <div class="max-w-4xl mx-auto mt-6">
        <h1 class="text-2xl font-bold mb-4">Detail Skripsi</h1>

        <div class="bg-white shadow rounded p-4 space-y-3">
            <div><strong>Nama:</strong> {{ $skripsi->mahasiswa->nama ?? '-' }}</div>
            <div><strong>Prodi:</strong> {{ $skripsi->mahasiswa->prodi->nama_prodi ?? '-' }}</div>
            <div><strong>Judul:</strong> {{ $skripsi->judul }}</div>
            <div><strong>Tahun:</strong> {{ $skripsi->tahun }}</div>
            <div><strong>Abstrak:</strong> {{ $skripsi->abstrak }}</div>
            <div>
                <a href="{{ asset('storage/'.$skripsi->file_skripsi) }}" target="_blank" class="text-blue-600 underline">
                    Lihat PDF
                </a>
            </div>
            @if($skripsi->catatan)
                <div class="p-3 bg-yellow-50 border rounded">
                    <strong>Catatan:</strong> {{ $skripsi->catatan }}
                </div>
            @endif
        </div>

        <div class="mt-6 flex gap-3 items-start">
            <form method="POST" action="{{ route('admin.skripsi.approve', $skripsi->id) }}">
                @csrf
                <button class="px-4 py-2 bg-green-600 text-white rounded">Setujui & Publikasikan</button>
            </form>

            <form method="POST" action="{{ route('admin.skripsi.reject', $skripsi->id) }}" class="flex items-start gap-2">
                @csrf
                <textarea name="catatan" class="border p-2 rounded w-64" placeholder="Alasan ditolak..." required></textarea>
                <button class="px-4 py-2 bg-red-600 text-white rounded">Tolak</button>
            </form>

            <a href="{{ route('admin.skripsi.index') }}" class="text-gray-600 hover:underline ml-auto">Kembali</a>
        </div>
    </div>
</x-app-layout>
