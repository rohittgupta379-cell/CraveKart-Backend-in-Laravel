<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    
public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
        $table->text('summary')->nullable();
        $table->decimal('price', 10, 2);
        $table->integer('qty')->default(0);
        $table->string('image')->nullable();
        $table->enum('status', ['active', 'block'])->default('active');
        $table->enum('is_featured', ['yes', 'no']);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};