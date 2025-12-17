<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Detail Skripsi</h2>

    <div class="bg-white shadow p-4 rounded">
        <p><strong>Nama:</strong> {{ $skripsi->mahasiswa->nama }}</p>
        <p><strong>Judul:</strong> {{ $skripsi->judul }}</p>
        <p><strong>Abstrak:</strong> {{ $skripsi->abstrak }}</p>
        <p class="mt-2">
            <a href="{{ asset('storage/'.$skripsi->file_skripsi) }}" target="_blank"
               class="text-blue-600 underline">Lihat PDF</a>
        </p>

        <div class="mt-6 flex gap-3">

            {{-- APPROVE --}}
            <form method="POST" action="{{ route('koordinator.skripsi.approve', $skripsi->id) }}">
                @csrf
                <button class="bg-green-600 text-white px-4 py-2 rounded">
                    Setujui
                </button>
            </form>

            {{-- REJECT --}}
            <form method="POST" action="{{ route('koordinator.skripsi.reject', $skripsi->id) }}">
                @csrf
                <textarea name="catatan" class="border p-2 rounded w-64"
                    placeholder="Alasan ditolak..." required></textarea>

                <button class="bg-red-600 text-white px-4 py-2 rounded">
                    Tolak
                </button>
            </form>

        </div>
    </div>
</x-app-layout>
