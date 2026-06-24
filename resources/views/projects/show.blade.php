@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('projects.index') }}">Projects</a>
        <span>/</span>
        <span>{{ $project->name }}</span>
    </div>

    <div class="page-header">
        <div>
            <h1>{{ $project->name }}</h1>
            @if ($project->description)
                <p>{{ $project->description }}</p>
            @endif
        </div>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">Edit</a>
            <a href="{{ route('issues.create', ['project_id' => $project->id]) }}" class="btn btn-primary">
                + Add issue
            </a>
        </div>
    </div>

    {{-- Stats row --}}
    <div style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap;">
        @php
            $total = $project->issues->count();
            $open = $project->issues->where('status', 'open')->count();
            $closed = $project->issues->where('status', 'closed')->count();
            $inprog = $project->issues->where('status', 'in_progress')->count();
        @endphp
        <div class="card" style="flex:1;min-width:120px;">
            <div class="card-body" style="text-align:center;">
                <div style="font-size:24px;font-weight:600;letter-spacing:-1px;">{{ $total }}</div>
                <div style="color:var(--subtle);font-size:12px;margin-top:2px;">Total issues</div>
            </div>
        </div>
        <div class="card" style="flex:1;min-width:120px;">
            <div class="card-body" style="text-align:center;">
                <div style="font-size:24px;font-weight:600;color:var(--success);">{{ $open }}</div>
                <div style="color:var(--subtle);font-size:12px;margin-top:2px;">Open</div>
            </div>
        </div>
        <div class="card" style="flex:1;min-width:120px;">
            <div class="card-body" style="text-align:center;">
                <div style="font-size:24px;font-weight:600;color:var(--accent);">{{ $inprog }}</div>
                <div style="color:var(--subtle);font-size:12px;margin-top:2px;">In progress</div>
            </div>
        </div>
        <div class="card" style="flex:1;min-width:120px;">
            <div class="card-body" style="text-align:center;">
                <div style="font-size:24px;font-weight:600;color:var(--subtle);">{{ $closed }}</div>
                <div style="color:var(--subtle);font-size:12px;margin-top:2px;">Closed</div>
            </div>
        </div>
    </div>

    {{-- Issue list --}}
    @if ($project->issues->isEmpty())
        <div class="card">
            <div class="empty">
                <div class="empty-icon">🗒️</div>
                <h3>No issues yet</h3>
                <p>Track bugs, tasks, and features for this project.</p>
                <div style="margin-top:16px;">
                    <a href="{{ route('issues.create', ['project_id' => $project->id]) }}" class="btn btn-primary">
                        + Add first issue
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Tags</th>
                            <th>Created</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($project->issues->sortByDesc('created_at') as $issue)
                            <tr>
                                <td class="mono">{{ $issue->id }}</td>
                                <td>
                                    <a href="{{ route('issues.show', $issue) }}"
                                        style="color:var(--text);text-decoration:none;font-weight:500;">
                                        {{ $issue->title }}
                                    </a>
                                </td>
                                <td>@include('partials.badge-status', ['status' => $issue->status])</td>
                                <td>
                                    @if ($issue->priority)
                                        <span
                                            class="badge badge-{{ $issue->priority }}">{{ ucfirst($issue->priority) }}</span>
                                    @else
                                        <span class="mono">—</span>
                                    @endif
                                </td>
                                <td>@include('partials.tag-list', ['tags' => $issue->tags])</td>
                                <td class="mono">{{ $issue->created_at->format('M j') }}</td>
                                <td>
                                    <div class="td-actions">
                                        <a href="{{ route('issues.edit', $issue) }}" class="btn btn-ghost btn-sm">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
