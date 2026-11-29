<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

/** @codeCoverageIgnore */
#[Signature('format:seeder-images')]
#[Description('This command formats seeder images to the desired format.')]
final class FormatSeederImagesCommand extends Command
{
    /**
     * @throws Throwable
     */
    public function handle(): void
    {
        $this->call('format:images', [
            '--format' => config('images.default_format'),
            '--path' => storage_path('app/private/seeders/images'),
        ]);
    }
}
