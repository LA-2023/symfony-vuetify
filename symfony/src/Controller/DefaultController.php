<?php

declare(strict_types=1);


namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class DefaultController extends AbstractController
{
    #[Route('/', name: 'bootstrap-home')]
    public function index(): Response
    {
        return $this->render('bootstrap/home.html.twig'); // or another twig template
    }

    #[Route('/about', name: 'bootstrap-about')]
    public function about(): Response
    {
        return $this->render('bootstrap/home.html.twig'); // or another twig template
    }
}
