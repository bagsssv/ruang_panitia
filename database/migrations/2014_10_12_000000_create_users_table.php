<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Data Divisi
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Users (Login, 5 Role, & TTD Digital)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['ketua', 'sekretaris', 'bendahara', 'anggota', 'pembina'])->default('anggota');
            $table->string('signature_path')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // 3. Jadwal Rapat Rutin (Sekretaris)
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->enum('category', ['rutin', 'koordinasi', 'evaluasi'])->default('rutin');
            $table->dateTime('meeting_date');
            $table->string('location_or_link');
            $table->timestamps();
        });

        // 4. Keuangan & Bukti Foto Nota (Bendahara CRUD, Role lain View-Only)
        Schema::create('finances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('type', ['masuk', 'keluar']);
            $table->string('category');
            $table->bigInteger('amount');
            $table->string('description');
            $table->string('receipt_image')->nullable();
            $table->date('transaction_date');
            $table->timestamps();
        });

        // 5. Transaksi Header: Surat Peminjaman & Proposal
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('doc_number')->unique();
            $table->enum('type', ['surat_peminjaman', 'proposal']);
            $table->string('title');
            $table->string('target_recipient');
            $table->date('event_date');
            $table->enum('status', ['menunggu', 'revisi', 'siap_print'])->default('menunggu');
            $table->timestamps();
        });

        // 6. Transaksi Detail: Rincian Alat / RAB Proposal
        Schema::create('document_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();
            $table->string('item_name');
            $table->integer('qty');
            $table->bigInteger('unit_price')->default(0);
            $table->bigInteger('subtotal')->default(0);
            $table->timestamps();
        });

        // 7. Transaksi Persetujuan & TTD Digital Berjenjang
        Schema::create('document_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();
            $table->enum('approver_role', ['sekretaris', 'bendahara', 'ketua', 'pembina']);
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('step_order');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_approvals');
        Schema::dropIfExists('document_items');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('finances');
        Schema::dropIfExists('meetings');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('divisions');
    }
};