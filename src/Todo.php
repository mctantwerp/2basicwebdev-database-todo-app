<?php

namespace App;

class Todo
{
    public function __construct(
        public readonly int $id,
        public string $title,
        public bool $done = false,
    ) {}
}
