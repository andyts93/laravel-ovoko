<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {

    public function up()
    {
        Schema::create('ovoko_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->enum('type', ['string', 'integer', 'boolean', 'json', 'float'])->default('string');
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });

        $this->insertDefaultSettings();
    }

    public function down()
    {
        Schema::dropIfExists('ovoko_settings');
    }

    private function insertDefaultSettings()
    {
        $defaultSettings = [
            [
                'key' => 'username',
                'type' => 'string',
                'description' => 'Ovoko username',
                'is_public' => false,
            ],
            [
                'key' => 'password',
                'type' => 'string',
                'description' => 'Ovoko password',
                'is_public' => false,
            ],
            [
                'key' => 'user_token',
                'type' => 'string',
                'description' => 'Ovoko user token',
                'is_public' => false,
            ],
            [
                'key' => 'markup',
                'type' => 'string',
                'description' => 'Markup',
                'is_public' => true,
            ],
        ];

        foreach ($defaultSettings as $setting) {
            \Andyts93\LaravelOvoko\Models\OvokoSetting::create($setting);
        }
    }
};
