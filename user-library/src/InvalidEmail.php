<?php

namespace ComprehendDev\Users;

final class InvalidEmail extends \InvalidArgumentException
{
    public function __construct(string $raw)
    {
        parent::__construct("Not an email address: {$raw}");
    }
}
