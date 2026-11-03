<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // ព័ត៌មានអតិថិជន
            $table->string('customer_name');
            $table->string('phone');
            $table->text('address');

            // តម្លៃសរុប
            $table->decimal('total', 10, 2);

            // ស្ថានភាពការកម្មង់
            $table->enum('status', [
                'pending',
                'confirmed',
                'preparing',
                'completed',
                'cancelled'
            ])->default('pending');

            // កំណត់សម្គាល់បន្ថែម
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};