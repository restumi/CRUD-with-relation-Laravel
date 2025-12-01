<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Komunitas Hobi</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('communities.create') }}" class="bg-indigo-600 text-black px-4 py-2 rounded-md text-sm">
                    Buat Komunitas Baru
                </a>
                <a href="{{ route('communities.my') }}" class="ml-3 text-black">Lihat Komunitas Saya</a>
            </div>

            @if($communities->isEmpty())
                <div class="bg-white p-6 rounded shadow-sm">Belum ada komunitas.</div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($communities as $community)
                        <div class="bg-white p-6 rounded shadow-sm">
                            <a href="{{ route('communities.show', $community) }}" class="font-bold text-lg hover:underline">{{ $community->name }}</a>
                            <div class="mt-4">
                                @if(auth()->user()->communities->contains($community->id))
                                    <form action="{{ route('communities.leave', $community) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500">Leave</button>
                                    </form>
                                @else
                                    <form action="{{ route('communities.join', $community) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="text-green-600">Join</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
