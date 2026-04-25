<?php

namespace Prism\Prism\Contracts;

interface Message
{
    public function role(): string;

    public function text(): string;
}
