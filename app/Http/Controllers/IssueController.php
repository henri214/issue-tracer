<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use App\Http\Requests\StoreIssueRequest;
use App\Http\Requests\UpdateIssueRequest;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function index()
    {
        $query = Issue::query()
            ->with(['project', 'tags']);

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('priority')) {
            $query->where('priority', request('priority'));
        }

        if (request('tag')) {
            $query->whereHas('tags', function ($q) {
                $q->where('tags.id', request('tag'));
            });
        }

        $issues = $query->paginate(10);

        $tags = Tag::all();

        $projects = Project::all();

        return view('issues.index', compact(
            'issues',
            'tags',
            'projects'
        ));
    }

    public function create()
    {
        $projects = Project::all();

        return view('issues.create', compact('projects'));
    }

    public function store(StoreIssueRequest $request)
    {

        $validated = $request->validated();
        $issue = Issue::create(collect($validated)->except('tags')->toArray());

        if (!empty($validated['tags'])) {
            $issue->tags()->sync($validated['tags']);
        }
        return redirect()->route('issues.show', $issue);
    }

    public function show(Issue $issue)
    {
        return view('issues.show', [
            'issue' => $issue->load([
                'project',
                'tags',
                'comments' // 👈 better if comments have users
            ]),
            'allTags' => Tag::all()
        ]);
    }

    public function edit(Issue $issue)
    {
        $projects = Project::all();

        return view('issues.edit', compact(
            'issue',
            'projects'
        ));
    }

    public function update(UpdateIssueRequest $request, Issue $issue)
    {
        $issue->update($request->validated());

        return redirect()
            ->route('issues.show', $issue);
    }

    public function destroy(Issue $issue)
    {
        $issue->delete();

        return redirect()
            ->route('issues.index');
    }
    public function search(Request $request)
    {
        $q = $request->get('q');

        $issues = Issue::query()
            ->when($q, function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            })
            ->latest()
            ->limit(20)
            ->get();

        return response()->json($issues);
    }
}
