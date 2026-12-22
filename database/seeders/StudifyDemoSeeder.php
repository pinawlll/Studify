<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Material;
use App\Models\Note;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\TaskChecklist;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudifyDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat user demo (admin/owner)
        $user = User::factory()->create([
            'name' => 'Mahasiswa Demo',
            'email' => 'demo@studify.id',
            'nim' => '12345678',
            'prodi' => 'Teknik Informatika',
            'fakultas' => 'Sains dan Teknologi',
            'current_semester' => 5,
        ]);

        // 2. Buat 4 mata kuliah
        $courses = Course::factory()->count(4)->create(['user_id' => $user->id]);

        // 3. Catatan hierarki: 1 induk + 2 sub-note
        $parentNote = Note::factory()->create([
            'user_id' => $user->id,
            'course_id' => $courses[0]->id,
            'title' => 'Catatan Pertemuan 1: Pengantar',
            'content_markdown' => '# Pengantar Kuliah' . PHP_EOL . '- Materi utama' . PHP_EOL . '- Tujuan pembelajaran',
        ]);

        Note::factory()->create([
            'user_id' => $user->id,
            'course_id' => $courses[0]->id,
            'parent_note_id' => $parentNote->id,
            'title' => 'Sub: Topik Materi Pokok',
        ]);

        Note::factory()->create([
            'user_id' => $user->id,
            'course_id' => $courses[0]->id,
            'parent_note_id' => $parentNote->id,
            'title' => 'Sub: Tugas Rumah',
        ]);

        // 4. Jadwal: kuliah & ujian
        Schedule::factory()->count(5)->create([
            'user_id' => $user->id,
            'course_id' => $courses[0]->id,
        ]);

        // 5. Tugas individu + checklist
        $task = Task::factory()->create([
            'user_id' => $user->id,
            'course_id' => $courses[1]->id,
            'task_type' => 'individu',
            'title' => 'Tugas Individu 1: Analisis Algoritma',
            'priority' => 'high',
            'status' => 'in_progress',
            'due_at' => now()->addWeek(),
        ]);

        TaskChecklist::factory()->count(3)->create([
            'task_id' => $task->id,
            'user_id' => $user->id,
        ]);

        // Tugas kelompok
        $taskKelompok = Task::factory()->create([
            'user_id' => $user->id,
            'course_id' => $courses[2]->id,
            'task_type' => 'kelompok',
            'title' => 'Tugas Kelompok: Implementasi Web',
            'group_members' => 'Andi, Budi, Citra',
            'priority' => 'medium',
            'status' => 'todo',
            'due_at' => now()->addMonth(),
        ]);

        TaskChecklist::factory()->count(4)->create([
            'task_id' => $taskKelompok->id,
            'user_id' => $user->id,
        ]);

        // 6. Materi: file & link
        Material::factory()->count(4)->create([
            'user_id' => $user->id,
            'course_id' => $courses[3]->id,
            'type' => 'link',
            'material_category' => 'modul',
        ]);

        Material::factory()->count(2)->create([
            'user_id' => $user->id,
            'course_id' => $courses[3]->id,
            'type' => 'file',
            'material_category' => 'slide',
        ]);

        echo "StudifyDemoSeeder selesai: 1 user, 4 course, 1 parent note + 2 sub, 2 tasks + 7 checklist, 5 schedules, 6 materials\n";
    }
}