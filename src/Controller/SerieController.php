<?php

namespace App\Controller;

use App\Entity\Serie;
use App\Repository\SerieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\AjoutSerieType;
use Symfony\Component\HttpFoundation\Request;

final class SerieController extends AbstractController
{
    #[Route('/series', name: 'serie_list')]
    public function list(SerieRepository $repo): Response
    {
        $series = $repo->findBy(
            [],
            ['titre' => 'ASC']
        );
        return $this->render('serie/list.html.twig', [
            'series' => $series
        ]);
    }

    #[Route('/news', name: 'serie_tri')]

    public function tri(SerieRepository $repo): Response
    {
        $seriesTri = $repo->findBy(
            [],
            ['premiereDiffusion' => 'ASC'],
            4
        );
        return $this->render('news/news.html.twig', [
            'seriesTri' => $seriesTri
        ]);
    }



    #[Route('/serie/{id}', name: 'app_detailSerie')]
    public function serie(int $id, SerieRepository $repo): Response
    {
        $serie = $repo->find($id);
        if ($serie === null) {
            throw $this->createNotFoundException('ERREUR !');
        }
        return $this->render('serie/serie.html.twig', [
            'serie' => $serie
        ]);
    }

    #[Route('/series/add/', name: 'app_AjoutSerieType')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $serie = new Serie();
        $form = $this->createForm(AjoutSerieType::class, $serie);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($serie);
            $em->flush();
            return $this->redirectToRoute('serie_list');
        }
        return $this->render('serie/add.html.twig', [
            'form' => $form->createView()
        ]);
    }
}
