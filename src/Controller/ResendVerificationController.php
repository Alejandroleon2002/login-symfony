<?php

namespace App\Controller;

use App\Form\ResendVerificationEmailFormType;
use App\Repository\UserRepository;
use App\Security\EmailVerifier;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\Routing\Attribute\Route;

class ResendVerificationController extends AbstractController
{
    public function __construct(
        private EmailVerifier $emailVerifier,
    ) {}

    #[Route('/resend-verification', name: 'app_resend_verification')]
    public function index(
        Request $request,
        UserRepository $userRepository,
    ): Response {

        $form = $this->createForm(ResendVerificationEmailFormType::class);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $email = $form->get('email')->getData();

            $user = $userRepository->findOneBy([
                'email' => $email,
            ]);

            if ($user && !$user->isVerified()) {

                $this->emailVerifier->sendEmailConfirmation(
                    'app_verify_email',
                    $user,
                    (new TemplatedEmail())
                        ->from(new Address(
                            'noreply@login.local',
                            'Administrador'
                        ))
                        ->to((string) $user->getEmail())
                        ->subject('Confirma tu correo electrónico')
                        ->htmlTemplate('registration/confirmation_email.html.twig')
                );
            }

            $this->addFlash(
                'success',
                'Si existe una cuenta con ese correo, se ha enviado un nuevo email de confirmación.'
            );

            return $this->redirectToRoute('app_login');
        }

        return $this->render(
            'registration/resend_verification.html.twig',
            [
                'form' => $form,
            ]
        );
    }
}
