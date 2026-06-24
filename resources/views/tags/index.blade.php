@extends('layouts.app')

@section('title', 'Tags')

@section('content')
    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Tags</h1>
                    <p class="mt-1 text-sm text-gray-500">{{ $tags->total() }} {{ Str::plural('tag', $tags->total()) }}</p>
                </div>
                <a href="{{ route('tags.create') }}"
                    class="px-4 py-2 text-sm font-medium bg-indigo-600 rounded-md hover:bg-indigo-700">
                    + New tag
                </a>
            </div>

            @if (session('success'))
                <div class="p-4 mb-6 text-sm text-green-700 bg-green-100 rounded-lg">{{ session('success') }}</div>
            @endif

            @if ($tags->isEmpty())
                <div class="py-16 text-center bg-white rounded-lg shadow-sm">
                    <p class="mb-3 text-4xl">🏷️</p>
                    <h3 class="text-base font-medium text-gray-900">No tags yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Use tags to categorize and filter issues.</p>
                </div>
            @else
                <div class="overflow-hidden bg-white rounded-lg shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Name</th>
                                <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    Created</th>
                                <th class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($tags as $tag)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">
                                            {{ $tag->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $tag->created_at->format('M j, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right">
                                        @include('partials.delete-form', [
                                            'action' => route('tags.destroy', $tag),
                                        ])
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">{{ $tags->links() }}</div>
            @endif

        </div>
    </div>
@endsection
