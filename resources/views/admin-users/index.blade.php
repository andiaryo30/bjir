<x-app-layout>
    <div class="max-w-6xl mx-auto mt-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Kelola User Admin</h1>
            <a href="{{ route('admin-users.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">
                + Tambah Admin
            </a>
        </div>

        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-800 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow rounded overflow-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Username</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $admin)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $loop->iteration + ($admins->currentPage()-1) * $admins->perPage() }}</td>
                            <td class="p-3">{{ $admin->name }}</td>
                            <td class="p-3">{{ $admin->username }}</td>
                            <td class="p-3 text-center">
                                <a href="{{ route('admin-users.edit', $admin->id) }}" class="text-blue-600 mr-3">Edit</a>
                                @if(auth()->id() !== $admin->id)
                                    <form action="{{ route('admin-users.destroy', $admin->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus user admin ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-gray-500 text-xs">(akun Anda)</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada user admin.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $admins->links() }}
        </div>
    </div>
</x-app-layout>
