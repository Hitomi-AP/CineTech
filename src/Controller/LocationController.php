<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\LocationRepository;
use App\Form\LocationEditType;
use App\Entity\Location;
use App\Form\LocationType;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class LocationController extends AbstractController
{
    #[Route('/location', name: 'app_location', requirements: ['id' => '\d+'], methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function index(LocationRepository $locationRepository): Response
    {
        $locations = $locationRepository->findAllWithUserMovie();
        return $this->render('location/index.html.twig', [
            'controller_name' => 'LocationController',
            'locations' => $locations
        ]);
    }


    #[Route('/location/new', name: 'app_location_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $location = new Location();
        $location
            ->setUser($this->getUser())
            ->setRentedAt(new \DateTimeImmutable());

        $form = $this->createForm(LocationType::class, $location);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($location);
            $em->flush();

            $this->addFlash('success', 'La location a bien été créée.');

            return $this->redirectToRoute('app_location_new');
        }

        return $this->render('location/new.html.twig', [
            'form' => $form->createView(),
            'location' => $location,
        ]);
    }
    #[Route('/location/{id}/edit', name: 'app_location_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Location $location, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(LocationEditType::class, $location);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'La location a été modifiée.');

            return $this->redirectToRoute('app_location');
        }

        return $this->render('location/edit.html.twig', [
            'form' => $form->createView(),
            'location' => $location,
        ]);
    }

    #[Route('/location/{id}/delete', name: 'app_location_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Location $location, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $location->getId(), $request->request->get('_token'))) {
            $em->remove($location);
            $em->flush();

            $this->addFlash('success', 'La location a été supprimée.');
        }

        return $this->redirectToRoute('app_location');
    }
}
