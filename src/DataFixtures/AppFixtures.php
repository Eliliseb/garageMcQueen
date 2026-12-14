<?php

namespace App\DataFixtures;

use App\Entity\Carburant;
use App\Entity\Marques;
use App\Entity\Voiture;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $marques = ["Ford", "Audi", "BMW", "Mercedes", "Alfa Romeo", "Fiat", "Lancia"];

        $carburants = ["Essence", "Diesel", "Electrique", "LPG"];
        $carbuBdd = [];

        foreach ($carburants as $carbu) {
            $newCarbu = new Carburant();
            $newCarbu->setNom($carbu);
            $manager->persist($newCarbu);
            $carbuBdd[] = $newCarbu;
        }

        foreach ($marques as $marque) {
            $brand = new Marques();
            $brand->setNom($marque);
            $manager->persist($brand);

            $bdd = [];

            if ($marque == "Ford") {
                $ford = [
                    [
                        "model" => "Focus",
                        "km" => 15000,
                        "prix" => 10000,
                        "proprio" => 1,
                        "cylindre" => 2.5,
                        "puissance" => 150,
                        "transmission" => "manuelle",
                        "cover" => "https://i.pinimg.com/736x/61/82/d7/6182d75ea3eed9ed4919b0017efea0fb.jpg"
                    ],
                    [
                        "model" => "Fiesta",
                        "km" => 15000,
                        "prix" => 10000,
                        "proprio" => 1,
                        "cylindre" => 2.5,
                        "puissance" => 150,
                        "transmission" => "manuelle",
                        "cover" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQOOieOkbQi0951UhNtREJC10DS9cE_gdK1FhRGp4JV8wU1G1Av2AvkYRY&s=10"
                    ]
                ];

                $bdd = $ford;

            } elseif ($marque == "Alfa Romeo") {
                $alfa = [
                    [
                        "model" => "Tonale",
                        "km" => 1000,
                        "prix" => 45000,
                        "proprio" => 1,
                        "cylindre" => 1.5,
                        "puissance" => 180,
                        "transmission" => "Automatique",
                        "cover" => "https://images.autouncle.com/fr/car_images/a984a574-b841-4738-ae2c-baf9f6763168_2023-alfa-romeo-tonale-veloce-280.webp"
                    ]
                ];

                $bdd = $alfa;
            }

            if ($bdd) {
                foreach ($bdd as $car) {
                    $newVoiture = new Voiture();

                    $newVoiture->setModel($car['model'])
                        ->setMarque($brand)
                        ->setKm($car["km"])
                        ->setPrix($car["prix"])
                        ->setNbrProprietaire($car['proprio'])
                        ->setCylindre($car['cylindre'])
                        ->setPuissance($car['puissance'])
                        ->setCarburant($carbuBdd[rand(0, count($carbuBdd) - 1)])
                        ->setAnneeCircu(new \DateTime())
                        ->setTransmission($car['transmission'])
                        ->setDescription("Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores laboriosam aliquam maxime quae voluptas minima officia alias temporibus in totam assumenda nostrum, dicta praesentium suscipit possimus atque deleniti veritatis? Expedita?")
                        ->setOptionTxt("Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sapiente officia ratione libero similique ab vero, veniam illum velit ut esse, aperiam animi quidem! Eveniet aperiam, perspiciatis fugit assumenda incidunt consequatur.")
                        ->setCover($car['cover']);

                    $manager->persist($newVoiture);
                }
            }
        }

        $manager->flush();
    }
}

