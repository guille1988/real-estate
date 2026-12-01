<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

#[Signature('lang:export')]
#[Description('Copy the translations of every language to the frontend as JSON')]
final class ExportTranslationsCommand extends Command
{
    /**
     * The groups only the backend reads: Laravel's own messages and the heads of the pages. Every visitor
     * downloads what the export writes, so these stay out of it.
     *
     * @var list<string>
     */
    public const array BACKEND_GROUPS = ['auth', 'heads', 'pagination', 'passwords', 'validation'];

    public function handle(): int
    {
        $path = resource_path('js/lang');

        File::ensureDirectoryExists($path);

        $languageDirectories = Finder::create()
            ->directories()
            ->in(lang_path())
            ->depth(0);

        collect(iterator_to_array($languageDirectories))
            ->each(function (SplFileInfo $languageDirectory) use ($path): void {
                $locale = $languageDirectory->getBasename();
                $translationFiles = File::files($languageDirectory->getPathname());

                $translations = collect($translationFiles)
                    ->reject(function (SplFileInfo $file): bool {
                        return in_array($file->getBasename('.php'), self::BACKEND_GROUPS, true);
                    })
                    ->mapWithKeys(function (SplFileInfo $file): array {
                        return [$file->getBasename('.php') => File::getRequire($file->getPathname())];
                    })
                    ->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

                File::put("$path/$locale.json", $translations.PHP_EOL);

                $this->components->info("Exported [$locale] to [$path/$locale.json].");
            });

        return self::SUCCESS;
    }
}
