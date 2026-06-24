{{-- Usage: @include('partials.delete-form', ['action' => route('projects.destroy', $project)]) --}}
<form method="POST" action="{{ $action }}" onsubmit="return confirm('Are you sure? This cannot be undone.')">
    @csrf
    @method('DELETE')
    <button type="submit" class="px-3 py-1.5 text-sm font-medium bg-red-600 rounded-md hover:bg-red-700">
        {{ $label ?? 'Delete' }}
    </button>
</form>
