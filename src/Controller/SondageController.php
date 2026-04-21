<?php

namespace App\Controller;

use App\Entity\ChoixFilm;
use App\Entity\Sondage;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\SondageRepository;
use App\Repository\ChoixFilmRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\MovieLover;
use App\Entity\Vote;
use App\Repository\VoteRepository;

final class SondageController extends AbstractController
{
    #[Route('/sondage', name: 'app_sondage')]
    public function sondagesEnCours(SondageRepository $sondageRepository): Response
    {

        return $this->render('sondage/index.html.twig', [
            'sondages' => $sondageRepository->vaChercherSondagesEnCours()
        ]);
    }

    

    #[Route('/sondage/{id_sondage}', name: 'app_sondage_sondage')]
    public function filmDuSondage(int $id_sondage, ChoixFilmRepository $choixFilmRepository): Response{

        return $this->render('sondage/vote.html.twig', [
            'choixFilms' => $choixFilmRepository->vaChercherChoixFilmDUnSondage($id_sondage),
            
        ]);
    }

    #[Route('/sondage/vote/{id}', name: 'app_sondage_vote')]
    public function vote(EntityManagerInterface $manager, ChoixFilm $choixFilm, VoteRepository $voteRepository): Response{

        // on va chercher le choix de film correspondant à l'id_choix
        $id_film = $choixFilm->getFilm()->getId();

        // on va chercher l'id du sondage corespondant à l'id_choix
        $id_sondage = $choixFilm->getSondage()->getId();

        // on va chercher l'id du user connecté
        /** @var MovieLover $user */
        $user = $this->getUser();
        $user->getId();

        // on récupère la date et l'heure actuelle
        $datetime_vote = new \DateTime('now');

        // on vérifie que le user n'a pas déjà voté pour ce sondage
        $vote_existant = $voteRepository->aDejaVote($id_sondage, $user->getId());
        if($vote_existant !== null){
            $this->addFlash('error', 'Vous avez déjà voté pour ce sondage !');
            return $this->redirectToRoute('app_sondage_sondage', ['id_sondage' => $id_sondage]);
        }

        // on crée un nouveau vote
        $vote = new Vote();
        $vote->setIdChoixFilm($choixFilm);
        $vote->setIdMovieLover($user);
        $vote->setHeureVote($datetime_vote);
        $vote->setDateVote($datetime_vote);

        // on persit et on flush
        $manager->persist($vote);
        $manager->flush();

        $this->addFlash('vote_success', 'Votre vote a été enregistré !');
        return $this->redirectToRoute('app_sondage');
    }
}
