<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request, MailerInterface $mailer): Response
    {
        $contactForm = $this->createForm(ContactType::class);
        $contactForm->handleRequest($request);

        if ($contactForm->isSubmitted() && $contactForm->isValid()) {
            $data = $contactForm->getData();
            if(count($data->getServices()) !== 0) {
                $this->sendEmail($mailer, $data);
                $this->addFlash('success', 'Mail envoyé');
            }

            $this->addFlash('error', "You must a least one service");
            return $this->redirectToRoute('app_contact');
        }

        return $this->render('contact/index.html.twig', [
            'form' => $contactForm->createView(),
        ]);
    }

    private function sendEmail(MailerInterface $mailer, Contact $data): void
    {
        $toAddress = $data->getServices();

        $email = (new Email())
            ->from($data->getEmail())
            ->to(...$toAddress)
            ->priority(Email::PRIORITY_HIGH)
            ->subject('Time for Symfony Mailer!')
            ->text($data->getMessage());
            // ->html('<p>See Twig integration for better HTML integration!</p>');

        $mailer->send($email);
    }

}
