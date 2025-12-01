<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">My Hobbies</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg">Daftar Hobi Kamu</h3>
                <a href="{{ route('hobbies.create') }}" class="bg-indigo-600 text-black px-4 py-2 rounded-md text-sm">
                    Tambah Hobi
                </a>
            </div>

            @if($hobbies->isEmpty())
                <div class="bg-white shadow-sm rounded p-6 text-gray-500">
                    Belum ada hobi. Yuk tambah!
                </div>
            @else
                <div class="space-y-4">
                    @foreach($hobbies as $hobby)
                        <div class="bg-white p-4 shadow-sm rounded flex justify-between">
                            <span>{{ $hobby->name }}</span>
                            <div>
                                <a href="{{ route('hobbies.edit', $hobby) }}" class="text-blue-500 mr-3">Edit</a>
                                <form action="{{ route('hobbies.destroy', $hobby) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500" onclick="return confirm('Hapus?')">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
