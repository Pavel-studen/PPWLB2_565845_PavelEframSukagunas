<x-app-layout>
    <h1>{{ $project->name }}</h1>

    @if ($project->short_description)
        <p>{{ $project->short_description }}</p>
    @endif

    @if ($project->description)
        <div>{{ $project->description }}</div>
    @endif

    @if ($project->thumbnail)
        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}" class="w-full h-auto mb-4">
    @endif
    
    @foreach ($project->images as $img)
        <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?: $project->name }}">
    @endforeach
</x-app-layout>