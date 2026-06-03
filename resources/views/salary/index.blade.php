@extends('layouts.app')

@section('title', 'Penggajian')

@section('content')

    {{-- ===== HEADER ===== --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Data Penggajian</h1>
            <p class="text-sm text-gray-400 mt-0.5">Kelola slip gaji seluruh karyawan</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- ===== FILTER ===== --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-500 font-medium">Bulan</label>
            <select class="text-sm border border-gray-200 rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option>Januari</option>
                <option>Februari</option>
                <option>Maret</option>
                <option>April</option>
                <option selected>Mei</option>
                <option>Juni</option>
                <option>Juli</option>
                <option>Agustus</option>
                <option>September</option>
                <option>Oktober</option>
                <option>November</option>
                <option>Desember</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-500 font-medium">Tahun</label>
            <select class="text-sm border border-gray-200 rounded-lg px-4 w-20 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option>2023</option>
                <option>2024</option>
                <option selected>2025</option>
            </select>
        </div>
        <button class="px-4 py-2 bg-gray-700 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition">
            Tampilkan
        </button>
    </div>

    {{-- ===== TABEL PENGGAJIAN ===== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-700">Periode: Mei 2025</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3 text-left font-semibold">No</th>
                        <th class="px-6 py-3 text-left font-semibold">Nama Karyawan</th>
                        <th class="px-6 py-3 text-left font-semibold">Jabatan</th>
                        <th class="px-6 py-3 text-right font-semibold">Gaji Pokok</th>
                        <th class="px-6 py-3 text-right font-semibold">Tunjangan</th>
                        <th class="px-6 py-3 text-right font-semibold">Potongan</th>
                        <th class="px-6 py-3 text-right font-semibold">Gaji Bersih</th>
                        <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">

                    @forelse ($salaries as $item)
                    
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-400">1</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-semibold text-xs shrink-0">B</div>
                                <span class="font-medium text-gray-800">{{ $item->employee->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $item->employee->position }}</td>
                        <td class="px-6 py-4 text-right text-gray-700">Rp {{ number_format($item->gaji_pokok, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-green-600 font-medium">+ Rp {{ number_format($item->tunjangan_makan + $item->tunjangan_transportasi, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-red-500 font-medium">- Rp {{ number_format($item->potongan, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right font-bold text-gray-800">Rp {{ number_format($item->gaji_bersih, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('gaji.show', $item->id) }}" class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition">Detail</a>
                                
                                <form action="{{ route('gaji.delete', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                        
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3 -3v6m5 5H7a2 2 0 01-2 -2V5a2 2 0 012 -2h5.586a1 1 0 01.707 .293l5.414 5.414A1 1 0 0117.586 11z" />
                                </svg>
                                Belum ada data penggajian
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
    {{-- ===== END TABEL ===== --}}

@endsection