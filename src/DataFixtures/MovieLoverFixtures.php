<?php

namespace App\DataFixtures;

use App\Entity\MovieLover;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class MovieLoverFixtures extends Fixture
{
    // Service de hachage de mot de passe
    private UserPasswordHasherInterface $passwordHasher;

    /**
     * Constructeur pour injecter le service de hachage de mot de passe
     */
    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    /**
     * Méthode pour charger les données de test dans la base de données
     */
    public function load(ObjectManager $manager): void
    {
        echo "---------------------------------------------------\n";
        echo "Début du chargement des fixtures pour MovieLover...\n";
        echo "---------------------------------------------------\n\n";

        // Création de l'utilisateur admin
        echo "---------------------------------------------------\n";
        echo "Création de l'utilisateur admin...\n";
        echo "---------------------------------------------------\n";

        $admin = new MovieLover();
        // Hachage du mot de passe
        $admin->setPassword(
            $this->passwordHasher->hashPassword($admin, 'admin123')
        );
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setUsername('admin@example.com');
    
        $manager->persist($admin);

        echo "Admin créé : admin@example.com (mot de passe: admin123)\n";
        echo "---------------------------------------------------\n\n";

        // Création des utilisateurs ROLE_USER
        $numberOfUsers = 10;

        echo "---------------------------------------------------\n";
        echo "Création de $numberOfUsers utilisateurs avec le rôle ROLE_USER...\n";
        echo "---------------------------------------------------\n";

        for ($i = 0; $i < $numberOfUsers; $i++) {

            $user = new MovieLover();
            $user->setUsername(sprintf('user%d@example.com', $i));
            
            $user->setRoles(['ROLE_USER']);
            $user->setPassword(
                $this->passwordHasher->hashPassword($user, 'user123')
            );
            
            

            

            $manager->persist($user);

            echo "Utilisateur créé : " . $user->getUsername() . " (mot de passe: user123)\n";
        }

        echo "---------------------------------------------------\n\n";

        // Enregistrement en base
        $manager->flush();

        echo "Toutes les fixtures ont été chargées avec succès !\n";
    }
}