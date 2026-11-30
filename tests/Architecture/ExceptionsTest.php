<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use PhpParser\Node;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\Throw_;
use PhpParser\Node\Name;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\ParserFactory;
use Symfony\Component\Finder\SplFileInfo;

arch('every custom exception is final, ends in Exception and extends Exception')
    ->expect('App\Exceptions')
    ->classes()
    ->toBeFinal()
    ->toHaveSuffix('Exception')
    ->toExtend(Exception::class);

it('sets the message and code of every custom exception in its own constructor, not in its properties', function (): void {
    $exceptions = collect(File::files(base_path('app/Exceptions')))->map(
        /** @return class-string<Exception> */
        function (SplFileInfo $file): string {
            $exception = str($file->getFilenameWithoutExtension())
                ->prepend('App\\Exceptions\\')
                ->toString();

            throw_unless(is_subclass_of($exception, Exception::class), "[$exception] is not an exception.");

            return $exception;
        },
    );

    $settingThemElsewhere = $exceptions->reject(function (string $exception): bool {
        $reflection = new ReflectionClass($exception);

        $constructor = $reflection->getConstructor();
        $message = $reflection->getProperty('message');
        $code = $reflection->getProperty('code');

        return $constructor?->getDeclaringClass()->name === $exception
            && $constructor->getNumberOfParameters() === 0
            && $message->getDeclaringClass()->name === Exception::class
            && $code->getDeclaringClass()->name === Exception::class;
    });

    expect($settingThemElsewhere->all())->toBeEmpty();
});

/*
 * The application and the database throw only the exceptions of app/Exceptions, named by their class:
 * throw_if($condition, XxxException::class), never a message, which would throw a RuntimeException that
 * says nothing of the case. A caught exception may be thrown again as it is.
 */
it('throws in app and database only the exceptions of app/Exceptions, by their class, never a message', function (): void {
    $parser = new ParserFactory()->createForHostVersion();
    $nodeFinder = new NodeFinder();

    $isOwnException = fn (Node $class): bool => $class instanceof Name
        && str($class->toString())->startsWith('App\\Exceptions\\');

    $violations = collect([app_path(), database_path()])
        ->flatMap(fn (string $folder): array => File::allFiles($folder))
        ->filter(fn (SplFileInfo $file): bool => $file->getExtension() === 'php')
        ->flatMap(function (SplFileInfo $file) use ($parser, $nodeFinder, $isOwnException): array {
            $traverser = new NodeTraverser(new NameResolver());
            $nodes = $traverser->traverse($parser->parse($file->getContents()) ?? []);

            $throwHelpers = $nodeFinder->find($nodes, function (Node $node) use ($isOwnException): bool {
                $isThrowHelper = $node instanceof FuncCall
                    && $node->name instanceof Name
                    && in_array($node->name->toString(), ['throw_if', 'throw_unless'], true);

                if (! $isThrowHelper) {
                    return false;
                }

                $exception = data_get($node->getArgs(), '1.value');

                return ! $exception instanceof ClassConstFetch || ! $isOwnException($exception->class);
            });

            $throwsOfNewOnes = $nodeFinder->find($nodes, function (Node $node) use ($isOwnException): bool {
                return $node instanceof Throw_
                    && $node->expr instanceof New_
                    && ! $isOwnException($node->expr->class);
            });

            return collect([...$throwHelpers, ...$throwsOfNewOnes])
                ->map(function (Node $node) use ($file): string {
                    $path = str($file->getPathname())
                        ->after(base_path('/'))
                        ->toString();

                    return "$path:{$node->getStartLine()}";
                })
                ->all();
        });

    expect($violations->all())->toBeEmpty($violations->toJson());
});
