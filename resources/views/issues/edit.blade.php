@extends('layouts.app')

@section('title', 'Edit Issue #' . $issue->id)

@section('content')
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <nav class="flex gap-1 text-sm text-gray-500">
                    <a href="{{ route('issues.index') }}" class="hover:text-gray-700">Issues</a>
                    <span>/</span>
                    <a href="{{ route('issues.show', $issue) }}" class="hover:text-gray-700">#{{ $issue->id }}</a>
                    <span>/</span>
                    <span class="text-gray-900">Edit</span>
                </nav>
                <h1 class="mt-3 text-2xl font-semibold text-gray-900">Edit issue</h1>
                <p class="mt-1 text-sm text-gray-500">Last updated {{ $issue->updated_at->diffForHumans() }}</p>
            </div>

            @include('partials.validation-errors')

            <div class="p-6 bg-white rounded-lg shadow-sm">
                <form method="POST" action="{{ route('issues.update', $issue) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label for="title" class="block mb-1 text-sm font-medium text-gray-700">
                            Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title', $issue->title) }}"
                            autofocus
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('title') border-red-300 @enderror">
                        @error('title')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="description" class="block mb-1 text-sm font-medium text-gray-700">Description</label>
                        <textarea id="description" name="description" rows="5"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm @error('description') border-red-300 @enderror">{{ old('description', $issue->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-3">
                        <div>
                            <label for="project_id" class="block mb-1 text-sm font-medium text-gray-700">Project</label>
                            <select id="project_id" name="project_id"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">No project</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}"
                                        {{ old('project_id', $issue->project_id) == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="status" class="block mb-1 text-sm font-medium text-gray-700">Status</label>
                            <select id="status" name="status"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="open" {{ old('status', $issue->status) == 'open' ? 'selected' : '' }}>Open
                                </option>
                                <option value="in_progress"
                                    {{ old('status', $issue->status) == 'in_progress' ? 'selected' : '' }}>In progress
                                </option>
                                <option value="closed" {{ old('status', $issue->status) == 'closed' ? 'selected' : '' }}>
                                    Closed</option>
                            </select>
                        </div>

                        <div>
                            <label for="priority" class="block mb-1 text-sm font-medium text-gray-700">Priority</label>
                            <select id="priority" name="priority"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="">None</option>
                                <option value="low" {{ old('priority', $issue->priority) == 'low' ? 'selected' : '' }}>
                                    Low</option>
                                <option value="medium"
                                    {{ old('priority', $issue->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority', $issue->priority) == 'high' ? 'selected' : '' }}>
                                    High</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Save changes
                        </button>
                        <a href="{{ route('issues.show', $issue) }}"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

            {{-- Danger zone --}}
            <div class="p-6 mt-8 bg-white border border-red-200 rounded-lg shadow-sm">
                <h3 class="mb-1 text-sm font-medium text-red-800">Danger zone</h3>
                <p class="mb-4 text-sm text-gray-500">Deleting this issue cannot be undone.</p>
                @include('partials.delete-form', [
                    'action' => route('issues.destroy', $issue),
                    'label' => 'Delete this issue',
                ])
            </div>

        </div>
    </div>
@endsection
