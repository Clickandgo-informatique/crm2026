<?php

namespace App\Entity;

use App\Party\Entity\Party;
use App\Repository\OrganizationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: OrganizationRepository::class)]
#[ORM\Table(name: 'organizations')]
#[ORM\UniqueConstraint(name: 'uniq_organization_tenant_siren', columns: ['tenant_id', 'siren'])]
#[UniqueEntity(
    fields: ['tenant', 'siren'],
    message: 'Cette organisation existe déjà dans cet espace.',
    ignoreNull: true
)]
class Organization extends Party
{
    #[ORM\ManyToOne(inversedBy: 'organizations')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Tenant $tenant = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 180)]
    private ?string $name = null;

    #[ORM\Column(length: 180, nullable: true)]
    #[Assert\Length(max: 180)]
    private ?string $legalName = null;

    #[ORM\Column(length: 180, nullable: true)]
    #[Assert\Length(max: 180)]
    private ?string $tradeName = null;

    #[ORM\Column(length: 9, nullable: true)]
    #[Assert\Regex(
        pattern: '/^\d{9}$/',
        message: 'Le SIREN doit comporter exactement 9 chiffres.'
    )]
    private ?string $siren = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Length(max: 20)]
    private ?string $vatNumber = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $legalForm = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Url]
    #[Assert\Length(max: 255)]
    private ?string $website = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(options: ['default' => true])]
    private bool $active = true;

    /**
     * Établissements rattachés à cette organisation.
     *
     * @var Collection<int, Establishment>
     */
    #[ORM\OneToMany(
        mappedBy: 'organization',
        targetEntity: Establishment::class,
        cascade: ['persist']
    )]
    private Collection $establishments;

    /**
     * Intervenants associés directement à cette organisation.
     *
     * @var Collection<int, OrganizationMember>
     */
    #[ORM\OneToMany(
        mappedBy: 'organization',
        targetEntity: OrganizationMember::class,
        cascade: ['persist']
    )]
    private Collection $organizationMembers;

    public function __construct()
    {
        parent::__construct();

        $this->establishments = new ArrayCollection();
        $this->organizationMembers = new ArrayCollection();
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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = trim($name);

        return $this;
    }

    public function getLegalName(): ?string
    {
        return $this->legalName;
    }

    public function setLegalName(?string $legalName): static
    {
        $this->legalName = $legalName !== null ? trim($legalName) : null;

        return $this;
    }

    public function getTradeName(): ?string
    {
        return $this->tradeName;
    }

    public function setTradeName(?string $tradeName): static
    {
        $this->tradeName = $tradeName !== null ? trim($tradeName) : null;

        return $this;
    }

    public function getSiren(): ?string
    {
        return $this->siren;
    }

    public function setSiren(?string $siren): static
    {
        $this->siren = $siren !== null ? trim($siren) : null;

        return $this;
    }

    public function getVatNumber(): ?string
    {
        return $this->vatNumber;
    }

    public function setVatNumber(?string $vatNumber): static
    {
        $this->vatNumber = $vatNumber !== null ? trim($vatNumber) : null;

        return $this;
    }

    public function getLegalForm(): ?string
    {
        return $this->legalForm;
    }

    public function setLegalForm(?string $legalForm): static
    {
        $this->legalForm = $legalForm !== null ? trim($legalForm) : null;

        return $this;
    }

    public function getWebsite(): ?string
    {
        return $this->website;
    }

    public function setWebsite(?string $website): static
    {
        $this->website = $website !== null ? trim($website) : null;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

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

    public function getEstablishments(): Collection
    {
        return $this->establishments;
    }

    public function addEstablishment(Establishment $establishment): static
    {
        if (!$this->establishments->contains($establishment)) {
            $this->establishments->add($establishment);
            $establishment->setOrganization($this);
        }

        return $this;
    }

    public function removeEstablishment(Establishment $establishment): static
    {
        // Un établissement doit conserver son organisation de rattachement.
        // Sa fermeture doit être gérée via son statut.
        return $this;
    }

    public function getHeadOffice(): ?Establishment
    {
        foreach ($this->establishments as $establishment) {
            if ($establishment->isHeadOffice() && $establishment->isActive()) {
                return $establishment;
            }
        }

        return null;
    }

    /**
     * @return Collection<int, OrganizationMember>
     */
    public function getOrganizationMembers(): Collection
    {
        return $this->organizationMembers;
    }

    public function addOrganizationMember(OrganizationMember $organizationMember): static
    {
        if (!$this->organizationMembers->contains($organizationMember)) {
            $this->organizationMembers->add($organizationMember);
        }

        if ($organizationMember->getOrganization() !== $this) {
            $organizationMember->setOrganization($this);
        }

        return $this;
    }

    public function getDisplayName(): string
    {
        return $this->name ?? '';
    }
}
