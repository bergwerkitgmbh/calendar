<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;

// base Controller class providing functions to reduce Route Controller code
class BaseController extends AbstractController
{
    protected $headers;

    public function __construct()
    {
        $this->headers = [];
    }

    // checks if Request contains all fields given as parameter
    protected function validateInput(Request $request, array $fields)
    {
        foreach ($fields as $field) {
            if (empty($request->request->get($field))) {
                return false;
            }
        }

        return true;
    }

    // generates a RedirectResponse
    protected function generateRedirect(string $route_name, array $route_parameter = []): RedirectResponse
    {
        return new RedirectResponse( $this->generateUrl($route_name, $route_parameter) );
    }

    // Generates an exception message
    protected function generateException(string $message, int $code = 400): JsonResponse
    {
        $result = [
            'result' => 'EXCEPTION',
            'message' => $message
        ];

        return new JsonResponse($result, $code, $this->headers);
    }


    // Generates an error message
    protected function generateError(string $message, int $code = 500): JsonResponse
    {
        $result = [
            'result' => 'ERROR',
            'message' => $message
        ];

        return new JsonResponse($result, $code, $this->headers);
    }

    // Generates a success message
    protected function generateSuccess(string|array $message = ''): JsonResponse
    {
        $result = [
            'result' => 'SUCCESS',
            'message' => $message
        ];

        return new JsonResponse($result, 200, $this->headers);
    }
}
