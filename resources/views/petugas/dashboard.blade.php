<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Dashboard Petugas
        </h2>
    </x-slot>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            {{ session('error') }}
        </div>
        
    @endif
        
    @endif

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-md rounded-xl p-8">
                <h3 class="text-xl font-semibold text-gray-700 mb-6">
                    Daftar Permintaan Peminjaman
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase">Peminjam</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase">Alat</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 uppercase">Status</th>
                                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>

<tbody class="bg-white divide-y divide-gray-200">
                    @forelse($peminjamans as $p)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $p->user->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $p->alat->nama_alat }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $p->tanggal_pinjam }}<span class="text-xs text-gray-400">s/d</span>{{ $p->tanggal_kembali }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if ($p->status == 'menunggu')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                        @elseif($p->status == 'disetujui')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Sedang Dipinjam</span>
                        @elseif($p->status == 'ditolak')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Ditolak</span>
                        @elseif($p->status == 'kembali')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>

                <div class="text-xs text-gray-400 mt-1">Kembali: {{ $p->tgl_dikembalikan }}</div>
            @endif
        </td>

        {{-- Tombol Aksi --}}
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-1">

                 @if ($p->status == 'menunggu')
                {{-- Tombol Setujui --}}
                 <form action="{{ route('petugas.approve', $p->id) }}" method="POST" class="inline">
                   @csrf @method('PATCH')
                  <button onclick="return confirm('Setujui peminjaman ini?')"
                 class="bg-green-500 hover:bg-green-600 text-white text-xs font-semibold px-3 py-1 rounded">
                   ✓ Setujui
                </button>
                </form>

                 {{-- Tombol Tolak --}}
                <form action="{{ route('petugas.reject', $p->id) }}" method="POST" class="inline">
                     @csrf @method('PATCH')
                <button onclick="return confirm('Tolak peminjaman ini?')"
                 class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded">
                ✗ Tolak
                 </button>
                </form>

                  @elseif($p->status == 'disetujui')
                    {{-- Tombol Proses Pengembalian --}}
                    <form action="{{ route('petugas.return', $p->id) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button onclick="return confirm('Tandai alat ini sudah dikembalikan?')"
                            class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded">
                            🔄 Proses Pengembalian
                        </button>
                    </form>

                @elseif($p->status == 'kembali')
                    <span class="bg-green-500 text-white text-xs font-semibold px-3 py-1 rounded">
                        ✓ Selesai
                    </span>

                @else
                 @endif

                  </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                              Tidak ada data peminjaman
                            </td>
                        </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>