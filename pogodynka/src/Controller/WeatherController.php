<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\LocationRepository;
use App\Repository\MeasurementRepository;


final class WeatherController extends AbstractController
{
    #[Route('/weather/{city}/{country?}', name: 'app_weather')]
    public function city(string $city, ?string $country,LocationRepository $locationRepository,MeasurementRepository $measurementRepository): Response
    {
        $criteria = ['city' => $city];
        if ($country) {
            $criteria['country'] = $country;
        }

        $location = $locationRepository->findOneBy($criteria);
        $measurements = $measurementRepository->findByLocation($location);

        return $this->render('weather/city.html.twig', [
            'location' => $location,
            'measurements' => $measurements,
        ]);
    }
}
