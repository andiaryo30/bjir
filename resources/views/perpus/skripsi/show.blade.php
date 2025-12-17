<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Detail Penyimpanan Skripsi</h2>

    <div class="bg-white p-4 shadow rounded">
        <p><strong>Nama Mahasiswa:</strong> {{ $skripsi->mahasiswa->nama }}</p>
        <p><strong>Prodi:</strong> {{ $skripsi->mahasiswa->prodi->nama }}</p>
        <p><strong>Judul:</strong> {{ $skripsi->judul }}</p>
        <p><strong>Tahun:</strong> {{ $skripsi->tahun }}</p>

        <div class="mt-4">
            <a href="{{ asset('storage/' . $skripsi->file_skripsi) }}" 
               target="_blank"
               class="px-4 py-2 bg-green-600 text-white rounded">
                Lihat / Download PDF
            </a>
        </div>
    </div>
</x-app-layout>
