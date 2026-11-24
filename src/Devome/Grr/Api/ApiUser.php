<?php

namespace Devome\Grr\Api;

/** Utilisateur authentifié par un jeton d'API pour la requête en cours. */
final class ApiUser
{
    public function __construct(
        public readonly string $login,
        public readonly string $nom,
        public readonly string $prenom,
        public readonly string $email,
        public readonly string $statut,
        public readonly string $langue,
        public readonly int $tokenId,
        public readonly int $tokenExpiration,
    ) {
    }
}
