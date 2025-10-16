@extends('admin.layouts.default.dashboard')
@section('title', 'Tips Kerja')
@section('content')
    <div class="p-6">

        <div class="flex items-center justify-between mb-4 text-md text-bold">
            <div class="flex items-center gap-3 ">
                <span class="font-medium">Semua (6)</span> |
                <a href="#" class="text-blue-500 ">Telah Terbit (0)</a> |
                <a href="#" class="text-blue-500 ">Draf ({{ $totaltipskerja }})</a>
            </div>
            <a href="{{ Route('tipskerja.tambah') }}">

                <button class="bg-orange-500 hover:bg-orange-700 text-white px-4 py-2 rounded-md">
                    Buat Post
                </button>
            </a>
        </div>

        <form action="{{ route('tipskerja') }}" method="GET">
            <div class="flex items-center gap-2 mb-4">
                <select name="sort_by" class="border border-gray-300 rounded-md px-3 py-1 text-sm">
                    <option value="">Urutkan</option>
                    <option value="tanggal" {{ request('sort_by') == 'tanggal' ? 'selected' : '' }}>Tanggal</option>
                    <option value="judul" {{ request('sort_by') == 'judul' ? 'selected' : '' }}>Judul</option>
                    <option value="penulis" {{ request('sort_by') == 'penulis' ? 'selected' : '' }}>Penulis</option>
                </select>
                <button type="submit"
                    class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded-md text-sm">Terapkan</button>
                <div class="ml-auto flex items-center gap-2">
                    <input type="text" name="search" placeholder="nama/tanggal..."
                        class="border rounded-md px-3 py-1 text-sm" value="{{ request('search') }}" />
                    <button type="submit"
                        class="bg-gray-700 hover:bg-gray-800 text-white px-3 w-[98px] py-1 rounded-md text-sm">Cari</button>
                </div>
            </div>
        </form>


        <form action="{{ route('tipskerja.hapus') }}" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex items-center gap-2 mb-4">
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md text-sm">Hapus</button>
            </div>

            <div class="overflow-x-auto rounded-lg shadow">

                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-orange-500 text-white text-left text-sm">
                            <th class="px-3 py-3">
                                <input type="checkbox" name="ids[]" id="select-all"
                                    class="w-4 h-4 text-black border-gray-300 rounded focus:ring-0">
                            </th>
                            <th class="px-7 py-3">Judul</th>
                            <th class="px-4 py-3">Penulis</th>
                            <th class="px-4 py-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($tipskerja as $row)
                            <tr class="odd:bg-white even:bg-gray-100 hover:bg-gray-200 ">
                                <td class="px-3 py-2"><input type="checkbox" name="ids[]" value="{{ $row->id }}"
                                        class="w-4 h-4 text-black border-gray-300 rounded focus:ring-0">
                                </td>
                                <td class="px-7 py-2 text-blue-500 ">
                                    <a href="{{ route('tipskerja.edit', $row->id) }}">
                                        {{ $row->judul }}
                                    </a>
                                </td>
                                <td class="px-4 py-2">{{ $row->user->name }}</td>
                                <td class="px-4 py-2">{{ $row->created_at->format('d-m-Y') }}</td>
                            </tr>
                            {{-- <tr class="odd:bg-white even:bg-gray-100 hover:bg-gray-200 ">
                    <td class="px-3 py-2"><input type="checkbox"></td>
                    <td class="px-7 py-2 text-blue-500 ">Tips Bekerja Yang Tidak Membuatmu Stress</td>
                    <td class="px-4 py-2">Zharif</td>
                    <td class="px-4 py-2">4/6/2004</td>
                </tr> --}}

                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                    No Tips Kerja found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const selectAll = document.getElementById('select-all');
            const checkboxes = document.querySelectorAll('input[name="ids[]"]');

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                });

                // kalau salah satu di-uncheck, header otomatis ikut uncheck
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        if (!this.checked) {
                            selectAll.checked = false;
                        } else if ([...checkboxes].every(cb => cb.checked)) {
                            selectAll.checked = true;
                        }
                    });
                });
            }
        });
    </script>


@endsection
