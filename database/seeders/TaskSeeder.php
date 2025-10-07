<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // TaskFactory を使ってダミーデータを10件作成
        Task::factory()->count(10)->create();
    }
}