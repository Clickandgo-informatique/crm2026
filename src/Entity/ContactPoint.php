<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\ContactPointRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: ContactPointRepository::class)]
#[ORM\Table(name: 'contact_points')]
#[ORM\Index(name: 'idx_contact_point_type_value', columns: ['type', 'value'])]
#[ORM\HasLifecycleCallbacks]
class ContactPoint
{
    use TimestampableTrait;

    public const TYPE_EMAIL = 'email';
    public const TYPE_PHONE = 'phone';
    public const TYPE_MOBILE = 'mobile';
    public const TYPE_FAX = 'fax';
    public const TYPE_WEBSITE = 'website';
    public const TYPE_OTHER = 'other';

    public const TYPES = [
        self::TYPE_EMAIL,
        self::TYPE_PHONE,
        self::TYPE_MOBILE,
        self::TYPE_FAX,
        self::TYPE_WEBSITE,
        self::TYPE_OTHER,
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Tenant $tenant = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?Organization $organization = null;

    #[ORM\ManyToOne(inversedBy: 'contactPoints')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?Establishment $establishment = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?StaffMember $staffMember = null;

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank]
    #[Assert\Choice(choices: self::TYPES)]
    private ?string $type = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $label = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $value = null;

    #[ORM\Column(options: ['default' => false])]
    private bool $isPrimary = false;

    #[ORM\Column(options: ['default' => true])]
    private bool $active = true;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $verifiedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTenant(): ?Tenant
    {
        return $this->tenant;
    }

    public function setTenant(?Tenant $tenant): static
    {
        $this->tenant = $tenant;

        return $this;
    }

    public function getOrganization(): ?Organization
    {
        return $this->organization;
    }

    public function setOrganization(?Organization $organization): static
    {
        $this->organization = $organization;

        return $this;
    }

    public function getEstablishment(): ?Establishment
    {
        return $this->establishment;
    }

    public function setEstablishment(?Establishment $establishment): static
    {
        $this->establishment = $establishment;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getStaffMember(): ?StaffMember
    {
        return $this->staffMember;
    }

    public function setStaffMember(?StaffMember $staffMember): static
    {
        $this->staffMember = $staffMember;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): static
    {
        $this->label = $label !== null ? trim($label) : null;

        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(string $value): static
    {
        $this->value = trim($value);

        return $this;
    }

    public function isPrimary(): bool
    {
        return $this->isPrimary;
    }

    public function setIsPrimary(bool $isPrimary): static
    {
        $this->isPrimary = $isPrimary;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): static
    {
        $this->active = $active;

        return $this;
    }

    public function getVerifiedAt(): ?\DateTimeImmutable
    {
        return $this->verifiedAt;
    }

    public function setVerifiedAt(?\DateTimeImmutable $verifiedAt): static
    {
        $this->verifiedAt = $verifiedAt;

        return $this;
    }

    /**
     * Vérifie qu'un point de contact possède exactement un propriétaire.
     */
    #[Assert\Callback]
    public function validateOwner(ExecutionContextInterface $context): void
    {
        $owners = [
            $this->organization,
            $this->establishment,
            $this->user,
            $this->staffMember,
        ];

        $ownerCount = count(array_filter(
            $owners,
            static fn ($owner): bool => $owner !== null
        ));

        if ($ownerCount !== 1) {
            $context->buildViolation(
                'Un point de contact doit être rattaché à un seul propriétaire.'
            )
                ->atPath('organization')
                ->addViolation();
        }

        $owner = $this->organization
            ?? $this->establishment
            ?? $this->user
            ?? $this->staffMember;

        if ($owner !== null) {
            $ownerTenant = $owner instanceof Establishment
                ? $owner->getOrganization()?->getTenant()
                : $owner->getTenant();

            if (
                $this->tenant !== null
                && $ownerTenant !== null
                && $this->tenant !== $ownerTenant
            ) {
                $context->buildViolation(
                    'Le propriétaire et le point de contact doivent appartenir au même tenant.'
                )
                    ->atPath('tenant')
                    ->addViolation();
            }
        }
    }
}