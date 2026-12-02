<?php

namespace App\Entity;

use App\Entity\Enum\AddressUsageType;
use App\Repository\AddressUsageRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: AddressUsageRepository::class)]
#[ORM\Table(
    name: 'address_usages',
    uniqueConstraints: [
        new ORM\UniqueConstraint(
            name: 'uniq_address_usage_type',
            columns: ['address_id', 'usage_type']
        )
    ],
    indexes: [
        new ORM\Index(
            name: 'idx_address_usage_active',
            columns: ['active']
        ),
        new ORM\Index(
            name: 'idx_address_usage_default',
            columns: ['is_default']
        )
    ]
)]
class AddressUsage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Adresse à laquelle cet usage est associé.
    // La suppression de l'adresse doit être contrôlée
    // afin de préserver l'historique des usages.
    #[ORM\ManyToOne(inversedBy: 'usages')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Address $address = null;

    // Type d'utilisation de l'adresse.
    #[ORM\Column(name: 'usage_type', enumType: AddressUsageType::class)]
    private AddressUsageType $type = AddressUsageType::OTHER;

    // Indique si cet usage est actuellement utilisable.
    #[ORM\Column(options: ['default' => true])]
    private bool $active = true;

    // Indique si cette adresse est celle à privilégier
    // pour cet usage chez son propriétaire.
    #[ORM\Column(name: 'is_default', options: ['default' => false])]
    private bool $isDefault = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAddress(): ?Address
    {
        return $this->address;
    }

    public function setAddress(?Address $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getType(): AddressUsageType
    {
        return $this->type;
    }

    public function setType(AddressUsageType $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): static
    {
        $this->active = $active;

        // Un usage inactif ne peut pas être l'usage par défaut.
        if (!$active) {
            $this->isDefault = false;
        }

        return $this;
    }

    public function isDefault(): bool
    {
        return $this->isDefault;
    }

    public function setIsDefault(bool $isDefault): static
    {
        // Un usage par défaut doit obligatoirement être actif.
        if ($isDefault) {
            $this->active = true;
        }

        $this->isDefault = $isDefault;

        return $this;
    }

    /**
     * Vérifie la cohérence entre l'adresse et l'usage.
     */
    #[Assert\Callback]
    public function validateUsage(ExecutionContextInterface $context): void
    {
        if ($this->address === null) {
            $context->buildViolation(
                'Un usage doit obligatoirement être associé à une adresse.'
            )
                ->atPath('address')
                ->addViolation();
        }

        if ($this->isDefault && !$this->active) {
            $context->buildViolation(
                'Un usage inactif ne peut pas être défini par défaut.'
            )
                ->atPath('isDefault')
                ->addViolation();
        }
    }
}
