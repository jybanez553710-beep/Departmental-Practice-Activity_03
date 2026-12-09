<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Inventory Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Filter Form -->
                <form action="{{ route('reports.index') }}" method="GET" class="mb-6 flex flex-wrap gap-4 items-end bg-gray-50 p-4 rounded border">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Category</label>
                        <select name="category" class="border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">All Categories</option>
                            <option value="Fiction" {{ request('category') == 'Fiction' ? 'selected' : '' }}>Fiction</option>
                            <option value="Nonfiction" {{ request('category') == 'Nonfiction' ? 'selected' : '' }}>Nonfiction</option>
                            <option value="Academic" {{ request('category') == 'Academic' ? 'selected' : '' }}>Academic</option>
                            <option value="Children's Books" {{ request('category') == "Children's Books" ? 'selected' : '' }}>Children's Books</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Availability</label>
                        <select name="availability_status" class="border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">All Statuses</option>
                            <option value="Available" {{ request('availability_status') == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Unavailable" {{ request('availability_status') == 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>

                    <div>
                        <button type="submit" style="background-color: #3b82f6; color: white; padding: 8px 16px; border-radius: 4px; font-weight: bold;">Apply Filters</button>
                        <a href="{{ route('reports.index') }}" style="background-color: #6b7280; color: white; padding: 8px 16px; border-radius: 4px; font-weight: bold; margin-left: 8px; text-decoration: none;">Reset Filters</a>
                    </div>
                </form>

                <!-- EXPORT BUTTONS GO HERE -->
                <div class="mb-6 flex gap-2">
                    <!-- Pass current filters to the export routes using request()->query() -->
                    <a href="{{ route('reports.pdf', request()->query()) }}" style="background-color: #ef4444; color: white; padding: 8px 16px; border-radius: 4px; font-weight: bold; text-decoration: none;">Export to PDF</a>
                    <a href="{{ route('reports.excel', request()->query()) }}" style="background-color: #10b981; color: white; padding: 8px 16px; border-radius: 4px; font-weight: bold; text-decoration: none;">Export to Excel (.xlsx)</a>
                </div>

                <!-- Message when no records match -->
                @if($books->isEmpty() && $hasFilters)
                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4" role="alert">
                        <p>No records match the selected filters.</p>
                    </div>
                @endif

                <!-- Report Table -->
                <table class="min-w-full divide-y divide-gray-200 mt-4">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Author</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($books as $book)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $book->title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $book->author }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $book->category }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">₱{{ number_format($book->unit_price, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $book->availability_status == 'Available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $book->availability_status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">No books found in the inventory.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>