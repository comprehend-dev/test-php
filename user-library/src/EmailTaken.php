<?php

namespace ComprehendDev\Users;

final class EmailTaken extends \RuntimeException
{
    public function __construct(Email $email)
    {
        parent::__construct("Email already in use: {$email->value}");
    }
}
