<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Borrowings') }}
            </h2>
            <a href="{{ route('borrowings.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Borrow a Book
            </a>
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

                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <table class="w-full whitespace-no-wrap">
                        <thead>
                            <tr class="text-left font-bold border-b">
                                <th class="pb-4 pt-4 px-6">Book Title</th>
                                @if(auth()->user()->role === 'admin')
                                <th class="pb-4 pt-4 px-6">User</th>
                                @endif
                                <th class="pb-4 pt-4 px-6">Borrowed At</th>
                                <th class="pb-4 pt-4 px-6">Due Date</th>
                                <th class="pb-4 pt-4 px-6">Returned At</th>
                                <th class="pb-4 pt-4 px-6">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($borrowings as $borrowing)
                                <tr class="hover:bg-gray-100 focus-within:bg-gray-100 border-b">
                                    <td class="border-t px-6 py-4">{{ $borrowing->book->title }}</td>
                                    @if(auth()->user()->role === 'admin')
                                    <td class="border-t px-6 py-4">{{ $borrowing->user->name }}</td>
                                    @endif
                                    <td class="border-t px-6 py-4">{{ $borrowing->borrowed_at->format('Y-m-d') }}</td>
                                    <td class="border-t px-6 py-4">{{ $borrowing->due_date->format('Y-m-d') }}</td>
                                    <td class="border-t px-6 py-4">
                                        @if($borrowing->returned_at)
                                            <span class="text-green-600 font-semibold">{{ $borrowing->returned_at->format('Y-m-d') }}</span>
                                        @else
                                            <span class="text-orange-600 font-semibold">Not Returned</span>
                                        @endif
                                    </td>
                                    <td class="border-t px-6 py-4">
                                        @if(!$borrowing->returned_at)
                                            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" onsubmit="return confirm('Return this book?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-blue-600 hover:text-blue-900 font-bold">Return</button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 whitespace-nowrap">Returned</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            @if($borrowings->isEmpty())
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="border-t px-6 py-4 text-center">No borrowings found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
