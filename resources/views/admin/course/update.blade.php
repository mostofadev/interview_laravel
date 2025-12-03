@extends('layouts.layout')

@section('content')
    <div class="">
        <form action="{{ route('courses.update', $course->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="my-2 flex justify-center items-center">
                <div class=" bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-2xl font-semibold mb-4">Create New Course</h2>

                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 font-medium mb-2">Title</label>
                        <input type="text" value="{{ $course->title }}" name="title" id="title"
                            class="w-full border border-gray-300 p-2 rounded-lg">
                        @error('title')
                            <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
                        <textarea name="description" id="description" rows="4"
                            class="w-full border border-gray-300 p-2 rounded-lg">{{ $course->description }}</textarea>
                        @error('description')
                            <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="price" class="block text-gray-700 font-medium mb-2">Price</label>
                        <input type="number" value="{{ $course->price }}" name="price" id="price"
                            class="w-full border border-gray-300 p-2 rounded-lg">
                        @error('price')
                            <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="image" class="block text-gray-700 font-medium mb-2">Image</label>



                        <input type="file" name="image" id="image" class="w-full border border-gray-300 p-2 rounded-lg"
                            accept="image/*" onchange="previewImage(event)">
                        @if ($course->image)
                            <div class="mb-3">
                                <img id="old_image" src="{{ asset('storage/' . $course->image) }}"
                                    class="w-32 h-32 object-cover rounded border">
                            </div>
                        @endif
                        <div class="mt-3">
                            <img id="preview" src="" class="w-32 h-32 object-cover rounded border hidden">
                        </div>

                        @error('image')
                            <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <script>
                        function previewImage(event) {
                            const preview = document.getElementById('preview');
                            const oldImage = document.getElementById('old_image');

                            preview.src = URL.createObjectURL(event.target.files[0]);
                            preview.classList.remove('hidden');

                            if (oldImage) {
                                oldImage.style.display = 'none';
                            }
                        }
                    </script>


                    <div class="mb-4">
                        <label for="status" class="block text-gray-700 font-medium mb-2">Status</label>
                        <select name="status" id="status" class="w-full border border-gray-300 p-2 rounded-lg">
                            <option value="active" {{ $course->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $course->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow">
                            Create Course
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection