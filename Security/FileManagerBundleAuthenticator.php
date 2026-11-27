<?php

namespace Akyos\FileManagerBundle\Security;

use Akyos\CoreBundle\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\SecurityRequestAttributes;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

class FileManagerBundleAuthenticator extends AbstractLoginFormAuthenticator
{
	use TargetPathTrait;

	public function __construct(private EntityManagerInterface $entityManager, private UrlGeneratorInterface $urlGenerator)
	{
	}

	public function supports(Request $request): bool
	{
		return 'file_manager_login' === $request->attributes->get('_route') && $request->isMethod('POST');
	}

	public function authenticate(Request $request): Passport
	{
		$email = (string)$request->request->get('email');
		$request->getSession()->set(SecurityRequestAttributes::LAST_USERNAME, $email);

		return new Passport(
			new UserBadge($email, function (string $email) {
				$user = $this->entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
				if (!$user) {
					throw new CustomUserMessageAuthenticationException('Cet email n\'est associé à aucun compte utilisateur.');
				}
				return $user;
			}),
			new PasswordCredentials((string)$request->request->get('password')),
			[new CsrfTokenBadge('authenticate', (string)$request->request->get('_csrf_token')), new RememberMeBadge()]
		);
	}

	public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
	{
		if ($targetPath = $this->getTargetPath($request->getSession(), $firewallName)) {
			return new RedirectResponse($targetPath);
		}

		return new RedirectResponse($this->urlGenerator->generate('file_index'));
	}

	protected function getLoginUrl(Request $request): string
	{
		return $this->urlGenerator->generate('file_manager_login');
	}
}
