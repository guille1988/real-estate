<?php

declare(strict_types=1);

$handler = new class
{
    public function __invoke(): string
    {
        return 'done';
    }
};

$handler->__invoke();
$handler?->__invoke();
$handler();

$child = new class extends ArrayObject
{
    public function __invoke(): void
    {
        $this->count();
    }
};

$child->__INVOKE();
