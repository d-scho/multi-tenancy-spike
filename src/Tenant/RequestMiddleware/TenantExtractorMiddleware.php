<?php

declare(strict_types=1);

namespace DScho\Spike\Tenant\RequestMiddleware;

use DScho\Spike\Tenant\TenantContext;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

#[AsEventListener] // need to check priority - must happen before connection is built by doctrine dbal
final readonly class TenantExtractorMiddleware
{
    public function __construct(
        private TenantContext $context,
        private Security $security,
        #[Autowire(param: 'app.tenants')]
        private array $tenants, // the parsing of this could be externalized into a separate TenantRegistry with a `get()` method or something
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        // $tenantIdentifier = $event->getRequest()->headers->get('X-Tenant') ?? throw new BadRequestHttpException();
        $tenantIdentifier = 'foo';
        $tenant = $this->tenants[$tenantIdentifier] ?? throw new BadRequestHttpException();

        // something like this
        // if ($this->security->getUser()->hasAccessTo($tenantIdentifier)) {
        //     throw new AccessDeniedHttpException();
        // }
        // or other way round if tenant is an object

        $this->context->setConfig($tenant);
    }
}