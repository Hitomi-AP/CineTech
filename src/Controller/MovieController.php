<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\MovieRepository;
use App\Form\ReviewType;
use App\Entity\Review;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Movie;
use App\Form\ProductType;
use Symfony\Component\Security\Http\Attribute\IsGranted;


final class MovieController extends AbstractController
{

    #[Route('/catalogue', name: 'app_movie_index', methods: ['GET'])]
    public function index(Request $request, MovieRepository $movieRepository): Response
    {
        $id = $request->query->get('search');

        if ($id !== null && $id !== '') {
            return $this->redirect('/catalogue/' . $id);
        }
        $Movie = $movieRepository->findAllWithCategory();

        return $this->render('movie/index.html.twig', [
            'controller_name' => 'MovieController',
            'MOVIES' => $Movie
        ]);
    }
    #[Route('/catalogue/{id}', name: 'app_movie_show', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function movie_show(Movie $movie, Request $request, EntityManagerInterface $entityManager): Response
    {
        $review = new Review();

        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $review->setUserId($this->getUser())
                ->setCreatedAt(new \DateTimeImmutable())
                ->setMovieId($movie);
            $entityManager->persist($review);
            $entityManager->flush();
        }


        return $this->render('movie/show.html.twig', ['movie' => $movie, 'form' => $form->createView()]);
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
    #[Route('/catalogue/categorie/{id}', name: 'app_show_categorie', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function categorie(Category $category)
    {
        return $this->render('movie/categorie.html.twig', ["categorie" => $category]);
    }
    #[Route('/catalogue/nouveau', name: 'app_film_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $film = new Movie();
        $form = $this->createform(ProductType::class, $film);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($film);
            $em->flush();

            $this->addFlash('success', 'Le produit a bien été créé.');
            return $this->redirectToRoute('app_movie_index', [], Response::HTTP_SEE_OTHER);
        }
        // Symfony 8 convertit $form en FormView et renvoie 422 automatiquement si invalide
        return $this->render('movie/new.html.twig', ['form' => $form]);
    }
    #[Route('/catalogue/{id}/supprimer', name: 'app_movie_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(
        Request $request,
        EntityManagerInterface $em,
        Movie $movie
    ) {
        $token = $request->getPayload()->getString('_token');
        if ($this->isCsrfTokenValid('delete' . $movie->getId(), $token)) {
            $em->remove($movie);
            $em->flush();
            $this->addFlash('warning', 'Film supprimé.');
        }
        return $this->redirectToRoute(
            'app_movie_index',
            [],
            Response::HTTP_SEE_OTHER
        );
    }
}
