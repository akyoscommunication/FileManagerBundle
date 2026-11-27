<?php

namespace Akyos\FileManagerBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

#[Route(path: '/file-manager', name: 'file_manager_')]
class SecurityController extends AbstractController
{
	/**
     * @param AuthenticationUtils $authenticationUtils
     * @return Response
     */
    #[Route(path: '/login', name: 'login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
	{
		// if ($this->getUser()) {
		//     return $this->redirectToRoute('target_path');
		// }

		// get the login error if there is one
		$error = $authenticationUtils->getLastAuthenticationError();
		// last username entered by the account
		$lastUsername = $authenticationUtils->getLastUsername();

		return $this->render('@AkyosCore/security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
	}

	#[Route(path: '/logout', name: 'logout')]
    public function logout()
	{
		throw new \Exception('This method can be blank - it will be intercepted by the logout key on your firewall');
	}
}
