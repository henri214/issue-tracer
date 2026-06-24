@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Projects</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $projects->total() }}
                        {{ Str::plural('project', $projects->total()) }}</p>
                </div>
                <a href="{{ route('projects.create') }}"
                    class="px-4 py-2 text-sm font-medium bg-indigo-600 rounded-md hover:bg-indigo-700">
                    + New project
                </a>
            </div>

            @if (session('success'))
                <div class="p-4 mb-6 text-sm text-green-700 bg-green-100 rounded-lg">{{ session('success') }}</div>
            @endif

            @if ($projects->isEmpty())
                <div class="py-16 text-center bg-white rounded-lg shadow-sm">
                    <p class="mb-3 text-4xl">📁</p>
                    <h3 class="text-base font-medium text-gray-900">No projects yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Create your first project to start tracking issues.</p>
                </div>
            @else
                <div class="overflow-hidden bg-white rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Name</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Issues</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Open</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Created</th>
                                <th class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($projects as $project)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('projects.show', $project) }}"
                                            class="font-medium text-gray-900 hover:text-indigo-600">
                                            {{ $project->name }}
                                        </a>
                                        @if ($project->description)
                                            <p class="mt-0.5 text-xs text-gray-400">
                                                {{ Str::limit($project->description, 60) }}</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $project->issues_count ?? $project->issues->count() }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @php $open = $project->open_issues_count ?? $project->issues->where('status','open')->count() @endphp
                                        @if ($open)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {{ $open }} open
                                            </span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $project->created_at->format('M j, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('projects.edit', $project) }}"
                                                class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                            @include('partials.delete-form', [
                                                'action' => route('projects.destroy', $project),
                                            ])
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">{{ $projects->links() }}</div>
            @endif

        </div>
    </div>
@endsection
