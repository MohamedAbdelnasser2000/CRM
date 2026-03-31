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
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->string('title'); // عنوان المقالة
                $table->string('titleAr'); // عنوان المقالة
                $table->text('content'); // محتوى المقالة
                $table->text('contentAr'); // محتوى المقالة
                $table->string('image')->nullable(); // اجعله قابل للإفراغ إن لم تكن الصورة إلزامية
                $table->string('video')->nullable(); // اجعله قابل للإفراغ إن لم تكن الصورة إلزامية
                $table->uuid('author_id');
                $table->foreign('author_id')->references('uuid')->on('admins')->onDelete('cascade');
                $table->boolean('is_published')->default(false); // هل نُشرت
                $table->timestamp('published_at')->nullable(); // وقت النشر
                $table->timestamps();
            });
        }


        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('blogs');
        }
    };
