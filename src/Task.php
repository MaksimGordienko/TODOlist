<?php

declare(strict_types=1);

final class Task
{
    public function __construct(
        public readonly int $id,
        public readonly string $text,
        public readonly bool $done,
        public readonly string $createdAt,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            text: (string) $data['text'],
            done: (bool) $data['done'],
            createdAt: (string) $data['created_at'],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'done' => $this->done,
            'created_at' => $this->createdAt,
        ];
    }
}
