<?php

declare(strict_types=1);

use App\Models\Property;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('images', function (Blueprint $table): void {
            $table->id();
            $table->uuid()->unique();
            $table->string('low_quality_format');
            $table->string('high_quality_format');
            $table->boolean('is_default');
            $table->foreignIdFor(Property::class)->constrained();
            $table->timestamps();
        });
    }
};
