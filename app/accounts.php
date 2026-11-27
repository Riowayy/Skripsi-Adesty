<?php

declare(strict_types=1);

const ACCOUNT_ROLES = ['owner', 'cashier'];

function validUsername(string $username): bool
{
    return preg_match('/\A[a-z0-9._-]{3,80}\z/', $username) === 1;
}

function supportedPassword(string $password): bool
{
    // PASSWORD_DEFAULT currently uses bcrypt, which ignores bytes after byte 72.
    return $password !== '' && strlen($password) <= 72 && !str_contains($password, "\0");
}
