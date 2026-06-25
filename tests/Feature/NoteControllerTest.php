<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_user_can_view_notes_index()
    {
        $response = $this->actingAs($this->user)->get('/notes');
        
        $response->assertStatus(200);
        $response->assertViewIs('notes.index');
    }

    public function test_user_can_create_note()
    {
        $data = [
            'title' => 'Test Note',
            'content' => 'Test Content',
            'category' => 'personal'
        ];
        
        $response = $this->actingAs($this->user)->post('/notes', $data);
        
        $response->assertRedirect('/notes');
        $this->assertDatabaseHas('notes', ['title' => 'Test Note']);
    }

    public function test_user_can_update_note()
    {
        $note = Note::factory()->create(['user_id' => $this->user->id]);
        
        $response = $this->actingAs($this->user)
            ->put("/notes/{$note->id}", [
                'title' => 'Updated Title',
                'content' => 'Updated Content',
                'category' => 'work'
            ]);
        
        $response->assertRedirect('/notes');
        $this->assertDatabaseHas('notes', ['title' => 'Updated Title']);
    }

    public function test_user_can_delete_note()
    {
        $note = Note::factory()->create(['user_id' => $this->user->id]);
        
        $response = $this->actingAs($this->user)->delete("/notes/{$note->id}");
        
        $response->assertRedirect('/notes');
        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }

    public function test_user_cannot_access_others_note()
    {
        $otherUser = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $otherUser->id]);
        
        $response = $this->actingAs($this->user)->get("/notes/{$note->id}");
        
        $response->assertStatus(404);
    }
}