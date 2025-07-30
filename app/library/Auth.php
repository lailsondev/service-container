<?php

namespace app\library;

class Auth
{
    public function __construct(
        private NewsLetter $newsletter,
    )
    {
    }

    public function auth()
    {
        return 'auth';
    }

}