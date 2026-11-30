<?php

declare(strict_types=1);

$settings = new class('ana@example.com')
{
    public string $name = 'Ana' {
        get => $this->name;
        set => $this->name = $value;
    }

    public const array LOCALES = ['en', 'es'];

    private string $title = 'Home';

    public function __construct(
        public string $email {
            get => $this->email;
        },
    ) {}
};
