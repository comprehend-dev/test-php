<?php

namespace ComprehendDev\Users;

final readonly class User
{
    public function __construct(
        public string $id,
        public string $name,
        public Email $email,
        public Role $role,
        public \DateTimeImmutable $createdAt,
    ) {
    }

    public function displayName(): string
    {
        return $this->role === Role::Admin ? "{$this->name} (admin)" : $this->name;
    }

    public function withRole(Role $role): self
    {
        return new self($this->id, $this->name, $this->email, $role, $this->createdAt);
    }
}
