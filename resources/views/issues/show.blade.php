@extends('layouts.app')

@section('title', '#' . $issue->id . ' · ' . $issue->title)

@section('content')
    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav class="flex gap-1 mb-6 text-sm text-gray-500">
                @if ($issue->project)
                    <a href="{{ route('projects.index') }}" class="hover:text-gray-700">Projects</a>
                    <span>/</span>
                    <a href="{{ route('projects.show', $issue->project) }}" class="hover:text-gray-700">
                        {{ $issue->project->name }}
                    </a>
                    <span>/</span>
                @else
                    <a href="{{ route('issues.index') }}" class="hover:text-gray-700">Issues</a>
                    <span>/</span>
                @endif
                <span class="text-gray-900">#{{ $issue->id }}</span>
            </nav>

            {{-- HEADER --}}
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">
                        {{ $issue->title }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        @include('partials.badge-status', ['status' => $issue->status])

                        @php
                            $priorityClass = match ($issue->priority) {
                                'high' => 'bg-red-100 text-red-700',
                                'medium' => 'bg-yellow-100 text-yellow-700',
                                'low' => 'bg-green-100 text-green-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp

                        <span class="px-2.5 py-0.5 text-xs rounded-full {{ $priorityClass }}">
                            {{ ucfirst($issue->priority) }}
                        </span>

                        <span class="text-sm text-gray-400">
                            opened {{ $issue->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('issues.edit', $issue) }}"
                        class="px-3 py-1.5 text-sm border rounded-md hover:bg-gray-50">
                        Edit
                    </a>

                    @include('partials.delete-form', [
                        'action' => route('issues.destroy', $issue),
                    ])
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- MAIN --}}
                <div class="space-y-6 lg:col-span-2">

                    {{-- DESCRIPTION --}}
                    <div class="p-6 bg-white rounded-lg shadow-sm">
                        <h2 class="mb-3 text-xs font-medium text-gray-500 uppercase">
                            Description
                        </h2>

                        @if ($issue->description)
                            <p class="text-sm text-gray-700 whitespace-pre-wrap">
                                {{ $issue->description }}
                            </p>
                        @else
                            <p class="text-sm italic text-gray-400">
                                No description provided.
                            </p>
                        @endif
                    </div>

                    {{-- ADD COMMENT FORM --}}
                    <div class="p-4 bg-white rounded-lg shadow-sm">

                        <h2 class="mb-3 text-xs font-medium text-gray-500 uppercase">
                            Add Comment
                        </h2>

                        <div class="space-y-2">

                            <input type="text" id="author_name" class="w-full text-sm border-gray-300 rounded-md"
                                placeholder="Your name">

                            <textarea id="body" rows="3" class="w-full text-sm border-gray-300 rounded-md"
                                placeholder="Write a comment..."></textarea>

                            <button id="addComment" class="px-3 py-1 text-sm text-white bg-indigo-600 rounded-md">
                                Add Comment
                            </button>

                        </div>
                    </div>

                    {{-- COMMENTS --}}
                    <div id="commentsContainer" class="mt-6 space-y-4">

                        @forelse($issue->comments as $comment)
                            <div class="flex gap-3 mb-4">

                                <div>
                                    <div class="text-sm font-medium">
                                        {{ $comment->author_name }}
                                    </div>

                                    <div class="text-xs text-gray-400">
                                        {{ $comment->created_at->diffForHumans() }}
                                    </div>

                                    <p class="mt-1 text-sm text-gray-700">
                                        {{ $comment->body }}
                                    </p>
                                </div>

                            </div>
                        @empty
                            <p class="text-sm italic text-gray-400">
                                No comments yet.
                            </p>
                        @endforelse

                    </div>
                    @if ($issue->comments()->count() > 0)
                        <button id="loadMoreComments" class="px-3 py-1 mt-4 text-sm border rounded-md hover:bg-gray-50">
                            Load more comments
                        </button>
                    @endif
                </div>

                {{-- SIDEBAR --}}
                <div class="space-y-4">

                    <div class="p-5 space-y-4 bg-white rounded-lg shadow-sm">

                        {{-- STATUS --}}
                        <div>
                            <p class="mb-1 text-xs text-gray-400 uppercase">Status</p>
                            @include('partials.badge-status', ['status' => $issue->status])
                        </div>

                        {{-- PRIORITY --}}
                        <div>
                            <p class="mb-1 text-xs text-gray-400 uppercase">Priority</p>
                            <span class="text-sm">{{ ucfirst($issue->priority) }}</span>
                        </div>

                        {{-- PROJECT --}}
                        <div>
                            <p class="mb-1 text-xs text-gray-400 uppercase">Project</p>
                            @if ($issue->project)
                                <a href="{{ route('projects.show', $issue->project) }}" class="text-indigo-600">
                                    {{ $issue->project->name }}
                                </a>
                            @else
                                <span class="text-gray-400">None</span>
                            @endif
                        </div>

                        {{-- TAGS (CLEAN + FIXED) --}}
                        <div>
                            <p class="mb-2 text-xs text-gray-400 uppercase">Tags</p>

                            {{-- current tags --}}
                            <div id="tagContainer" class="flex flex-wrap gap-2 mb-3">
                                @foreach ($issue->tags as $tag)
                                    <span class="flex items-center gap-1 px-2 py-1 text-xs bg-gray-200 rounded"
                                        data-id="{{ $tag->id }}">
                                        {{ $tag->name }}
                                        <button class="text-red-500 remove-tag" data-id="{{ $tag->id }}">
                                            ×
                                        </button>
                                    </span>
                                @endforeach
                            </div>

                            {{-- add tag --}}
                            <div class="flex gap-2">
                                <select id="tagSelect" class="w-full text-sm border-gray-300 rounded-md">

                                    @foreach ($allTags as $tag)
                                        <option value="{{ $tag->id }}">
                                            {{ $tag->name }}
                                        </option>
                                    @endforeach

                                </select>

                                <button id="attachTag" class="px-3 py-1 text-sm text-white bg-indigo-600 rounded-md">
                                    +
                                </button>
                            </div>
                        </div>

                        {{-- DATES --}}
                        <div class="pt-4 text-sm text-gray-500 border-t">
                            <div>Opened: {{ $issue->created_at->format('M j, Y') }}</div>
                            <div>Updated: {{ $issue->updated_at->diffForHumans() }}</div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        const issueId = {{ $issue->id }};
        const token = document.querySelector('meta[name="csrf-token"]')?.content;

        async function request(url, options = {}) {
            const res = await fetch(url, {
                ...options,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': token,
                    ...(options.headers || {})
                }
            });

            const type = res.headers.get('content-type') || '';
            const data = type.includes('application/json') ?
                await res.json() :
                await res.text();

            if (!res.ok) {
                console.error('Request failed:', data);
                return null;
            }

            return data;
        }

        /* ================= TAGS ================= */

        document.getElementById('attachTag')?.addEventListener('click', async () => {
            const tagId = document.getElementById('tagSelect')?.value;
            if (!tagId) return;

            const res = await request(`/issues/${issueId}/tags`, {
                method: 'POST',
                body: JSON.stringify({
                    tag_id: tagId
                })
            });

            if (res) location.reload();
        });

        document.querySelectorAll('.remove-tag').forEach(btn => {
            btn.addEventListener('click', async function() {
                const tagId = this.dataset.id;

                const res = await request(`/issues/${issueId}/tags/${tagId}`, {
                    method: 'DELETE'
                });

                if (res) this.parentElement.remove();
            });
        });

        /* ================= COMMENTS ================= */

        let page = 1;

        document.getElementById('loadMoreComments')?.addEventListener('click', async () => {
            page++;

            const data = await request(`/issues/${issueId}/comments?page=${page}`);

            if (!data || !data.data) return;

            data.data.forEach(comment => {
                const name = comment.author_name ?? 'Unknown';
                const body = comment.body ?? '';

                const html = `
                <div class="flex gap-3 mb-4">
                    <div class="flex items-center justify-center w-8 h-8 bg-indigo-100 rounded-full">
                        <span class="text-xs font-medium text-indigo-600">
                            ${name.charAt(0).toUpperCase()}
                        </span>
                    </div>
                    <div>
                        <div class="text-sm font-medium">${name}</div>
                        <div class="text-xs text-gray-400">just now</div>
                        <p class="mt-1 text-sm text-gray-700">${body}</p>
                    </div>
                </div>
            `;

                document.getElementById('commentsContainer')
                    ?.insertAdjacentHTML('beforeend', html);
            });

            if (!data.next_page_url) {
                document.getElementById('loadMoreComments')?.remove();
            }
        });

        /* ================= ADD COMMENT ================= */

        document.getElementById('addComment')?.addEventListener('click', async () => {
            const authorEl = document.getElementById('author_name');
            const bodyEl = document.getElementById('body');

            const author = authorEl?.value?.trim();
            const body = bodyEl?.value?.trim();

            if (!author || !body) return;

            const res = await request(`/issues/${issueId}/comments`, {
                method: 'POST',
                body: JSON.stringify({
                    author_name: author,
                    body: body
                })
            });

            if (!res) return;

            // ✅ FIX: handle BOTH API shapes safely
            const c = res.comment ?? res;

            const name = c?.author_name ?? 'Unknown';
            const text = c?.body ?? '';

            const html = `
            <div class="flex gap-3 mb-4">
                <div class="flex items-center justify-center w-8 h-8 bg-indigo-100 rounded-full">
                    <span class="text-xs font-medium text-indigo-600">
                        ${name.charAt(0).toUpperCase()}
                    </span>
                </div>
                <div>
                    <div class="text-sm font-medium">${name}</div>
                    <div class="text-xs text-gray-400">just now</div>
                    <p class="mt-1 text-sm text-gray-700">${text}</p>
                </div>
            </div>
        `;

            document.getElementById('commentsContainer')
                ?.insertAdjacentHTML('afterbegin', html);

            authorEl.value = '';
            bodyEl.value = '';
        });
    </script>
@endsection
