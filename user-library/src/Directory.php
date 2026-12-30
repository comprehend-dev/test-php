<?php

namespace ComprehendDev\Users;

/** An in-memory directory of users. */
final class Directory implements \Countable, \IteratorAggregate
{
    /** @var array<string, User> */
    private array $users = [];

    /** @var \Closure(): \DateTimeImmutable */
    private \Closure $now;

    public function __construct(?\Closure $now = null)
    {
        $this->now = $now ?? static fn (): \DateTimeImmutable => new \DateTimeImmutable();
    }

    public function create(string $name, string $email): User
    {
        $parsed = Email::parse($email);
        foreach ($this->users as $user) {
            if ($user->email->equals($parsed)) {
                throw new EmailTaken($parsed);
            }
        }

        $user = new User(bin2hex(random_bytes(8)), trim($name), $parsed, Role::Member, ($this->now)());
        $this->users[$user->id] = $user;

        return $user;
    }

    public function get(string $id): ?User
    {
        return $this->users[$id] ?? null;
    }

    public function promote(string $id): ?User
    {
        $user = $this->users[$id] ?? null;

        return $user === null ? null : $this->users[$id] = $user->withRole(Role::Admin);
    }

    public function delete(string $id): bool
    {
        $existed = isset($this->users[$id]);
        unset($this->users[$id]);

        return $existed;
    }

    /** @return list<User> */
    public function withRole(Role $role): array
    {
        return array_values(array_filter($this->users, static fn (User $user) => $user->role === $role));
    }

    public function count(): int
    {
        return count($this->users);
    }

    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator(array_values($this->users));
    }
}
