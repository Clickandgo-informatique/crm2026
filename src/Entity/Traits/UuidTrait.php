<?php

namespace App\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

trait UuidTrait
{
    /**
     * Identifiant universel UUID version 7.
     *
     * La colonne reste nullable temporairement pour permettre
     * la migration progressive des enregistrements existants.
     */
    #[ORM\Column(type: 'uuid', unique: true, nullable: true)]
    private ?Uuid $uuid = null;

    /**
     * Retourne l'identifiant UUID.
     */
    public function getUuid(): ?Uuid
    {
        return $this->uuid;
    }

    /**
     * Initialise l'UUID lors de la création de l'entité.
     *
     * Un UUID existant n'est jamais remplacé.
     */
    protected function initializeUuid(): void
    {
        $this->uuid ??= Uuid::v7();
    }
}
