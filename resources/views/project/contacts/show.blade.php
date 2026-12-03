<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Pesan Kontak') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">{{ $contact->subject ?? 'Tanpa Subjek' }}</h2>
                        <p class="text-sm text-gray-500">Dari: <span class="font-semibold">{{ $contact->name }}</span> ({{ $contact->email }}) • {{ $contact->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <a href="{{ route('project.contacts.index') }}" class="text-sm text-gray-600 hover:text-gray-900 bg-gray-100 px-3 py-2 rounded">
                        &larr; Kembali
                    </a>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg text-gray-800 whitespace-pre-line leading-relaxed">
                    {{ $contact->message }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>