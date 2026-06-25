<?php

namespace Tests\Unit;

use App\Services\NoteService;
use App\Contracts\NoteRepositoryInterface;
use App\Models\Note;
use Tests\TestCase;
use Mockery;

class NoteServiceTest extends TestCase
{
    protected $noteRepository;
    protected $noteService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->noteRepository = Mockery::mock(NoteRepositoryInterface::class);
        $this->noteService = new NoteService($this->noteRepository);
    }

    public function test_get_all_notes()
    {
        $notes = Note::factory()->count(3)->make();
        
        $this->noteRepository
            ->shouldReceive('getByUser')
            ->once()
            ->andReturn($notes);
        
        $result = $this->noteService->getAllNotes();
        
        $this->assertEquals(count($notes), count($result));
    }

    public function test_create_note()
    {
        $data = [
            'title' => 'Test Note',
            'content' => 'Test Content',
            'category' => 'personal'
        ];
        
        $note = new Note($data);
        
        $this->noteRepository
            ->shouldReceive('create')
            ->once()
            ->with($data)
            ->andReturn($note);
        
        $result = $this->noteService->createNote($data);
        
        $this->assertEquals($data['title'], $result->title);
    }

    public function test_update_note()
    {
        $id = 1;
        $data = ['title' => 'Updated Title'];
        
        $this->noteRepository
            ->shouldReceive('update')
            ->once()
            ->with($id, $data)
            ->andReturn(new Note($data));
        
        $result = $this->noteService->updateNote($id, $data);
        
        $this->assertEquals($data['title'], $result->title);
    }

    public function test_delete_note()
    {
        $id = 1;
        
        $this->noteRepository
            ->shouldReceive('delete')
            ->once()
            ->with($id)
            ->andReturn(true);
        
        $result = $this->noteService->deleteNote($id);
        
        $this->assertTrue($result);
    }
}