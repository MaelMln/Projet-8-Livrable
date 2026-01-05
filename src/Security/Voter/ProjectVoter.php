<?php

namespace App\Security\Voter;

use App\Entity\Project;
use App\Entity\Task;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

class ProjectVoter extends Voter
{
	protected function supports(string $attribute, mixed $subject): bool
	{
		return ($attribute === 'acces_projet' && $subject instanceof Project)
			|| ($attribute === 'acces_tache' && $subject instanceof Task);
	}

	protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
	{
		if ($attribute === 'acces_projet') {
			$project = $subject;
		} else {
			$project = $subject->getProject();
		}

		$user = $token->getUser();

		if (!$user instanceof UserInterface || !$project) {
			return false;
		}

		return $user->isAdmin() || $project->getMembers()->contains($user);
	}
}
