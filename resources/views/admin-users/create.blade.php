<x-app-layout>
    <div class="max-w-xl mx-auto mt-6">
        <h1 class="text-2xl font-bold mb-4">Tambah User Admin</h1>

        <form action="{{ route('admin-users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full p-2 border rounded" required>
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" class="w-full p-2 border rounded" required>
                @error('username') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block font-medium">Password</label>
                <input type="password" name="password" class="w-full p-2 border rounded" required>
                @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                <a href="{{ route('admin-users.index') }}" class="text-gray-600 hover:underline">Kembali</a>
            </div>
        </form>
    </div>
</x-app-layout>
