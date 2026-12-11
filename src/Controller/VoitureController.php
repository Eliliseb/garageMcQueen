<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\VoitureRepository;
use Doctrine\ORM\EntityManagerInterface;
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

    //gère les images ici plus tard

    if ($form->isSubmitted() && $form->isValid()) {
        $manager->persist($voiture);
        $manager->flush();

        $this->addFlash('success', 'La voiture a bien été enregistrée');
        return $this->redirectToRoute('voitures_index');
    }

    return $this->render('voiture/new.html.twig', [
        'myForm' => $form->createView(),
    ]);
}
}