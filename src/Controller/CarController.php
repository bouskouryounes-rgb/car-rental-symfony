<?php

namespace App\Controller;

use App\Entity\Car;
use App\Form\CarType;
use App\Repository\CarRepository;
use App\Repository\LocationRepository;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/car')]
final class CarController extends AbstractController
{
    // ADMIN LIST: /car/
    #[Route('/', name: 'app_car_index', methods: ['GET'])]
    public function index(CarRepository $carRepository): Response
    {
        return $this->render('car/index.html.twig', [
            'cars' => $carRepository->findAll(),
        ]);
    }

    // PUBLIC CATALOG WITH FILTERS: /car/cars
    #[Route('/cars', name: 'app_car_catalog', methods: ['GET'])]
    public function catalog(
        Request $request,
        CarRepository $carRepository,
        LocationRepository $locationRepository,
        CategoryRepository $categoryRepository
    ): Response {
        // Read filter values from query parameters
        $categoryId = $request->query->get('category');
        $gearbox    = $request->query->get('gearbox');
        $fuel       = $request->query->get('fuel');
        $seats      = $request->query->get('seats');
        $maxPrice   = $request->query->get('maxPrice');
        $locationId = $request->query->get('location');

        // Build a simple criteria array for findBy
        $criteria = [];

        if ($gearbox) {
            $criteria['gearbox'] = $gearbox;
        }

        if ($fuel) {
            $criteria['fuel'] = $fuel;
        }

        if ($seats) {
            $criteria['seats'] = (int) $seats;
        }

        // For category, maxPrice, location we’ll handle manually below
        $orderBy = ['pricePerDay' => 'ASC'];

        $cars = $carRepository->findBy($criteria, $orderBy);

        // Filter by maxPrice manually if provided
        if ($maxPrice) {
            $maxPriceValue = (float) $maxPrice;
            $cars = array_filter($cars, static fn (Car $car) =>
                $car->getPricePerDay() <= $maxPriceValue
            );
        }

        // Filter by category manually if provided
        if ($categoryId) {
            $categoryIdValue = (int) $categoryId;
            $cars = array_filter($cars, static fn (Car $car) =>
                $car->getCategory() && $car->getCategory()->getId() === $categoryIdValue
            );
        }

        // Filter by location manually if provided
        if ($locationId) {
            $locationIdValue = (int) $locationId;
            $cars = array_filter($cars, static fn (Car $car) =>
                $car->getLocation() && $car->getLocation()->getId() === $locationIdValue
            );
        }

        // Data for filter dropdowns
        $locations  = $locationRepository->findAll();
        $categories = $categoryRepository->findAll();

        return $this->render('car/catalog.html.twig', [
            'cars'      => $cars,
            'filters'   => [
                'category' => $categoryId,
                'gearbox'  => $gearbox,
                'fuel'     => $fuel,
                'seats'    => $seats,
                'maxPrice' => $maxPrice,
                'location' => $locationId,
            ],
            'locations'  => $locations,
            'categories' => $categories,
        ]);
    }

    #[Route('/new', name: 'app_car_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $car  = new Car();
        $form = $this->createForm(CarType::class, $car);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($car);
            $entityManager->flush();

            return $this->redirectToRoute('app_car_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('car/new.html.twig', [
            'car'  => $car,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_car_show', methods: ['GET'])]
    public function show(Car $car): Response
    {
        return $this->render('car/show.html.twig', [
            'car' => $car,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_car_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Car $car, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CarType::class, $car);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_car_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('car/edit.html.twig', [
            'car'  => $car,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_car_delete', methods: ['POST'])]
    public function delete(Request $request, Car $car, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$car->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($car);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_car_index', [], Response::HTTP_SEE_OTHER);
    }
}