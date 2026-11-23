<?php

namespace App\Controller;

use App\Repository\MoviesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Entity\Movies;

final class MovieController extends AbstractController
{

    #[Route('/catalogue', name: 'app_movie_index', methods: ['GET'])]
    public function index(?Request $request = null, MoviesRepository $movieRepository): Response
    {
        $id = $request->query->get('search');

        if ($id !== null && $id !== '') {
            return $this->redirect('/catalogue/' . $id);
        }
        $movies = $movieRepository->findAllWithCategory();

        return $this->render('movie/index.html.twig', [
            'controller_name' => 'MovieController',
            'MOVIES' => $movies
        ]);
    }
    #[Route('/catalogue/{id}', name: 'app_movie_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function movie_show(Movies $movie): Response
    {
        return $this->render('movie/show.html.twig', ['movie' => $movie]);
    }
    #[Route('/api/catalogue', name: 'api_movie_list', methods: ['GET'])]
    public function api_list(): JsonResponse
    {
        return $this->json([
            1 => "film1",
            2 => "film2",
            3 => "film3"
        ]);
    }
}
