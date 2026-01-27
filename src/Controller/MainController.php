<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/', name: 'accueil')]
public function accueil(): Response
{
    return $this->render('main/accueil.html.twig', [
    'controller_name' => 'MainController',
]);
}

    #[Route('/about', name: 'about')]
public function about(): Response
{
    return $this->render('main/about.html.twig');
}

    #[Route('/contact', name: 'contact')]
public function contact(): Response
{
    return $this->render('main/contact.html.twig');

}

    #[Route('/hello', name: 'hello')]
public function hello(): Response
{
    return $this->render('main/hello.html.twig', [
        'prenom' => 'Yahya',
        'date' => date('27/01/2026')
    ]);
}
#[Route('/hello/{name}', name: 'helloName')]
public function helloName(string $name): Response
{
    return $this->render('main/hello_name.html.twig', [
        'name' => $name,
    ]);
}
}