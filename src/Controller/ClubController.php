<?php

namespace App\Controller;
use App\Entity\Club;
use App\Repository\ClubRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ClubController extends AbstractController
{

    #[Route('/ListClub', name: 'list_club')]
    public function ListClub(ClubRepository $r , ManagerRegistry $mr): Response //1- injection de dépendance
    {
        $result = $r->findAll();  // 2- appel de la méthode findAll() recuperation de tous les utilisateurs
         //3- transmission des données à la vue
        return $this->render('club/index.html.twig', [
            'result' => $result,
        ]);

    }
    #[Route('/club/{id}', name: 'show_players')]
    public function removeUser(ManagerRegistry $mr, $id, ClubRepository $repo): Response 

    {
       $club = $repo->find($id);

        return $this->render('club/show.html.twig', [
            'club' => $club,
            'players'=>$club->getPlayers()
    
        ]);
    }

}
