<?php

namespace Tests\Feature\Admin;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($this->admin);
    }

    public function test_index_loads(): void
    {
        Program::factory()->count(3)->create();
        $this->get(route('admin.programs.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.programs.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $this->post(route('admin.programs.store'), [
            'title' => 'Test Program',
            'short_description' => 'Short desc',
            'description' => 'Full description',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('programs', ['title' => 'Test Program']);
    }

    public function test_edit_loads(): void
    {
        $program = Program::factory()->create();
        $this->get(route('admin.programs.edit', $program))->assertStatus(200);
    }

    public function test_update(): void
    {
        $program = Program::factory()->create();
        $this->put(route('admin.programs.update', $program), [
            'title' => 'Updated Program',
            'short_description' => 'Updated short',
            'description' => 'Updated full description',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('programs', ['title' => 'Updated Program']);
    }

    public function test_delete(): void
    {
        $program = Program::factory()->create();
        $this->delete(route('admin.programs.destroy', $program))->assertRedirect();
        $this->assertSoftDeleted($program);
    }

    public function test_bulk_feature(): void
    {
        $programs = Program::factory()->count(3)->create(['featured' => false]);
        $this->post(route('admin.programs.bulk-feature'), ['ids' => $programs->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('programs', ['id' => $programs[0]->id, 'featured' => 1]);
    }

    public function test_bulk_publish(): void
    {
        $programs = Program::factory()->count(3)->create(['status' => 'draft']);
        $this->post(route('admin.programs.bulk-publish'), ['ids' => $programs->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('programs', ['id' => $programs[0]->id, 'status' => 'published']);
    }

    public function test_preview(): void
    {
        $program = Program::factory()->create();
        $this->get(route('admin.programs.preview', $program))->assertStatus(200);
    }

    public function test_duplicate(): void
    {
        $program = Program::factory()->create();
        $this->post(route('admin.programs.duplicate', $program))->assertRedirect();
        $this->assertDatabaseHas('programs', ['title' => 'Copy of '.$program->title]);
    }
}
