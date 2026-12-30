<?php

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body')->nullable();
            $table->boolean('published')->default(false);
            $table->timestamps();
        });
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('research')->nullable();
            $table->timestamps();
        });
        Company::create(['name' => 'Example Heat Pumps']);
        foreach (['editor', 'reader'] as $name) {
            User::forceCreate(['name' => $name, 'email' => "$name@example.org", 'password' => 'Test-password-1']);
        }
    }
};
