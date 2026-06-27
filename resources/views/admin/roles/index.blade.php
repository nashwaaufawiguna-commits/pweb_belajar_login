{{-- File: resources/views/admin/roles/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Role Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    {{-- Tombol Tambah Role --}}
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-700">Daftar Role</h3>
                        <a href="{{ route('admin.roles.create') }}"
                           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                            + Add Role
                        </a>
                    </div>

                    {{-- Pesan sukses --}}
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Pesan error --}}
                    @if(session('error'))
                        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Tabel Role --}}
                    <table class="w-full text-sm text-left border-collapse">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 border">No</th>
                                <th class="p-3 border">Role Name</th>
                                <th class="p-3 border">Permissions</th>
                                <th class="p-3 border">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $index => $role)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3 border">{{ $index + 1 }}</td>
                                    <td class="p-3 border font-medium">{{ $role->name }}</td>
                                    <td class="p-3 border">
                                        <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded text-xs font-semibold">
                                            {{ $role->permissions_count }}
                                        </span>
                                    </td>
                                    <td class="p-3 border">
                                        <a href="{{ route('admin.roles.edit', $role) }}"
                                           class="text-blue-600 hover:underline mr-2">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.roles.destroy', $role) }}"
                                              method="POST"
                                              class="inline-block"
                                              onsubmit="return confirm('Yakin ingin menghapus role {{ $role->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>