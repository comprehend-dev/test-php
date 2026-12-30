<?php

namespace ComprehendDev\Users;

enum Role: string
{
    case Member = 'member';
    case Admin = 'admin';
}
