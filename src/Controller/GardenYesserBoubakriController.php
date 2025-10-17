<?php

namespace App\Controller;

use App\Entity\GardenYesserBoubakri;
use App\Form\AddEditGardenYesserBoubakriType;
use App\Repository\GardenYesserBoubakriRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class GardenYesserBoubakriController extends AbstractController
{
    #[Route('/garden/yesser/boubakri', name: 'app_garden_yesser_boubakri')]
    public function index(): Response
    {
        return $this->render('garden_yesser_boubakri/index.html.twig', [
            'controller_name' => 'GardenYesserBoubakriController',
        ]);
    }

    #[Route('/garden/list', name: 'app_garden_yesser_boubakri_list')]
    public function gardenList(GardenYesserBoubakriRepository $repo): Response
    {
        return $this->render('garden_yesser_boubakri/gardenlist.html.twig', [
            'gardens' => $repo->findAll()
        ]);
    }

    #[Route('/garden/details/{id}', name: 'app_garden_yesser_boubakri_details')]
    public function gardenDetails($id, GardenYesserBoubakriRepository $repo): Response
    {
        return $this->render('garden_yesser_boubakri/details.html.twig', [
            'garden' => $repo->find($id)
        ]);
    }

    #[Route('/garden/create', name: 'app_garden_yesser_boubakri_create')]
    public function createGarden(Request $request, EntityManagerInterface $em): Response
    {
        $garden = new GardenYesserBoubakri();
        $form = $this->createForm(AddEditGardenYesserBoubakriType::class, $garden);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($garden);
            $em->flush();
            return $this->redirectToRoute('app_garden_yesser_boubakri_list');
        }

        return $this->render('garden_yesser_boubakri/form.html.twig', [
            'title' => 'Create Garden',
            'form' => $form
        ]);
    }

    #[Route('/garden/update/{id}', name: 'app_garden_yesser_boubakri_update')]
    public function updateGarden($id, Request $request, GardenYesserBoubakriRepository $repo, EntityManagerInterface $em): Response
    {
        $garden = $repo->find($id);
        $form = $this->createForm(AddEditGardenYesserBoubakriType::class, $garden);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_garden_yesser_boubakri_list');
        }

        return $this->render('garden_yesser_boubakri/form.html.twig', [
            'title' => 'Update Garden',
            'form' => $form
        ]);
    }

    #[Route('/garden/delete/{id}', name: 'app_garden_yesser_boubakri_delete')]
    public function deleteGarden($id, ManagerRegistry $doctrine): Response
    {
        $repo = $doctrine->getRepository(GardenYesserBoubakri::class);
        $garden = $repo->find($id);
        $em = $doctrine->getManager();

        if ($garden) {
            $em->remove($garden);
            $em->flush();
        }

        return $this->redirectToRoute('app_garden_yesser_boubakri_list');
    }
}