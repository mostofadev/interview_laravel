@extends('layouts.layout')

@section('content')
<div class="min-h-screen bg-gray-100 p-6 pt-24">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">Book</h2>
            <a href="{{ route('book.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow">
               Add Book
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                           @forelse($book as $index => $books)
                             <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $courses->firstItem() + $index ?? $index + 1 }}</td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{-- @if ($books->image)
                                        <img src="{{ asset('storage/' . $books->image) }}" alt="{{ $books->title }}">
                                     
                                    @else
                                        <div class="w-16 h-12 bg-gray-100 flex items-center justify-center text-xs text-gray-400 rounded">
                                            No Image
                                        </div>
                                    @endif --}}
                                        
                                </td>

                                <td class="px-6 py-4 whitespace-normal max-w-xs text-sm text-gray-800">
                                    {{ $books->title }}
                                </td>

                                <td class="px-6 py-4 whitespace-normal max-w-lg text-sm text-gray-600">
                                    {{ $books->description }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-800">
                                    ৳  {{ $books->price }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                   @if ($books->status === 'active')
                                       <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Active
                                        </span>
                                   @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Inactive
                                        </span>
                                   @endif
                                        
                                 
                                       
                                    
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                   {{-- action --}}

                                   <a href="{{ route('book.update',$books->id) }}"> update</a>
                                   <form action="{{ route('book.delete',$books->id) }}" method="post">
                                    <button type="submit">delete</button>
                                   </form>
                                </td>
                            </tr>
                             @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    No books found.
                                </td>
                            </tr>
                            
                           @endforelse
                       
                             
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 bg-gray-50">
                {{-- Pagination (if $courses is paginator) --}}
               
            </div>
        </div>
    </div>
</div>
@endsection
