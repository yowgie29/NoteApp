@extends('layouts.app')

@section('title', 'My Notes')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">📒 My Notes</h2>
    <a href="{{ route('notes.create') }}" 
       class="gradient-bg text-white px-6 py-2 rounded-lg shadow-lg hover:shadow-xl transition-all">
        + New Note
    </a>
</div>

<!-- Search -->
<div class="mb-6">
    <form action="{{ route('notes.search') }}" method="GET" class="flex gap-3">
        <input type="text" 
               name="keyword" 
               placeholder="Search notes..." 
               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        <button type="submit" 
                class="bg-gray-800 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">
            🔍 Search
        </button>
    </form>
</div>

<!-- Notes Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($notes as $note)
        <div class="note-card bg-white rounded-xl p-6 {{ $note->is_pinned ? 'border-2 border-indigo-400' : '' }}">
            <div class="flex justify-between items-start mb-3">
                <h3 class="text-lg font-semibold text-gray-800 truncate">{{ $note->title }}</h3>
                <div class="flex space-x-1">
                    <form action="{{ route('notes.pin', $note->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-gray-400 hover:text-yellow-500 transition">
                            {{ $note->is_pinned ? '📌' : '📍' }}
                        </button>
                    </form>
                    <form action="{{ route('notes.archive', $note->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-gray-400 hover:text-blue-500 transition">
                            📦
                        </button>
                    </form>
                </div>
            </div>
            
            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ Str::limit($note->content, 100) }}</p>
            
            <div class="flex justify-between items-center">
                <span class="text-xs px-2 py-1 bg-indigo-100 text-indigo-700 rounded-full">
                    {{ $note->category }}
                </span>
                <div class="flex space-x-2">
                    <a href="{{ route('notes.show', $note->id) }}" 
                       class="text-indigo-600 hover:text-indigo-800 text-sm">View</a>
                    <a href="{{ route('notes.edit', $note->id) }}" 
                       class="text-green-600 hover:text-green-800 text-sm">Edit</a>
                    <form action="{{ route('notes.destroy', $note->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm"
                                onclick="return confirm('Delete this note?')">Delete</button>
                    </form>
                </div>
            </div>
            
            @if($note->reminder_at)
                <div class="mt-2 text-xs text-gray-400">
                    ⏰ {{ $note->reminder_at->format('M d, Y H:i') }}
                </div>
            @endif
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <div class="text-6xl mb-4">📭</div>
            <h3 class="text-xl font-medium text-gray-600">No notes yet</h3>
            <p class="text-gray-400 mt-2">Start creating your first note!</p>
            <a href="{{ route('notes.create') }}" 
               class="inline-block mt-4 gradient-bg text-white px-6 py-2 rounded-lg shadow-lg hover:shadow-xl transition">
                Create Note
            </a>
        </div>
    @endforelse
</div>
@endsection