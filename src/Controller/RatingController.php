<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Historique;
use App\Entity\MovieLover;
use App\Repository\HistoriqueRepository;
use App\Entity\Rating;
use App\Form\RatingFilmType;
use App\Repository\RatingRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;


final class RatingController extends AbstractController
{
    #[Route('/rating', name: 'app_rating')]
    public function index(): Response
    {
        return $this->render('rating/index.html.twig', [
            'controller_name' => 'RatingController',
        ]);
    }

    // route pour aller chercher tous les films dans l'historique de l'année en cours
    #[Route('/rating/films/{year}', name: 'app_rating_historique')]
    public function vaChercherFilmParAnnee(int $year, HistoriqueRepository $historiqueRepository): Response
    {
        // on va récupére les films historisés dans l'année en cours
        $resultat = $historiqueRepository->findFilmsByYear($year);
 
        return $this->render('rating/vote_film.html.twig', [
        'historiques' => $resultat,
]);
    }

    // route pour aller mettre la note et le commentaire d'un utilisateur par rapport au film dans la table rating
     #[Route('/rating/new/{historique_id},{choix_film}', name: 'app_rating_note')]
     public function note(
        Request $request, 
        EntityManagerInterface $entityManager,
        $historique_id, 
        int $choix_film, 
        RatingRepository $ratingRepository, 
        HistoriqueRepository $historiqueRepository
        
        ): Response{

        //on crée une nouvelle note
        $rating = new Rating();
        
        $form = $this->createForm(RatingFilmType::class, $rating);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {

            /** @var MovieLover $user */
                $user = $this->getUser();


            $historique = $historiqueRepository->find($historique_id);

            // on regarde si l'utilisateur a déjà noté le film
            $aDejaVote = $ratingRepository->findOneBy([
                'id_MovieLover' => $user->getId(),

                'date_histo' => $historique,
            ]);

            if ($aDejaVote){
                // si l'utilisateur a déjà noré le film, on renvoit sur la page des films avec un message "vous avez déjà noté ce film"
                return $this->redirectToRoute('app_rating', [
                    'message' => 'Vous avez déjà noté ce film.'
                ]);
            }
            $rating->setIdMovieLover($user);
            $rating->setDateHisto($historique);
            $entityManager->persist($rating);
            $entityManager->flush();

            $this->addFlash('success', 'Votre note a été enregistrée !');
            return $this->redirectToRoute('app_home');
        }
        return $this->render('rating/new.html.twig', [
            'form' => $form->createView(),
        ]);

     }
}

