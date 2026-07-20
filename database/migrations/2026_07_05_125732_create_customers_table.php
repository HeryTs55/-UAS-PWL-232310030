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
    Schema::create('customers', function (Blueprint $table) {

        $table->id();

        $table->string('agreement')->unique();

        $table->string('nama');

        $table->string('kelurahan')->nullable();

        $table->string('product')->nullable();

        $table->decimal('angsuran',15,2)->nullable();

        $table->integer('ang_ke')->nullable();

        $table->integer('tenor')->nullable();

        $table->string('dd')->nullable();

        $table->decimal('osp_awal',15,2)->nullable();

        $table->decimal('osp_akhir',15,2)->nullable();

        $table->date('tanggal_jt')->nullable();

        $table->string('bucket')->nullable();

        $table->string('unit')->nullable();

        $table->string('nopol')->nullable();

        $table->string('surveyor')->nullable();

        $table->string('handling_bp')->nullable();

        $table->text('alamat')->nullable();

        $table->string('telp_debitur')->nullable();

        $table->string('telp_pasangan')->nullable();

        $table->string('emergency_kontak')->nullable();

        $table->string('tempat_kerja')->nullable();

        $table->text('alamat_tempat_kerja')->nullable();

        $table->enum('payment_status',[
            'Belum Bayar',
            'Sudah Bayar'
        ])->default('Belum Bayar');

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
