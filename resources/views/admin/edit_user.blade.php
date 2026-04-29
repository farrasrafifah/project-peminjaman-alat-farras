<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit User</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">
            <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama
                        <input type="text" name="name" value="{{ $user->name }}"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        required autofocus>
                    </label>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                        <input type="text" name="email" value="{{ $user->email }}"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                        required autofocus>
                    </label>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Role <br>
                    <select name="role" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="peminjam">Peminjam</option>
                        <option value="petugas">Petugas</option>
                        <option value="admin">Admin</option>
                    </select>
                    </label>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-md text-sm transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Update User
                    </button>

                    <a href="{{ route('admin.user') }}"
                        class="text-sm text-gray-600 hover:text-gray-900 hover:underline">
                        Batal
                    </a>
                </div>
            </form>
            </div>
        </div>
    </div>
</x-app-layout>