<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {

            $table->id();

            // Customer info (text field for now — no customers table / auth yet)
            $table->string('customer_name');

            // Related order (optional — a ticket may not always relate to an order)
            $table->string('order_id')->nullable();

            $table->string('subject');
            $table->text('message');

            // Priority: high / medium / low
            $table->enum('priority', ['high', 'medium', 'low'])->default('medium');

            // Status: open / in_progress / resolved / closed
            $table->enum('status', ['open', 'in_progress', 'resolved', 'closed'])->default('open');

            // Admin's reply to the ticket (nullable — filled later)
            $table->text('admin_reply')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};