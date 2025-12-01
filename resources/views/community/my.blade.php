<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Komunitas Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if($communities->isEmpty())
                        <p class="text-gray-500">Kamu belum join komunitas apa pun.</p>
                        <a href="{{ route('communities.index') }}" class="text-indigo-600 hover:underline mt-2 inline-block">
                            Lihat daftar komunitas
                        </a>
                    @else
                        <div class="space-y-4">
                            @foreach($communities as $community)
                                <div class="flex justify-between items-center p-4 border rounded">
                                    {{-- <span class="font-medium">{{ $community->name }}</span> --}}
                                    <a href="{{ route('communities.show', $community) }}" class="hover:underline font-medium text-black">
                                        {{ $community->name }}
                                    </a>
                                    <form action="{{ route('communities.leave', $community) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Yakin leave?')">
                                            Leave
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-6">
                        <a href="{{ route('communities.index') }}" class="text-indigo-600 hover:underline">
                            &larr; Kembali ke daftar komunitas
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
