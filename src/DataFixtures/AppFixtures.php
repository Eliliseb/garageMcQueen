<?php

namespace App\DataFixtures;

use App\Entity\Carburant;
use App\Entity\Marques;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);

        $marques = ["Ford","Audi","BMW","Mercedes","Alfa Romeo","Fiat","Lancia"];

        foreach($marques as $marque){
            $brand = new Marques();
            $brand->setNom($marque);
            $manager->persist($brand);
        }

        $carburants = ["Essence","Diesel","Electrique","LPG"];

        foreach($carburants as $carbu){
            $newCarbu = new Carburant();
            $newCarbu->setNom($carbu);
            $manager->persist($newCarbu);
        }

        $manager->flush();
    }
}
