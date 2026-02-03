<?php

namespace App\Controller;

use App\Entity\Vente;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class VenteController extends AbstractController
{
    #[Route('/FormVente', name: 'app_vente')]
    public function vente(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Créer un nouvel objet Vente
        $vente = new Vente();

        // Traiter la soumission du formulaire
        if ($request->isMethod('POST')) {
            $modele = $request->request->get('modele');
            $prix = $request->request->get('prix');
            $date = $request->request->get('date');
            $clientNom = $request->request->get('clientNom');
            $clientEmail = $request->request->get('clientEmail');

            // Vérifier que tous les champs requis sont remplis
            if (empty($modele) || empty($prix) || empty($clientNom) || empty($clientEmail)) {
                $this->addFlash('error', 'Veuillez remplir tous les champs requis.');
                return $this->redirectToRoute('app_vente');
            }

            // Remplir l'objet Vente
            $vente->setModele($modele);
            $vente->setPrix((float)$prix);
            $vente->setDate(new \DateTime($date));
            $vente->setClientNom($clientNom);
            $vente->setClientEmail($clientEmail);

            // Persist et flush dans la base de données
            $entityManager->persist($vente);
            $entityManager->flush();

            $this->addFlash('success', 'Vente ajoutée avec succès.');
            return $this->redirectToRoute('app_vente');
        }

        return $this->render('vente/index.html.twig');
    }

    #[Route('/fullVentes', name: 'app_fullVentes')]
    public function historique(EntityManagerInterface $entityManager): Response
    {
        // Récupérer toutes les ventes
        $ventes = $entityManager->getRepository(Vente::class)->findAll();

        return $this->render('vente/show.html.twig', [
            'Ventes' => $ventes,
        ]);
    }

    #[Route('/Vente/edit/{id}', name: 'app_vente_edit')]
    public function edit($id, Request $request, EntityManagerInterface $entityManager): Response
    {
        // Trouver la vente par ID
        $vente = $entityManager->getRepository(Vente::class)->find($id);

        if (!$vente) {
            $this->addFlash('error', 'Vente non trouvée.');
            return $this->redirectToRoute('app_fullVentes');
        }

        // Mettre à jour la vente
        if ($request->isMethod('POST')) {
            $vente->setModele($request->request->get('modele'));
            $vente->setPrix((float)$request->request->get('prix'));
            $vente->setDate(new \DateTime($request->request->get('date')));
            $vente->setClientNom($request->request->get('clientNom'));
            $vente->setClientEmail($request->request->get('clientEmail'));

            $entityManager->flush();
            $this->addFlash('success', 'Vente modifiée avec succès.');

            return $this->redirectToRoute('app_fullVentes');
        }

        return $this->render('vente/edit.html.twig', [
            'vente' => $vente,
        ]);
    }

    #[Route('/Vente/delete/{id}', name: 'app_vente_delete')]
    public function delete($id, EntityManagerInterface $entityManager): Response
    {
        // Trouver la vente par ID
        $vente = $entityManager->getRepository(Vente::class)->find($id);

        if (!$vente) {
            $this->addFlash('error', 'Vente non trouvée.');
            return new Response('Vente non trouvée.', Response::HTTP_NOT_FOUND);
        }

        $entityManager->remove($vente);
        $entityManager->flush();

        $this->addFlash('success', 'Vente supprimée avec succès.');
        return new Response('Vente supprimée avec succès.', Response::HTTP_OK);
    }
}
