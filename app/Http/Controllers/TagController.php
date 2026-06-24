<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Issue;
use App\Http\Requests\StoreTagRequest;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::paginate(10);

        return view('tags.index', compact('tags'));
    }

    public function create()
    {
        return view('tags.create');
    }

    public function store(StoreTagRequest $request)
    {
        Tag::create($request->validated());

        return redirect()
            ->route('tags.index');
    }

    public function attach(Issue $issue)
    {
        request()->validate([
            'tag_id' => ['required', 'exists:tags,id']
        ]);

        $issue->tags()->syncWithoutDetaching(
            request('tag_id')
        );

        return response()->json([
            'message' => 'Tag attached'
        ]);
    }

    public function detach(
        Issue $issue,
        Tag $tag
    ) {
        $issue->tags()->detach($tag->id);

        return response()->json([
            'message' => 'Tag detached'
        ]);
    }
    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect()
            ->route('tags.index')
            ->with('success', 'Tag deleted.');
    }
}
