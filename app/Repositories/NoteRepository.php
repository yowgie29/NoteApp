<?php

namespace App\Repositories;

use App\Models\Note;
use App\Contracts\NoteRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class NoteRepository implements NoteRepositoryInterface
{
    public function all()
    {
        return Note::all();
    }

    public function find($id)
    {
        return Note::findOrFail($id);
    }

    public function create(array $data)
    {
        $data['user_id'] = Auth::id();
        return Note::create($data);
    }

    public function update($id, array $data)
    {
        $note = $this->find($id);
        $note->update($data);
        return $note;
    }

    public function delete($id)
    {
        $note = $this->find($id);
        return $note->delete();
    }

    public function getByUser($userId)
    {
        return Note::where('user_id', $userId)->get();
    }

    public function search($keyword)
    {
        return Note::where('title', 'LIKE', "%{$keyword}%")
                   ->orWhere('content', 'LIKE', "%{$keyword}%")
                   ->get();
    }
}