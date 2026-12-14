<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\ImgRepository;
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
            foreach ($voiture->getImages() as $image) {
                $image->setVoiture($voiture);
                $manager->persist($image);
            }

            $manager->persist($voiture);
            $manager->flush();

            $this->addFlash('success', 'La voiture a bien été enregistrée');
            return $this->redirectToRoute('voitures_index');
        }

        return $this->render('voitures/new.html.twig', [
            'myForm' => $form->createView(),
        ]);
    }

    /**
     * gère le form d'édition
     * 
     * @param Voiture $voiture
     * @param Request $request
     * @param EntityManagerInterface $manager
     * @return Response
     */
    #[Route("/voitures/{slug}/edit", name:"voitures_edit")]
    public function edit(
          #[MapEntity(mapping: ['slug' => 'slug'])] Voiture $voiture,
          Request $request, EntityManagerInterface $manager  
    ): Response
    {
        $form = $this->createForm(VoitureType::class,$voiture);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
             // gestion des images
            foreach( $voiture->getImages() as $image ){
                $image->setVoiture($voiture);
                $manager->persist($image);
            }
            $manager->persist($voiture);
            $manager->flush();

            $this->addFlash(
                "warning",
                "Les informations de la ".$voiture->getModel()." a bien été modifiée"
            );

            return $this->redirectToRoute("voitures_show",[
                'slug' => $voiture->getSlug()
            ]);
        }

        return $this->render("voitures/edit.html.twig",[
            "voiture" => $voiture,
            "myForm" => $form->createView()
        ]);
    }

    /**
     * gère l'affichage de la page show
     * 
     * @param Voiture $voiture
     * @param ImgRepository $imgRepo
     * @return Response
     */
    #[Route('/voitures/{slug}', name: "voitures_show")]
    public function show(
        #[MapEntity(mapping: ['slug' => 'slug'])] Voiture $voiture,
        ImgRepository $imgRepo
    ): Response {
        return $this->render("voitures/show.html.twig", [
            'voiture' => $voiture,
            'images' => $imgRepo->findBy(['voiture' => $voiture]),
        ]);
    }
}