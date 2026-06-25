<?php

namespace App\Services;

use App\Contracts\NoteRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class NoteService
{
    protected $noteRepository;

    public function __construct(NoteRepositoryInterface $noteRepository)
    {
        $this->noteRepository = $noteRepository;
    }

    public function getAllNotes()
    {
        return $this->noteRepository->getByUser(Auth::id());
    }

    public function getNoteById($id)
    {
        return $this->noteRepository->find($id);
    }

    public function createNote(array $data)
    {
        return $this->noteRepository->create($data);
    }

    public function updateNote($id, array $data)
    {
        return $this->noteRepository->update($id, $data);
    }

    public function deleteNote($id)
    {
        return $this->noteRepository->delete($id);
    }

    public function searchNotes($keyword)
    {
        return $this->noteRepository->search($keyword);
    }

    public function getNotesByCategory($category)
    {
        return $this->noteRepository->getByCategory($category);
    }
}