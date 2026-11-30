<?php

declare(strict_types=1);

$greeting = new class
{
    public string $title = 'Home';

    public function render(string $name): string
    {
        $needless = "Hello {$name}, welcome";
        $needlessProperty = "Page {$this->title} - site";
        $atTheEnd = "Bye {$name}";
        $inHeredoc = <<<TEXT
            Dear {$name}.
            TEXT;

        $plain = "Hello $name, welcome";
        $gluedToLetters = "{$name}s are here";
        $gluedToUnderscore = "{$name}_id";
        $beforeIndex = "{$name}[0]";
        $beforeArrow = "{$this->title}->next";
        $method = "Upper {$this->upper($name)} done";

        return $needless.$needlessProperty.$atTheEnd.$inHeredoc.$plain.$gluedToLetters.$gluedToUnderscore.$beforeIndex.$beforeArrow.$method;
    }

    private function upper(string $text): string
    {
        return str($text)->upper()->toString();
    }
};
