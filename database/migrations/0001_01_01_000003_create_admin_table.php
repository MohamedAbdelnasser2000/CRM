<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    { 
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('position')->nullable();
            $table->string('phone', 20)->unique();
            $table->enum('gender', ['male', 'female']);
            $table->string('email', 255)->unique();
            $table->string('emailnotifi', 255)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('is_super_admin')->default(false);
            $table->boolean('is_active')->default(false);
            $table->string('avatar')->nullable();
            $table->uuid('created_by')->nullable(); // ← نُبقيه لكن بدون foreign هنا
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip')->nullable();
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();

            // لا تضيف foreign هنا
        });

        // المرحلة 2: أضف الـ foreign key بعد إنشاء الجدول
        Schema::table('admins', function (Blueprint $table) {
            $table->foreign('created_by')
                ->references('uuid')
                ->on('admins')
                ->nullOnDelete();
        });

        // إدراج Super Admin
        DB::table('admins')->insert([
            'uuid' => \Illuminate\Support\Str::uuid()->toString(),
            'name' => 'محمد سيد',
            'position' => 'Super Admin',
            'phone' => '01011880064',
            'email' => 'MohamedSayed@enskipa.com',
            'emailnotifi' => 'MohamedSayed@enskipa.com',
            'password' => Hash::make('StrongP@ssw0rd!2026'),
            'gender' => 'male',
            'is_super_admin' => true,
            'is_active' => true,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
            // created_by = NULL لأنك أول مستخدم
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};