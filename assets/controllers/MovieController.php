<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MovieController extends AbstractController
{
    private $movies = [
        ['id' => 1, 'title' => 'Inception', 'year' => 2010, 'description' => 'A thief who steals corporate secrets through dream-sharing technology.'],
        ['id' => 2, 'title' => 'The Matrix', 'year' => 1999, 'description' => 'A hacker discovers the world is a simulation and rebels against it.'],
        ['id' => 3, 'title' => 'Interstellar', 'year' => 2014, 'description' => 'A group of explorers travel through a wormhole in space in an attempt to save humanity.'],
        // Добавьте ещё фильмы по желанию
    ];

    #[Route('/movies', name: 'movies_list')]
    public function index(): Response
    {
        // Передаём весь список в шаблон
        return $this->render('movies/index.html.twig', [
            'movies' => $this->movies,
        ]);
    }

    #[Route('/movies/{id}', name: 'movies_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        // Поиск фильма по id
        $movie = null;
        foreach ($this->movies as $m) {
            if ($m['id'] === $id) {
                $movie = $m;
                break;
            }
        }

        if (!$movie) {
            throw $this->createNotFoundException('Фильм не найден');
        }

        return $this->render('movies/show.html.twig', [
            'movie' => $movie,
        ]);
    }

    #[Route('/movies/random', name: 'movies_random')]
    public function random(): Response
    {
        $movie = $this->movies[array_rand($this->movies)];

        return $this->render('movies/show.html.twig', [
            'movie' => $movie,
        ]);
    }
}


