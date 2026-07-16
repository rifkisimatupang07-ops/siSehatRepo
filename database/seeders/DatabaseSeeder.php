<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $this->call([
            ScreeningQuestionSeeder::class,
        ]);


        $this->call([
            ArticleSeeder::class,
        ]);


        echo "\nJUMLAH ARTIKEL : "
            . Article::count()
            . "\n";

    }
}