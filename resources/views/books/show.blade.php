<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-4">
                    <strong class="text-gray-700">Title:</strong>
                    <p class="text-lg">{{ $book->title }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Author:</strong>
                    <p>{{ $book->author }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Category:</strong>
                    <p>{{ $book->category }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Unit Price:</strong>
                    <p>₱{{ number_format($book->unit_price, 2) }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Description:</strong>
                    <p>{{ $book->description }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Availability:</strong>
                    <p class="{{ $book->availability_status == 'Available' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $book->availability_status }}
                    </p>
                </div>

                <div class="mt-6 border-t pt-4">
                    <a href="{{ route('books.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>