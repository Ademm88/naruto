<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AhmedController extends AbstractController
{
    #[Route('/ahmed', name: 'app_ahmed')]
    public function index(): Response
    {
        return $this->render('ahmed/index.html.twig', [
            'controller_name' => 'AhmedController',
        ]);
    }
}
