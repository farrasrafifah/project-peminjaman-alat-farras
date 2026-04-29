<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Alat</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">
            <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">                    @csrf
                    @method('PUT') 
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Alat</label> 
                        <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}" 
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required autofocus> 
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select name="kategori_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id }}" {{ $alat->kategori_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
                        <input type="number" name="stok" value="{{ $alat->stok }}" 
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" required>
                    </div>
                    
                    <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Saat Ini</label>

                    @if($alat->foto)
                        <img src="{{ asset('storage/' . $alat->foto) }}"
                            alt="Foto Alat"
                            class="w-32 h-32 object-cover rounded-lg border shadow-sm">
                    @else
                        <p class="text-sm text-gray-400">Belum ada foto</p>
                    @endif
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ganti Foto Alat</label>
                    <input type="file" name="foto"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                </div>
                    <div class="flex items-center gap-4">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-md text-sm transition">
                            Update Alat
                        </button>
                        <a href="{{ route('admin.alat') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">
                            Batal 
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>