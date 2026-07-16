<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {

        Schema::create('articles', function (Blueprint $table) {


            $table->id();


            $table->string('title');


            $table->enum('category',[

                'Akademik',

                'Ekonomi',

                'Lingkungan'

            ]);



            $table->string('author')
                  ->default('Tim SiSehat');



            $table->string('read_time')
                  ->default('5 menit');



            $table->text('excerpt');



            $table->longText('content');



            $table->timestamps();


        });

    }



    public function down(): void
    {

        Schema::dropIfExists('articles');

    }

};