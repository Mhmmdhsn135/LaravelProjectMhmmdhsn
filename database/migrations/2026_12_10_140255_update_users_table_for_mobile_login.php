<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ۱. اگر ستون موبایل وجود ندارد، آن را اضافه کن (و یکتا باشد)
            if (! Schema::hasColumn('users', 'mobile')) {
                $table->string('mobile', 20)->nullable()->unique()->after('email');
            }

            // ۲. ستون ایمیل را اختیاری کن (چون دیگر برای ورود استفاده نمی‌شود)
            // (برای این کار نیاز به نصب پکیج doctrine/dbal است که در گام ۳ توضیح داده شده)
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
        });
    }
};
