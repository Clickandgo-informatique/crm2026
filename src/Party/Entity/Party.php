<?php

namespace App\Party\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UuidTrait;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'parties')]
#[ORM\InheritanceType('JOINED')]
#[ORM\DiscriminatorColumn(name: 'party_type', type: 'string', length: 20)]
#[ORM\DiscriminatorMap([
    'person' => \App\Person\Entity\Person::class,
    'organization' => \App\Entity\Organization::class,
])]
#[ORM\HasLifecycleCallbacks]
abstract class Party
{
    use TimestampableTrait;
    use UuidTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    protected ?string $reference = null;

    public function __construct()
    {
        $this->initializeUuid();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(?string $reference): static
    {
        $this->reference = $reference !== null ? trim($reference) : null;

        return $this;
    }

    abstract public function getDisplayName(): string;
}
