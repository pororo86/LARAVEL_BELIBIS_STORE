<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Product
        </h2>
    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 bg-white border-b border-gray-200">

                    {{-- Judul --}}
                    <div class="flex justify-between items-center mb-5">

                        <h3 class="text-lg font-semibold">
                            Data Product
                        </h3>

                        <div class="flex gap-3">

                            {{-- Tambah --}}
                            <a
                                href="{{ route('product.create') }}"
                                class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg shadow"
                            >
                                + Tambah Product
                            </a>

                            {{-- Cetak PDF --}}
                            <a
                                href="{{ route('product.cetakPdf') }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow"
                            >
                                Cetak PDF
                            </a>

                        </div>

                    </div>

                    {{-- Notifikasi --}}
                    @if(session('success'))

                        <div
                            class="
                                bg-green-100
                                border
                                border-green-400
                                text-green-700
                                px-4
                                py-3
                                rounded
                                mb-4
                            "
                        >

                            {{ session('success') }}

                        </div>

                    @endif

                    {{-- Table --}}
                    <div class="overflow-x-auto">

                        <table class="w-full border border-gray-200">

                            <thead class="bg-gray-100">

                                <tr>

                                    <th class="p-3 border text-center">
                                        No
                                    </th>

                                    <th class="p-3 border">
                                        Nama
                                    </th>

                                    <th class="p-3 border text-center">
                                        Gambar
                                    </th>

                                    <th class="p-3 border">
                                        Deskripsi
                                    </th>

                                    <th class="p-3 border">
                                        Harga
                                    </th>

                                    <th class="p-3 border text-center">
                                        Stock
                                    </th>

                                    <th class="p-3 border text-center">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($product as $row)

                                    <tr class="hover:bg-gray-50">

                                        {{-- Nomor --}}
                                        <td class="p-3 border text-center">

                                            {{ $loop->iteration }}

                                        </td>

                                        {{-- Nama --}}
                                        <td class="p-3 border font-medium">

                                            {{ $row->name }}

                                        </td>

                                        {{-- Gambar --}}
                                        <td class="p-3 border text-center">

                                            @if($row->image)

                                                <img
                                                    src="{{ asset('storage/' . $row->image) }}"
                                                    alt="{{ $row->name }}"
                                                    class="
                                                        w-20
                                                        h-20
                                                        object-cover
                                                        rounded-lg
                                                        shadow
                                                        mx-auto
                                                    "
                                                >

                                            @else

                                                <span class="text-gray-500 text-sm">
                                                    Tidak ada gambar
                                                </span>

                                            @endif

                                        </td>

                                        {{-- Deskripsi --}}
                                        <td class="p-3 border">

                                            {{ $row->descriptions }}

                                        </td>

                                        {{-- Harga --}}
                                        <td class="p-3 border font-semibold text-green-700">

                                            Rp
                                            {{ number_format($row->price, 0, ',', '.') }}

                                        </td>

                                        {{-- Stock --}}
                                        <td class="p-3 border text-center">

                                            {{ $row->stock }}

                                        </td>

                                        {{-- Tombol --}}
                                        <td class="p-3 border">

                                            <div class="flex gap-2 flex-wrap justify-center">

                                                {{-- Detail --}}
                                                <a
                                                    href="{{ route('product.show', $row->id) }}"
                                                    class="
                                                        bg-gray-500
                                                        hover:bg-gray-600
                                                        text-white
                                                        px-3
                                                        py-1
                                                        rounded
                                                        text-sm
                                                    "
                                                >
                                                    Lihat
                                                </a>

                                                {{-- Edit --}}
                                                <a
                                                    href="{{ route('product.edit', $row->id) }}"
                                                    class="
                                                        bg-yellow-500
                                                        hover:bg-yellow-600
                                                        text-white
                                                        px-3
                                                        py-1
                                                        rounded
                                                        text-sm
                                                    "
                                                >
                                                    Edit
                                                </a>

                                                {{-- Hapus --}}
                                                <form
                                                    action="{{ route('product.destroy', $row->id) }}"
                                                    method="POST"
                                                >

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                                        class="
                                                            bg-red-500
                                                            hover:bg-red-600
                                                            text-white
                                                            px-3
                                                            py-1
                                                            rounded
                                                            text-sm
                                                        "
                                                    >
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="7"
                                            class="
                                                text-center
                                                p-6
                                                text-gray-500
                                            "
                                        >

                                            Belum ada data product.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>