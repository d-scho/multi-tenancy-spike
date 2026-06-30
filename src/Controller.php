<?php

namespace DScho\Spike;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/')]
final readonly class Controller
{
    public function __invoke(): Response
    {
        return new Response('foo');
    }
}