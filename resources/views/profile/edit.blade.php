<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if(session('success'))
                        <div class="mb-4 text-sm font-medium text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <!-- Bio -->
                        <div class="mt-4">
                            <x-input-label for="bio" :value="__('Bio')" />
                            <x-text-input
                                id="bio"
                                class="block mt-1 w-full"
                                type="text"
                                name="bio"
                                :value="old('bio', auth()->user()->profile?->bio)"
                                />
                        </div>

                        <!-- Phone Number -->
                        <div class="mt-4">
                            <x-input-label for="number_phone" :value="__('Phone Number')" />
                            <x-text-input
                                id="number_phone"
                                class="block mt-1 w-full"
                                type="number"
                                name="number_phone"
                                :value="old('number_phone', auth()->user()->profile?->number_phone)"
                                />
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                {{ __('Save') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
