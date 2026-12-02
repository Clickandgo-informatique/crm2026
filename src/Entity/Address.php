<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Entity\Enum\AddressUsageType;
use App\Repository\AddressRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: AddressRepository::class)]
#[ORM\Table(
    name: 'addresses',
    indexes: [
        new ORM\Index(
            name: 'idx_address_postal_city',
            columns: ['postal_code', 'city']
        ),
        new ORM\Index(
            name: 'idx_address_coordinates',
            columns: ['latitude', 'longitude']
        ),
    ]
)]
#[ORM\HasLifecycleCallbacks]
class Address
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Tenant propriétaire de l'adresse.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Tenant $tenant = null;

    // Une adresse appartient à une seule organisation,
    // un seul établissement ou un seul collaborateur.
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Organization $organization = null;

    #[ORM\ManyToOne(inversedBy:'addresses')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Establishment $establishment = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?StaffMember $staffMember = null;

    // Collection des usages associés à cette adresse.
    // Les usages sont conservés lorsqu'ils deviennent inactifs.
    /**
     * @var Collection<int, AddressUsage>
     */
    #[ORM\OneToMany(
        mappedBy: 'address',
        targetEntity: AddressUsage::class,
        cascade: ['persist']
    )]
    private Collection $usages;

    // Libellé libre permettant d'identifier l'adresse.
    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $label = null;

    // Adresse principale : numéro et voie.
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $street = null;

    // Complément d'adresse : bâtiment, étage, appartement, etc.
    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    private ?string $additionalAddress = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Length(max: 20)]
    private ?string $postalCode = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private ?string $city = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    private string $country = 'France';

    // Coordonnées géographiques.
    // Doctrine retourne les valeurs DECIMAL sous forme de chaînes.
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 7, nullable: true)]
    #[Assert\Range(min: -90, max: 90)]
    private ?string $latitude = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 7, nullable: true)]
    #[Assert\Range(min: -180, max: 180)]
    private ?string $longitude = null;

    // Service ayant fourni les coordonnées géographiques.
    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $geocodingProvider = null;

    // Date de la dernière géolocalisation.
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $geocodedAt = null;

    // Indique si l'adresse est actuellement utilisable.
    // Les usages disposent de leur propre état actif/inactif.
    #[ORM\Column(options: ['default' => true])]
    private bool $active = true;

    public function __construct()
    {
        $this->usages = new ArrayCollection();
    }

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

    /**
     * Retourne tous les usages associés à l'adresse.
     *
     * @return Collection<int, AddressUsage>
     */
    public function getUsages(): Collection
    {
        return $this->usages;
    }

    /**
     * Ajoute un usage à l'adresse.
     */
    public function addUsage(AddressUsage $usage): static
    {
        if (!$this->usages->contains($usage)) {
            // Évite de créer deux usages identiques pour une même adresse.
            foreach ($this->usages as $existingUsage) {
                if ($existingUsage->getType() === $usage->getType()) {
                    throw new \InvalidArgumentException(
                        'Cet usage existe déjà pour cette adresse.'
                    );
                }
            }

            $this->usages->add($usage);
            $usage->setAddress($this);
        }

        return $this;
    }

    /**
     * Recherche un usage par son type.
     */
    public function getUsage(AddressUsageType $type): ?AddressUsage
    {
        foreach ($this->usages as $usage) {
            if ($usage->getType() === $type) {
                return $usage;
            }
        }

        return null;
    }

    /**
     * Vérifie si un usage est actif pour cette adresse.
     */
    public function hasActiveUsage(AddressUsageType $type): bool
    {
        $usage = $this->getUsage($type);

        return $usage !== null && $usage->isActive();
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(?string $street): static
    {
        $this->street = $street;

        return $this;
    }

    public function getAdditionalAddress(): ?string
    {
        return $this->additionalAddress;
    }

    public function setAdditionalAddress(?string $additionalAddress): static
    {
        $this->additionalAddress = $additionalAddress;

        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(?string $postalCode): static
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function getLatitude(): ?string
    {
        return $this->latitude;
    }

    public function setLatitude(string|float|null $latitude): static
    {
        $this->latitude = $latitude !== null
            ? (string) $latitude
            : null;

        return $this;
    }

    public function getLongitude(): ?string
    {
        return $this->longitude;
    }

    public function setLongitude(string|float|null $longitude): static
    {
        $this->longitude = $longitude !== null
            ? (string) $longitude
            : null;

        return $this;
    }

    public function getGeocodingProvider(): ?string
    {
        return $this->geocodingProvider;
    }

    public function setGeocodingProvider(?string $geocodingProvider): static
    {
        $this->geocodingProvider = $geocodingProvider;

        return $this;
    }

    public function getGeocodedAt(): ?\DateTimeImmutable
    {
        return $this->geocodedAt;
    }

    public function setGeocodedAt(?\DateTimeImmutable $geocodedAt): static
    {
        $this->geocodedAt = $geocodedAt;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): static
    {
        $this->active = $active;

        // Une adresse inactive ne doit plus avoir d'usages actifs.
        if (!$active) {
            foreach ($this->usages as $usage) {
                $usage->setActive(false);
            }
        }

        return $this;
    }

    /**
     * Vérifie que l'adresse possède exactement un propriétaire
     * et que celui-ci appartient au même tenant.
     */
    #[Assert\Callback]
    public function validateOwner(ExecutionContextInterface $context): void
    {
        $owners = array_filter([
            $this->organization,
            $this->establishment,
            $this->staffMember,
        ]);

        if (count($owners) !== 1) {
            $context->buildViolation(
                'Une adresse doit être associée à un seul propriétaire.'
            )
                ->atPath('organization')
                ->addViolation();

            return;
        }

        if ($this->tenant === null) {
            $context->buildViolation(
                'Une adresse doit être associée à un tenant.'
            )
                ->atPath('tenant')
                ->addViolation();

            return;
        }

        if (
            $this->organization !== null
            && $this->organization->getTenant() !== $this->tenant
        ) {
            $context->buildViolation(
                'L’organisation doit appartenir au même tenant que l’adresse.'
            )
                ->atPath('organization')
                ->addViolation();
        }

        if (
            $this->establishment !== null
            && $this->establishment->getOrganization()->getTenant() !== $this->tenant
        ) {
            $context->buildViolation(
                'L’établissement doit appartenir au même tenant que l’adresse.'
            )
                ->atPath('establishment')
                ->addViolation();
        }

        if (
            $this->staffMember !== null
            && $this->staffMember->getTenant() !== $this->tenant
        ) {
            $context->buildViolation(
                'Le collaborateur doit appartenir au même tenant que l’adresse.'
            )
                ->atPath('staffMember')
                ->addViolation();
        }
    }
}
