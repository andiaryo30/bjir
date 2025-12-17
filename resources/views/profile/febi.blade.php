<x-app-layout>
    <div class="max-w-6xl mx-auto mt-6 space-y-6">
        <!-- Hero -->
        <div class="bg-white shadow rounded overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-500 to-green-600 h-32"></div>
            <div class="-mt-16 px-6 pb-6 flex flex-col lg:flex-row lg:items-center gap-4">
                <div class="w-28 h-28 bg-white rounded-full shadow flex items-center justify-center overflow-hidden ring-4 ring-white">
                    <img src="{{ asset('img/logo-febi.jpg') }}" alt="Logo FEBI" class="w-full h-full object-contain">
                </div>
                <div class="text-gray-800 space-y-1">
                    <h1 class="text-2xl font-bold">Fakultas Ekonomi dan Bisnis Islam (FEBI)</h1>
                    <p class="text-gray-700">Universitas Suryakancana</p>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 text-sm text-gray-600">
                        <span>Alamat: Jl. Pasir Gede Raya, Bojongherang, Cianjur, Jawa Barat, 43216</span>
                        <span class="hidden sm:inline text-gray-400">•</span>
                        <span>Telepon: 0263 888 888</span>
                        <span class="hidden sm:inline text-gray-400">•</span>
                        <span>Fax: 0263 999 999</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
