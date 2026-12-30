<?php

namespace ComprehendDev\Users\Tests;

use ComprehendDev\Users\Directory;
use ComprehendDev\Users\EmailTaken;
use ComprehendDev\Users\InvalidEmail;
use ComprehendDev\Users\Role;
use PHPUnit\Framework\TestCase;

final class DirectoryTest extends TestCase
{
    private Directory $directory;

    protected function setUp(): void
    {
        $this->directory = new Directory(static fn () => new \DateTimeImmutable('2026-01-01T00:00:00Z'));
    }

    public function testCreateNormalizesTheEmail(): void
    {
        $user = $this->directory->create('Alice', ' Alice@Example.COM ');

        self::assertSame('alice@example.com', $user->email->value);
        self::assertSame('2026-01-01', $user->createdAt->format('Y-m-d'));
    }

    public function testAnEmailCanBeTakenOnlyOnce(): void
    {
        $this->directory->create('Alice', 'alice@example.com');

        $this->expectException(EmailTaken::class);
        $this->directory->create('Alicia', 'ALICE@example.com');
    }

    public function testInvalidEmailIsRefused(): void
    {
        $this->expectException(InvalidEmail::class);
        $this->directory->create('Bob', 'bob');
    }

    public function testPromotedUserIsAnAdmin(): void
    {
        $user = $this->directory->create('Carol', 'carol@example.com');

        self::assertSame('Carol (admin)', $this->directory->promote($user->id)?->displayName());
        self::assertCount(1, $this->directory->withRole(Role::Admin));
    }
}
