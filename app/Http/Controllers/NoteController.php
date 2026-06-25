<?php

namespace App\Http\Controllers;

use App\Services\NoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    protected $noteService;

    public function __construct(NoteService $noteService)
    {
        $this->noteService = $noteService;
        $this->middleware('auth');
    }

    public function index()
    {
        $notes = $this->noteService->getAllNotes();
        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:personal,work,study,other',
            'reminder_at' => 'nullable|date'
        ]);

        $note = $this->noteService->createNote($validated);
        return redirect()->route('notes.index')->with('success', 'Note created successfully!');
    }

    public function show($id)
    {
        $note = $this->noteService->getNoteById($id);
        return view('notes.show', compact('note'));
    }

    public function edit($id)
    {
        $note = $this->noteService->getNoteById($id);
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:personal,work,study,other',
            'reminder_at' => 'nullable|date'
        ]);

        $note = $this->noteService->updateNote($id, $validated);
        return redirect()->route('notes.index')->with('success', 'Note updated successfully!');
    }

    public function destroy($id)
    {
        $this->noteService->deleteNote($id);
        return redirect()->route('notes.index')->with('success', 'Note deleted successfully!');
    }

    public function search(Request $request)
    {
        $keyword = $request->get('keyword');
        $notes = $this->noteService->searchNotes($keyword);
        return view('notes.index', compact('notes'));
    }

    public function togglePin($id)
    {
        $note = $this->noteService->getNoteById($id);
        $note->is_pinned = !$note->is_pinned;
        $note->save();
        return back()->with('success', 'Note pin status updated!');
    }

    public function archive($id)
    {
        $note = $this->noteService->getNoteById($id);
        $note->is_archived = true;
        $note->save();
        return back()->with('success', 'Note archived!');
    }

    public function unarchive($id)
    {
        $note = $this->noteService->getNoteById($id);
        $note->is_archived = false;
        $note->save();
        return back()->with('success', 'Note unarchived!');
    }
}