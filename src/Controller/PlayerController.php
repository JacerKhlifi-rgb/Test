<?php

namespace App\Controller;
use App\Entity\Club;
use App\Repository\ClubRepository;
use App\Entity\Player;
use App\Form\PlayerType;
use App\Repository\PlayerRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

final class PlayerController extends AbstractController
{
    #[Route('/player', name: 'app_player')]
    public function index(): Response
    {
        return $this->render('player/index.html.twig', [
            'controller_name' => 'PlayerController',
        ]);
    }
    #[Route('/addJooueurToClub/{id}', name: 'addJooueurToClub')]
public function addJooueurToClub(ManagerRegistry $mr, Request $req, ClubRepository $repo,int $id): Response
{
    // Récupérer la classe par son ID
    $club = $repo->find($id);
    // Créer un nouvel étudiant et l'associer à la classe
    $Player = new Player();
    $Player->setClub($club); // On assigne directement la classe
    // Créer le formulaire pour l'étudiant
    $form = $this->createForm(PlayerType::class, $Player);
    // Traiter la requête
    $form->handleRequest($req);
    // Si le formulaire est soumis et valide, enregistrer l'étudiant
    if ($form->isSubmitted() && $form->isValid()) {
        $em = $mr->getManager();
        $em->persist($Player);
        $em->flush();
        $this->addFlash('success', "joueur ajouté à la club {$club->getName()} !");
        return $this->redirectToRoute('list_club');
    }
    return $this->render('player/add.html.twig', [
        'formPlayer' => $form->createView(),
        'club' => $club
    ]);
}
}
