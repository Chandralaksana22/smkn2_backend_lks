<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regionals', function (Blueprint $table) {
            $table->id();
            $table->string('province');
            $table->string('district');
            $table->timestamps();
        });

        Schema::create('societies', function (Blueprint $table) {
            $table->id();
            $table->char('id_card_number', 8)->unique();
            $table->string('password');
            $table->string('name');
            $table->date('born_date');
            $table->enum('gender', ['male', 'female']);
            $table->text('address');
            $table->foreignId('regional_id')->constrained('regionals');
            $table->timestamps();
        });

        Schema::create('validators', function (Blueprint $table) {
            $table->id();
            $table->enum('role', ['officer', 'validator']);
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('validations', function (Blueprint $table) {
            $table->id();
            $table->enum('status', ['accepted', 'declined', 'pending'])->default('pending');
            $table->string('job');
            $table->string('job_description');
            $table->integer('income');
            $table->text('reason_accepted')->nullable();
            $table->foreignId('validator_id')->nullable()->constrained('validators');
            $table->foreignId('society_id')->constrained('societies');
            $table->timestamps();
        });

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->timestamps();
        });

        Schema::create('instalments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands');
            $table->string('car');
            $table->text('description');
            $table->integer('price');
            $table->timestamps();
        });

        Schema::create('available_months', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instalment_id')->constrained('instalments');
            $table->integer('month');
            $table->text('description');
            $table->integer('nominal');
            $table->timestamps();
        });

        Schema::create('instalment_apply_societies', function (Blueprint $table) {
            $table->id();
            $table->text('notes')->nullable();
            $table->foreignId('available_month_id')->constrained('available_months');
            $table->date('date');
            $table->foreignId('society_id')->constrained('societies');
            $table->foreignId('instalment_id')->constrained('instalments');
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instalment_apply_societies');
        Schema::dropIfExists('available_months');
        Schema::dropIfExists('instalments');
        Schema::dropIfExists('brands');
        Schema::dropIfExists('validations');
        Schema::dropIfExists('validators');
        Schema::dropIfExists('societies');
        Schema::dropIfExists('regionals');
    }
};
