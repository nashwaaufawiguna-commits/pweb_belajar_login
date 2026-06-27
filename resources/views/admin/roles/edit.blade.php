{{-- File: resources/views/admin/roles/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Role: {{ $role->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                    @csrf
                    @method('PUT')

                    {{-- Nama Role --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Role Name
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $role->name) }}"
                               class="w-full border rounded px-3 py-2 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Checkbox Permission (sudah ter-checklist sesuai role) --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Permissions
                        </label>

                        @foreach($permissions as $group => $groupPermissions)
                            <div class="mb-4">
                                <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">
                                    {{ strtoupper($group) }} MANAGEMENT
                                </p>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                                    @foreach($groupPermissions as $permission)
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="{{ $permission->name }}"
                                                   {{-- Checklist otomatis jika role sudah punya permission ini --}}
                                                   {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                                   class="rounded border-gray-300">
                                            <span class="text-sm text-gray-700">{{ $permission->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tombol --}}
                    <div class="flex gap-3">
                        <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Save Role
                        </button>
                        <a href="{{ route('admin.roles.index') }}"
                           class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>