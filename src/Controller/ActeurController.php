<?php

namespace App\Controller;
use App\Entity\Acteur;
use App\Repository\ActeurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

final class ActeurController extends AbstractController
{
    #[Route('/testActeur', name: 'app_acteur')]
    public function testActeur(EntityManagerInterface $em, ActeurRepository $repo ): Response
    {
        $unActeur = new Acteur();
        $unActeur -> setNom('Randria')
        ->setPrenom('Brady')
        ->setDateNaissance(new \DateTime('2007-10-10 10:24:59'));
        $em->persist($unActeur);
        $em->flush();
        return new Response("Acteur");
    }
}
