<?php

namespace ComprehendDev\Users;

final readonly class Email
{
    private function __construct(public string $value)
    {
    }

    public static function parse(string $raw): self
    {
        $normalized = strtolower(trim($raw));
        if (filter_var($normalized, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidEmail($raw);
        }

        return new self($normalized);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
