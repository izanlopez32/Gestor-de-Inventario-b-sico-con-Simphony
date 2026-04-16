<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class CreateUserController
{
    #[Route('/create-admin', name: 'create_admin')]
    public function create_ADMIN(
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): Response {
        $user = new User();
        $user->setEmail('admin@admin.com');
        $user->setRoles(['ROLE_ADMIN']);

        $hashedPassword = $hasher->hashPassword($user, 'admin123');
        $user->setPassword($hashedPassword);

        $em->persist($user);
        $em->flush();

        return new Response('Usuario admin creado');
    }

        #[Route('/create-user', name: 'create_user')]
    public function create_USER(
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): Response {
        $user = new User();
        $user->setEmail('user@user.com');
        $user->setRoles(['ROLE_USER']);

        $hashedPassword = $hasher->hashPassword($user, 'user123');
        $user->setPassword($hashedPassword);

        $em->persist($user);
        $em->flush();

        return new Response('Usuario normal creado');
    }
}
