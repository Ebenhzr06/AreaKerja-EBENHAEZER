@extends('admin.layouts.default.dashboard')
@section('title', 'Detail Event')
@section('content')

    <div class="px-4 pt-6">
        <div>
            <button type="button"
                onclick="if (document.referrer && document.referrer !== window.location.href) {
                 window.location.href = document.referrer;
             } else {
                 window.location.href = '{{ route('event') }}'; // fallback ke daftar event
             }"
                class="absolute text-gray-400 hover:text-gray-600 transition-colors mx-2">
                <svg class="h-10 w-10" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <title>Tutup</title>
                    <path
                        d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.15 2.758 3.152a1.2 1.2 0 0 1 0 1.697z" />
                </svg>
            </button>
        </div>
        <div class=" flex  items-center mr-4">
            <div class="text-center justify-center w-full">
                <div class="w-full flex justify-end gap-2 mb-2 text-center">
                    <p class="items-center text-center mt-1 text-lg font-semibold">Status</p>
                    <form action="{{ route('event.toggleStatus', $event->id) }}" method="POST">
                        @csrf


                        @if ($event->status == 'buka')
                            <button type="submit"
                                class="h-8 w-20 text-center text-white
                        font-medium rounded-md text-sm px-5 bg-green-500 hover:bg-green-700 focus:ring-primary-800">
                                {{ $event->status }}
                            </button>
                        @else
                            <button type="submit"
                                class="h-8 w-20 text-center text-white
                        font-medium rounded-md text-sm px-5 bg-red-500 hover:bg-red-700 focus:ring-primary-800">
                                {{ $event->status ?? 'tutup' }}
                            </button>
                        @endif
                    </form>
                    <form action="{{ route('event.hapus', $event->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="h-8 w-36 text-white
                            font-medium rounded-md text-sm px-5 bg-red-500 hover:bg-red-700 focus:ring-primary-800">
                            Hapus
                        </button>

                    </form>

                </div>
                <div class="flex">

                    <p class="ml-4 mt-5 text-start text-xl w-full font-semibold">
                        {{ \Carbon\Carbon::parse($event->tanggal)->format('d F Y') }}</p>
                    <div class="w-full flex justify-end gap-2  ">
                        <a href="{{ Route('event.edit', $event->id) }}">

                            <button type="button"
                                class="h-8 w-36 text-white
                            font-medium rounded-md text-sm px-5 bg-blue-500 hover:bg-blue-700 focus:ring-primary-800">
                                Edit Event
                            </button>
                        </a>
                        <button type="button"
                            class="h-8 w-36 text-white
                        font-medium rounded-md text-sm px-5 bg-blue-500 hover:bg-blue-700 focus:ring-primary-800">
                            Lihat Partisipan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div>
            @if ($event->image)
                <div id="oldImage" class="mx-4 ml-4">
                    <img src="{{ asset('storage/' . $event->image) }}" class="w-full h-96 rounded-lg mr-10">
                </div>
            @endif


            <div class="mx-4 mb-3 mt-6 text-2xl font-semibold text-gray-900">
                Event
            </div>
            <div class="ml-4 mb-6 text-xl font-semibold text-gray-900">
                {!! $event->isi !!}
            </div>
        </div>

        <div class="mx-4 mb-4 text-2xl font-semibold text-gray-900">
            <h1>Detail Acara</h1>
        </div>

        <div class="mx-4 text-xl font-semibold text-gray-900 flex">
            <svg class="w-6 h-6 text-gray-800 mr-2 mt-1" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            Waktu: {{ \Carbon\Carbon::parse($event->tanggal)->format('d F Y') }}
            ( {{ \Carbon\Carbon::parse($event->mulai)->format('H:i') }} -
            {{ \Carbon\Carbon::parse($event->selesai)->format('H:i') }} ) WIB
        </div>

        <div class="mx-4 mb-6 text-xl font-semibold text-gray-900 flex">
            <svg class="w-6 h-6 text-gray-800 mr-2 mt-1" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.8 13.938h-.011a7 7 0 1 0-11.464.144h-.016l.14.171c.1.127.2.251.3.371L12 21l5.13-6.248c.194-.209.374-.429.54-.659l.13-.155Z" />
            </svg>
            Lokasi: {{ $event->lokasi }}
        </div>

        <div class="mx-4 mb-4 text-2xl font-semibold text-gray-900">
            <h1>Detail Kegiatan :</h1>
        </div>

        <div class="relative overflow-x-auto border-2 border-orange-500 rounded-xl mx-4">

            <table class="w-full  text-center text-gray-400 ">
                <thead class="text-xl bg-white text-gray-900">
                    <tr>
                        <th scope="col" class="px-6 py-3 border-r-2 border-orange-500 rounded-lg">Waktu</th>
                        <th scope="col" class="px-6 py-3 w-full ">Acara</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($event->daftar_kegiatan)
                        @foreach ($event->daftar_kegiatan as $kegiatan)
                            <tr class="bg-white text-gray-700 font-medium text-lg border-t-2 border-orange-500">
                                <td class="px-6 py-4  border-orange-500 rounded-lg">{{ $kegiatan['jam'] }}</td>
                                <td class="px-6 py-4 border-l-2  border-orange-500 rounded-lg">{{ $kegiatan['kegiatan'] }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="2" class="px-6 py-4 text-center text-gray-500">Ga ada kegiatan</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="mb-4 flex justify-center items-center mr-4">

            <button type="button"
                class=" text-white
                    font-medium rounded-md text-lg px-5 bg-orange-500 hover:bg-orange-700 focus:ring-primary-800 mt-10 items-center justify-center h-10">
                Mendaftar
            </button>
        </div>
        <br>
    </div>

@endsection
