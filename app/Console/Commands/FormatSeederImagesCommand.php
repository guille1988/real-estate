<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Throwable;

/** @codeCoverageIgnore */
final class FormatSeederImagesCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'format:seeder-images';

    /**
     * @var string
     */
    protected $description = 'This command formats seeder images to the desired format.';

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
