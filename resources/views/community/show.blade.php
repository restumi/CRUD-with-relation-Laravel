<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Komunitas: ' . $community->name) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="mb-6">
                        <h3 class="text-lg font-medium">Daftar Member ({{ $community->users->count() }})</h3>
                    </div>

                    @if($community->users->isEmpty())
                        <p class="text-gray-500">Belum ada member di komunitas ini.</p>
                    @else
                        <div class="space-y-3">
                            @foreach($community->users as $user)
                                <div class="flex items-center p-3 bg-gray-50 rounded">
                                    <div class="font-medium">{{ $user->name }}</div>
                                    <div class="text-sm text-gray-500 ml-2">{{ $user->email }}</div>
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
