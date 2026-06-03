@extends('layouts.app')

@section('title', 'Edit Data Karyawan')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Data Karyawan</h1>
    <p class="text-gray-500">Perbarui informasi karyawan</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <form action="{{ route('karyawan.update', $employee->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $employee->name) }}"
                       required
                       class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">NIP</label>
                <input type="text"
                       name="nip"
                       value="{{ old('nip', $employee->nip) }}"
                       required
                       class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Jabatan</label>
                <input type="text"
                       name="position"
                       value="{{ old('position', $employee->position) }}"
                       required
                       class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Gaji Pokok</label>
                <input type="number"
                       name="salary"
                       value="{{ old('salary', $employee->salary) }}"
                       required
                       class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal Bergabung</label>
                <input type="date"
                       name="join_date"
                       value="{{ old('join_date', $employee->join_date) }}"
                       required
                       class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm">
            </div>

        </div>

        <div class="pt-4">
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                    Update Data
                </button>
        </div>
    </form>
</div>

@endsection