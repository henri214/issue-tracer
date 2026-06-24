@extends('layouts.app')

@section('title', 'Issues')

@section('content')
    {{-- @dd(request()->all()); --}}
    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Issues</h1>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $issues->total() }} {{ Str::plural('issue', $issues->total()) }}
                    </p>
                </div>

                <a href="{{ route('issues.create') }}"
                    class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                    + New issue
                </a>
            </div>
            <input type="text" id="search" placeholder="Search issues..." class="w-full p-2 mb-4 border rounded-md" />

            <div id="searchResults"></div>
            @if (session('success'))
                <div class="p-4 mb-6 text-sm text-green-700 bg-green-100 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filters --}}
            <form method="GET" action="{{ route('issues.index') }}"
                class="flex flex-wrap gap-3 p-4 mb-6 bg-white rounded-lg shadow-sm">

                {{-- STATUS --}}
                <div class="flex-1 min-w-36">
                    <label class="block mb-1 text-xs font-medium text-gray-500">Status</label>
                    <select name="status" onchange="this.form.submit()" class="w-full text-sm border-gray-300 rounded-md">
                        <option value="">All statuses</option>
                        <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In
                            progress
                        </option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                {{-- PRIORITY --}}
                <div class="flex-1 min-w-36">
                    <label class="block mb-1 text-xs font-medium text-gray-500">Priority</label>
                    <select name="priority" onchange="this.form.submit()" class="w-full text-sm border-gray-300 rounded-md">
                        <option value="">All priorities</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>

                {{-- TAGS --}}
                <div class="flex-1 min-w-36">
                    <label class="block mb-1 text-xs font-medium text-gray-500">Tag</label>

                    <select name="tag" onchange="this.form.submit()" class="w-full text-sm border-gray-300 rounded-md">
                        <option value="">All tags</option>

                        @foreach ($tags ?? [] as $tag)
                            <option value="{{ $tag->id }}" {{ request('tag') == $tag->id ? 'selected' : '' }}>
                                {{ $tag->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- BUTTONS --}}
                <div class="flex items-end gap-2">
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md">
                        Filter
                    </button>

                    @if (request()->hasAny(['status', 'priority', 'tag']))
                        <a href="{{ route('issues.index') }}" class="px-4 py-2 text-sm text-gray-700 border rounded-md">
                            Clear
                        </a>
                    @endif
                </div>

            </form>

            {{-- EMPTY STATE --}}
            @if ($issues->isEmpty())
                <div class="py-16 text-center bg-white rounded-lg shadow-sm">
                    <p class="mb-3 text-4xl">🔍</p>
                    <h3 class="text-base font-medium text-gray-900">No issues found</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Try adjusting filters or create a new issue.
                    </p>
                </div>
            @else
                {{-- TABLE --}}
                <div class="overflow-hidden bg-white rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Project</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Tags</th>
                                <th>Created</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @foreach ($issues as $issue)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 font-mono text-sm text-gray-400">
                                        {{ $issue->id }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <a href="{{ route('issues.show', $issue) }}"
                                            class="font-medium text-gray-900 hover:text-indigo-600">
                                            {{ $issue->title }}
                                        </a>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $issue->project->name ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @include('partials.badge-status', ['status' => $issue->status])
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="text-sm">
                                            {{ ucfirst($issue->priority) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        @include('partials.tag-list', ['tags' => $issue->tags])
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $issue->created_at->format('M j, Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-right">
                                        <a href="{{ route('issues.edit', $issue) }}" class="text-indigo-600">Edit</a>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="mt-6">
                    {{ $issues->appends(request()->query())->links() }}
                </div>

            @endif

        </div>
    </div>
    <script>
        const searchInput = document.getElementById('search');
        const results = document.getElementById('searchResults');

        let timeout;

        searchInput.addEventListener('input', () => {

            clearTimeout(timeout);

            timeout = setTimeout(async () => {

                const query = searchInput.value;

                const url = `/issues-search?q=${encodeURIComponent(query)}`;

                const res = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const data = await res.json();

                results.innerHTML = '';

                data.forEach(issue => {

                    results.innerHTML += `
                        <a href="/issues/${issue.id}"
                        class="block p-4 mb-2 bg-white border rounded hover:bg-gray-50">

                            <h3 class="font-semibold">
                                #${issue.id} ${issue.title}
                            </h3>

                            <p class="text-sm text-gray-600">
                                ${issue.description ?? ''}
                            </p>
                        </a>
                    `;
                });

            }, 300);

        });
    </script>
@endsection
