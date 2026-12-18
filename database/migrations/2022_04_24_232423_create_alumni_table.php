<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlumniTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap')->nullable();
            $table->string('foto')->nullable();
            $table->string('alamat_rumah')->nullable();
            $table->string('tahun_lulus')->nullable();
            $table->string('status')->nullable();
            $table->string('totalkerja')->nullable();
            $table->string('totalkuliah')->nullable();
            $table->string('totalberwirausaha')->nullable();
            $table->string('nama_perusahaan')->nullable();
            $table->string('posisi_perusahaan')->nullable();
            $table->string('nama_kampus')->nullable();
            $table->string('jurusan_kampus')->nullable();
            $table->string('nama_usaha')->nullable();
            $table->text('skills')->nullable();
            $table->text('portfolio')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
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
        Schema::dropIfExists('alumni');
    }
}
