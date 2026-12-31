<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PageController extends AbstractController
{
    #[Route('/', name: 'page_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('page/home.html.twig');
    }

    #[Route('/about', name: 'page_about', methods: ['GET'])]
    public function about(): Response
    {
        return $this->render('page/about.html.twig', [
            'technologies' => ['PHP', 'Symfony', 'Twig'],
        ]);
    }

    #[Route('/hello/{name}', name: 'page_hello', methods: ['GET'])]
    public function hello(string $name): Response
    {
        return $this->render('page/hello.html.twig', [
            'name' => $name,
        ]);
    }
}
