<?php

namespace App\Security;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAccountStatusException;
use Symfony\Component\Security\Core\User\UserCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class UserChecker implements UserCheckerInterface
{
    public function checkPreAuth(UserInterface $user): void
    {
    }

    public function checkPostAuth(UserInterface $user, ?TokenInterface $token = null): void
    {
        if (!$user instanceof User) {
            return;
        }

        if (in_array('ROLE_SUPER_ADMIN', $user->getRoles(), true)) {
            return;
        }

        if ($user->getTenant() === null) {
            throw new CustomUserMessageAccountStatusException(
                'Votre compte n’est associé à aucun espace client. Veuillez contacter l’administrateur.'
            );
        }

        if (!$user->getTenant()->isEnabled()) {
            throw new CustomUserMessageAccountStatusException(
                'Votre espace client est désactivé. Veuillez contacter l’administrateur.'
            );
        }
    }
}
