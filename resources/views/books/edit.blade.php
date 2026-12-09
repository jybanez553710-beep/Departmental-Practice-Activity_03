<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('books.update', $book) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Book Title</label>
                        <input type="text" name="title" value="{{ old('title', $book->title) }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Author</label>
                        <input type="text" name="author" value="{{ old('author', $book->author) }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Category</label>
                        <select name="category" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="Fiction" {{ old('category', $book->category) == 'Fiction' ? 'selected' : '' }}>Fiction</option>
                            <option value="Nonfiction" {{ old('category', $book->category) == 'Nonfiction' ? 'selected' : '' }}>Nonfiction</option>
                            <option value="Academic" {{ old('category', $book->category) == 'Academic' ? 'selected' : '' }}>Academic</option>
                            <option value="Children's Books" {{ old('category', $book->category) == "Children's Books" ? 'selected' : '' }}>Children's Books</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Unit Price (PHP)</label>
                        <input type="number" step="0.01" name="unit_price" value="{{ old('unit_price', $book->unit_price) }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Availability Status</label>
                        <select name="availability_status" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="Available" {{ old('availability_status', $book->availability_status) == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Unavailable" {{ old('availability_status', $book->availability_status) == 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('books.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">Cancel</a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Book</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>