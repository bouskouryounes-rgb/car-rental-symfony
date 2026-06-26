<?php

namespace App\Controller;

use App\Repository\CarRepository;
use App\Repository\LocationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        CarRepository $carRepository,
        LocationRepository $locationRepository
    ): Response {
        // Latest cars for the hero and "Latest arrivals" section
        $latestCars = $carRepository->findBy([], ['id' => 'DESC'], 6);

        // All locations for the homepage select + cards
        $locations = $locationRepository->findAll();

        return $this->render('home/index.html.twig', [
            'latest_cars' => $latestCars,
            'locations'   => $locations,
        ]);
    }

    #[Route('/about', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('page/about.html.twig');
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('page/contact.html.twig');
    }
}