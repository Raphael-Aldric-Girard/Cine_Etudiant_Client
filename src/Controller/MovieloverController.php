<?php

namespace App\Controller;

use App\Entity\MovieLover;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Form\ChangePasswordType;
use Doctrine\ORM\EntityManagerInterface;


class MovieloverController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('movielover/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    //route pour le changement de mot de passe


    #[Route(path: '/change-password', name: 'app_change_password')]
    public function changePassword(
        Request $request, 
        UserPasswordHasherInterface $userPasswordHasher,
        EntityManagerInterface $entityManager,
        
    ): Response {

        /** @var MovieLover $user */
        $user = $this->getUser();
        
        $form = $this->createForm(ChangePasswordType::class, $user);
        $form->handleRequest($request);

        //on vérifie que le formulaire est soumis et valide
        if ($form->isSubmitted() && $form->isValid()) {
            dd('formulaire soumis');
            //on récupère le mot de passe clair du champ 'oldPassword'
            $oldPassword = $form->get('oldPassword')->getData();


            //on vérifie que le mot de passe actuel est correct
           if (!$userPasswordHasher->isPasswordValid($user, $oldPassword)){
                $this->addFlash('mdp_error', 'Le mot de passe actuel est incorrect !');
                return $this->redirectToRoute('app_change_password');
           }

            //on récupère le nouveau mot de passe clair 
            $plainPassword = $form->get('plainPassword')->getData();

            //on le hache
            $hashedPassword = $userPasswordHasher->hashPassword($user, $plainPassword);

            //on modifie le mot de passe haché
            $user->setPassword($hashedPassword);

            // 4. On enregistre en base
            $entityManager->flush();

            $this->addFlash('mdp_success', 'Mot de passe mis à jour !');
            return $this->redirectToRoute('app_home');
        }

        return $this->render('movielover/change_mdp.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}