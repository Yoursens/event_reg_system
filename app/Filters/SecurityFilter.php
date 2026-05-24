<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class SecurityFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Sanitize all input data to prevent XSS
        $inputs = $request->getGet();
        $posts = $request->getPost();

        foreach ($inputs as $key => $value) {
            if (is_string($value)) {
                $_GET[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
        }

        foreach ($posts as $key => $value) {
            if (is_string($value)) {
                $_POST[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed
    }
}
