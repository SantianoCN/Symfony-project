<?php

namespace App\EventListener;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class ExceptionListener
{
    public function onKernelException(ExceptionEvent $event)
    {
        $exception = $event->getThrowable();
        $request = $event->getRequest();

        if ($exception instanceof HttpExceptionInterface && $exception->getStatusCode() === 404) {
            ob_clean();
            require __DIR__ . '/../View/error/404.php';
            $html = ob_get_clean();

            $response = new Response($html, 404);
            $event->setResponse($response);
            return;
        }

        ob_clean();
        require __DIR__ . '/../View/error/500.php';
        $html = ob_get_clean();

        $response = new Response($html, 500);
        $event->setResponse($response);
    }
}
