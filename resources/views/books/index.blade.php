<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Books') }}
            </h2>
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('books.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Add Book
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <table class="w-full whitespace-no-wrap">
                        <thead>
                            <tr class="text-left font-bold border-b">
                                <th class="pb-4 pt-4 px-6">Title</th>
                                <th class="pb-4 pt-4 px-6">Author</th>
                                <th class="pb-4 pt-4 px-6">ISBN</th>
                                <th class="pb-4 pt-4 px-6">Available/Total</th>
                                @if(auth()->user()->role === 'admin')
                                <th class="pb-4 pt-4 px-6">Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $book)
                                <tr class="hover:bg-gray-100 focus-within:bg-gray-100 border-b">
                                    <td class="border-t px-6 py-4">{{ $book->title }}</td>
                                    <td class="border-t px-6 py-4">{{ $book->author }}</td>
                                    <td class="border-t px-6 py-4">{{ $book->isbn }}</td>
                                    <td class="border-t px-6 py-4">
                                        <span class="{{ $book->available_copies > 0 ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $book->available_copies }}
                                        </span> / {{ $book->total_copies }}
                                    </td>
                                    @if(auth()->user()->role === 'admin')
                                    <td class="border-t px-6 py-4 flex gap-2">
                                        <a href="{{ route('books.edit', $book) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                    </td>
                                    @endif
                                </tr>
                            @endforeach
                            @if($books->isEmpty())
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="border-t px-6 py-4 text-center">No books found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
