<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index(): string
    {
        return 'Hello, World!';
    }
}
