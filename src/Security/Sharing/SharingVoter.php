<?php

declare(strict_types=1);

namespace Athorrent\Security\Sharing;

use Athorrent\Database\Entity\Sharing;
use Athorrent\Database\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<SharingVoter::REMOVE, Sharing>
 */
class SharingVoter extends Voter
{
    public const string REMOVE = 'REMOVE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $attribute === self::REMOVE && $subject instanceof Sharing;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        return $user instanceof User && $subject->getUser()->is($user);
    }
}
