<?php


use App\Repository\VoitureRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class VoitureController extends AbstractController // [cite: 68]
{
    #[Route('/voitures', name: 'app_voiture')] // [cite: 70]
    public function listeVoiture(VoitureRepository $vr): Response // [cite: 71]
    {
        $voitures = $vr->findAll(); // [cite: 74]

        return $this->render('voiture/listeVoiture.html.twig', [ // [cite: 75]
            'listeVoiture' => $voitures, // [cite: 76]
        ]);
    }

#[Route('/voiture/add', name: 'app_voiture_add')]
public function addVoiture(Request $request, EntityManagerInterface $em): Response
{
    $voiture = new Voiture(); // New instance
    $form = $this->createForm(VoitureForm::class, $voiture);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) { // Check for submit 
        $em->persist($voiture); // Persist the data 
        $em->flush();
        
        // Redirect to the list 
        return $this->redirectToRoute('app_voiture');
    }

    return $this->render('voiture/addVoiture.html.twig', [
        'formV' => $form->createView(),
    ]);
}
}
    

