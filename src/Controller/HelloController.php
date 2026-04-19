<?php

namespace App\Controller;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class HelloController extends AbstractController
{
    private array $messages = [    

    ['message' => 'Hello', 'created' => '2026/04/09'],
    ['message' => 'Hi', 'created' => '2026/04/08'],
    ['message' => 'Bye!', 'created' => '2024/05/12']

    ];

    #[Route('/{limit<\d+>?3}', name: 'app_index')]
    public function index(int $limit): Response
    {
        // show all messages
        return $this->render('index/index.html.twig', [
            'messages' => $this->messages,
            'limit' => $limit

        ]);
    }

    #[Route('/{id<\d+>}', name: 'app_show_one')]
    public function showOne(int $id): Response
    {
        // show a single message, default to "Not found" if out of range
        return $this->render('hello/show_one.html.twig', [
            'message' => $this->messages[$id]
        ]);
    }
}