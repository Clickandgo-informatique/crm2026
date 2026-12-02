<?php

namespace App\Entity;

use App\Repository\SocialAccountRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: SocialAccountRepository::class)]
#[ORM\Table(name: 'social_accounts')]
class SocialAccount
{
    public const NETWORK_LINKEDIN = 'linkedin';
    public const NETWORK_FACEBOOK = 'facebook';
    public const NETWORK_INSTAGRAM = 'instagram';
    public const NETWORK_X = 'x';
    public const NETWORK_YOUTUBE = 'youtube';
    public const NETWORK_TIKTOK = 'tiktok';
    public const NETWORK_PINTEREST = 'pinterest';
    public const NETWORK_GITHUB = 'github';
    public const NETWORK_OTHER = 'other';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Tenant propriétaire de ce compte social.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Tenant $tenant = null;

    // Compte associé à une organisation.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Organization $organization = null;

    // Compte associé à un établissement.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Establishment $establishment = null;

    // Compte associé à un intervenant ou collaborateur.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?StaffMember $staffMember = null;

    // Identifiant technique du réseau social.
    #[ORM\Column(length: 50)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 50)]
    private ?string $network = null;

    // Adresse complète du profil sur le réseau social.
    #[ORM\Column(length: 2048)]
    #[Assert\NotBlank]
    #[Assert\Url]
    #[Assert\Length(max: 2048)]
    private ?string $profileUrl = null;

    // Identifiant ou nom d'utilisateur sur le réseau.
    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    private ?string $username = null;

    // Nom affiché sur le réseau social.
    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    private ?string $displayName = null;

    // Permet de désigner le compte principal pour ce propriétaire.
    #[ORM\Column(options: ['default' => false])]
    private bool $isPrimary = false;

    // Permet de conserver les comptes qui ne sont plus utilisés.
    #[ORM\Column(options: ['default' => true])]
    private bool $active = true;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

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

    public function getStaffMember(): ?StaffMember
    {
        return $this->staffMember;
    }

    public function setStaffMember(?StaffMember $staffMember): static
    {
        $this->staffMember = $staffMember;

        return $this;
    }

    public function getNetwork(): ?string
    {
        return $this->network;
    }

    public function setNetwork(?string $network): static
    {
        $this->network = $network;

        return $this;
    }

    public function getProfileUrl(): ?string
    {
        return $this->profileUrl;
    }

    public function setProfileUrl(?string $profileUrl): static
    {
        $this->profileUrl = $profileUrl;

        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): static
    {
        $this->username = $username;

        return $this;
    }

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function setDisplayName(?string $displayName): static
    {
        $this->displayName = $displayName;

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

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }

    /**
     * Vérifie qu'un seul propriétaire est renseigné
     * et que toutes les entités appartiennent au même tenant.
     */
    #[Assert\Callback]
    public function validateOwnership(ExecutionContextInterface $context): void
    {
        $owners = array_filter([
            $this->organization,
            $this->establishment,
            $this->staffMember,
        ]);

        if (count($owners) !== 1) {
            $context->buildViolation(
                'Un compte social doit être associé à un seul propriétaire.'
            )
                ->atPath('organization')
                ->addViolation();

            return;
        }

        if ($this->tenant === null) {
            $context->buildViolation(
                'Un compte social doit être associé à un tenant.'
            )
                ->atPath('tenant')
                ->addViolation();

            return;
        }

        if ($this->organization !== null) {
            if ($this->organization->getTenant() !== $this->tenant) {
                $context->buildViolation(
                    'L’organisation doit appartenir au même tenant.'
                )
                    ->atPath('organization')
                    ->addViolation();
            }
        }

        if ($this->establishment !== null) {
            if (
                $this->establishment->getOrganization()->getTenant()
                !== $this->tenant
            ) {
                $context->buildViolation(
                    'L’établissement doit appartenir au même tenant.'
                )
                    ->atPath('establishment')
                    ->addViolation();
            }
        }

        if ($this->staffMember !== null) {
            if ($this->staffMember->getTenant() !== $this->tenant) {
                $context->buildViolation(
                    'Le collaborateur doit appartenir au même tenant.'
                )
                    ->atPath('staffMember')
                    ->addViolation();
            }
        }
    }
}
