@extends('layouts.app')

@section('title', 'New Tag')

@section('content')
    <div class="py-8">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <nav class="flex gap-1 text-sm text-gray-500">
                    <a href="{{ route('tags.index') }}" class="hover:text-gray-700">Tags</a>
                    <span>/</span>
                    <span class="text-gray-900">New tag</span>
                </nav>
                <h1 class="mt-3 text-2xl font-semibold text-gray-900">New tag</h1>
            </div>

            @include('partials.validation-errors')

            <div class="p-6 bg-white rounded-lg shadow-sm">
                <form method="POST" action="{{ route('tags.store') }}">
                    @csrf

                    <div class="mb-5">
                        <label for="name" class="block mb-1 text-sm font-medium text-gray-700">
                            Tag name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            placeholder="e.g. bug, feature, ui" autofocus
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('name') border-red-300 @enderror">
                        <p class="mt-1 text-xs text-gray-400">Use short, lowercase names.</p>
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Live preview --}}
                    <div class="mb-6">
                        <label class="block mb-2 text-sm font-medium text-gray-700">Preview</label>
                        <span id="tag-preview"
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">
                            {{ old('name') ?: 'my-tag' }}
                        </span>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium bg-indigo-600 rounded-md hover:bg-indigo-700">
                            Create tag
                        </button>
                        <a href="{{ route('tags.index') }}"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            const input = document.getElementById('name');
            const preview = document.getElementById('tag-preview');
            input.addEventListener('input', () => {
                preview.textContent = input.value || 'my-tag';
            });
        </script>
    @endpush

@endsection
