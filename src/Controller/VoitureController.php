<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\VoitureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class VoitureController extends AbstractController
{

    /**
     * affichage de la page voitures
     *
     * @param VoitureRepository $repo
     * @return Response
     */
    #[Route('/voitures', name: 'voitures_index')]
    public function index(VoitureRepository $repo): Response
    {
        $voitures = $repo->findAll();
        return $this->render('voitures/index.html.twig', [
            'voitures' => $voitures,
        ]);
    }

    
    #[Route('/voitures/{slug}', name: "voitures_show")]
    public function show(
      #[MapEntity(mapping: ['slug' => 'slug'])] Voiture $voiture): Response
    {
        return $this->render("voitures/show.html.twig",[
            'voiture' => $voiture
        ]);
    }

    /**
     * gère le form d'ajout de voiture
     *
     * @param Request $request
     * @param EntityManagerInterface $manager
     * @return Response
     */
    #[Route('/voitures/new', name: 'voitures_create')]
    public function create(Request $request, EntityManagerInterface $manager): Response
    {
    $voiture = new Voiture();
    $form = $this->createForm(VoitureType::class, $voiture);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {

        $manager->persist($voiture);
        $manager->flush();

        $this->addFlash('success', 'La voiture a bien été enregistrée');
        return $this->redirectToRoute('voitures_index');
    }

    return $this->render('voitures/new.html.twig', [
        'myForm' => $form->createView(),
    ]);
}
}