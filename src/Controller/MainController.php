<?php

namespace DScho\Spike\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/')]
final readonly class MainController
{
    public function __invoke(): Response
    {
        return new Response('foo');
    }
}