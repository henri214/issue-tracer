@if ($tags->count())
    <div class="flex flex-wrap gap-1">
        @foreach ($tags as $tag)
            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-100 text-indigo-700">
                {{ $tag->name }}
            </span>
        @endforeach
    </div>
@else
    <span class="text-sm text-gray-400">—</span>
@endif
