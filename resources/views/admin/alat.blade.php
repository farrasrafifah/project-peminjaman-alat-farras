<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Alat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Form Tambah Alat -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Tambah Alat</h3>

                <form action="{{ route('admin.alat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <!-- Nama Alat -->
                    <div>
                        <input type="text" name="nama_alat" placeholder="Nama Alat" required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    <!-- Kategori dan Stok -->
                    <div class="flex gap-4">
                        <select name="kategori_id"
                                class="w-2/3 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>

                        <input type="number" name="stok" placeholder="Stok" required
                            class="w-1/3 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    <!-- Upload Foto -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Alat</label>
                        <input type="file" name="foto"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    <!-- Tombol Simpan -->
                    <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 rounded-md text-sm transition">
                        Simpan Alat
                    </button>
                </form>
            </div>

            <!-- Daftar Alat -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Daftar Alat</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <!-- Header -->
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                    Nama Alat
                                </th>

                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                    Foto
                                </th>

                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                    Kategori
                                </th>

                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">
                                    Stok
                                </th>

                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <!-- Body -->
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($alats as $a)
                                <tr>

                                    <!-- Nama -->
                                    <td class="px-4 py-2 text-sm text-gray-800">
                                        {{ $a->nama_alat }}
                                    </td>

                                    <!-- Foto -->
                                    <td class="px-4 py-2 text-sm text-gray-800">
                                        @if($a->foto)
                                            <img src="{{ asset('storage/' . $a->foto) }}"
                                                alt="Foto Alat"
                                                class="w-16 h-16 object-cover rounded-lg border">
                                        @else
                                            <span class="text-gray-400 text-xs">Tidak ada foto</span>
                                        @endif
                                    </td>

                                    <!-- Kategori -->
                                    <td class="px-4 py-2 text-sm text-gray-500">
                                        {{ $a->kategori->nama_kategori }}
                                    </td>

                                    <!-- Stok -->
                                    <td class="px-4 py-2 text-sm text-center text-gray-800">
                                        {{ $a->stok }}
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-4 py-2 text-right space-x-2">

                                        <!-- Edit -->
                                        <a href="{{ route('admin.alat.edit', $a->id) }}"
                                            class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                            Edit
                                        </a>

                                        <!-- Hapus -->
                                        <form action="{{ route('admin.alat.destroy', $a->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                onclick="return confirm('Hapus alat ini?')"
                                                class="text-red-600 hover:text-red-900 text-sm font-medium">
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