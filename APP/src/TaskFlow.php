<?php

declare(strict_types=1); // Indique que le fichier utilise des types stricts

namespace TaskFlow;

class TaskFlow
{
    protected string $title;
    protected bool $is_completed = false;

    public function __construct(string $title)
    {
        $this->title = $title;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function isCompleted(): bool
    {
        return $this->is_completed;
    }

    public function completeTask(): void
    {
        $this->is_completed = true;
    }
}