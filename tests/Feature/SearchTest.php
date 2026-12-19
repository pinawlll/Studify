<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Note;
use App\Models\Course;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_pencarian_global_mengembalikan_hasil_akurat(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create([
            'title' => 'Blade Templating',
            'content_markdown' => 'Tema blade dan component',
            'user_id' => $user->id
        ]);
        $task = Task::factory()->create([
            'title' => 'Final Project',
            'user_id' => $user->id
        ]);

        $response = $this->actingAs($user)->getJson('/search/quick?q=Blade');

        $response->assertStatus(200)
                 ->assertJsonPath('count', 1)
                 ->assertJsonPath('results.0.title', 'Blade Templating')
                 ->assertJsonPath('results.0.type', 'note');

        $response = $this->actingAs($user)->getJson('/search/quick?q=Project');
        $response->assertJsonPath('count', 1)
                 ->assertJsonPath('results.0.title', 'Final Project')
                 ->assertJsonPath('results.0.type', 'task');
    }

    public function test_pencarian_mengembalikan_kosong_jika_tidak_ditemukan(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson('/search/quick?q=NotFound');

        $response->assertStatus(200)
                 ->assertJsonPath('count', 0);
    }
}