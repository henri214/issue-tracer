@extends('layouts.app')

@section('title', 'Edit ' . $project->name)

@section('content')
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <nav class="flex gap-1 text-sm text-gray-500">
                    <a href="{{ route('projects.index') }}" class="hover:text-gray-700">Projects</a>
                    <span>/</span>
                    <a href="{{ route('projects.show', $project) }}" class="hover:text-gray-700">{{ $project->name }}</a>
                    <span>/</span>
                    <span class="text-gray-900">Edit</span>
                </nav>
                <h1 class="mt-3 text-2xl font-semibold text-gray-900">Edit project</h1>
            </div>

            @include('partials.validation-errors')

            <div class="p-6 bg-white rounded-lg shadow-sm">
                <form method="POST" action="{{ route('projects.update', $project) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label for="name" class="block mb-1 text-sm font-medium text-gray-700">
                            Project name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $project->name) }}"
                            autofocus
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('name') border-red-300 @enderror">
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="description" class="block mb-1 text-sm font-medium text-gray-700">Description</label>
                        <textarea id="description" name="description" rows="4"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('description') border-red-300 @enderror">{{ old('description', $project->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                            Save changes
                        </button>
                        <a href="{{ route('projects.show', $project) }}"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

            {{-- Danger zone --}}
            <div class="p-6 mt-8 bg-white border border-red-200 rounded-lg shadow-sm">
                <h3 class="mb-1 text-sm font-medium text-red-800">Danger zone</h3>
                <p class="mb-4 text-sm text-gray-500">Deleting this project cannot be undone.</p>
                @include('partials.delete-form', [
                    'action' => route('projects.destroy', $project),
                    'label' => 'Delete this project',
                ])
            </div>

        </div>
    </div>
@endsection
