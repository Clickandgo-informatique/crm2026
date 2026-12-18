<?php

declare(strict_types=1);

namespace App\Admin\Geography\Entity;

use App\Admin\Geography\Repository\PlaceReferenceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlaceReferenceRepository::class)]
#[ORM\Table(name: 'admin_place_references')]
#[ORM\Index(
    name: 'idx_place_country_name',
    columns: ['country_id', 'name']
)]
#[ORM\Index(
    name: 'idx_place_country_local_code',
    columns: ['country_id', 'local_code']
)]
#[ORM\UniqueConstraint(
    name: 'uniq_place_source_external',
    columns: ['source', 'external_id']
)]
class PlaceReference
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Country::class, inversedBy: 'places')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Country $country = null;

    #[ORM\ManyToOne(
        targetEntity: AdministrativeDivision::class,
        inversedBy: 'places'
    )]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?AdministrativeDivision $administrativeDivision = null;

    #[ORM\Column(length: 150)]
    private string $name = '';

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $nativeName = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $asciiName = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $alternateNames = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $postalCodes = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $latitude = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $longitude = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $localCode = null;

    #[ORM\Column(length: 50)]
    private string $featureType = 'locality';

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $source = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $externalId = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $sourceVersion = null;

    #[ORM\Column]
    private bool $active = true;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCountry(): ?Country
    {
        return $this->country;
    }

    public function setCountry(?Country $country): static
    {
        if ($this->administrativeDivision !== null
            && $this->administrativeDivision->getCountry() !== $country
        ) {
            throw new \LogicException(
                'Le lieu et sa division administrative doivent appartenir au même pays.'
            );
        }

        if ($this->country === $country) {
            return $this;
        }

        $previousCountry = $this->country;
        $this->country = $country;

        if ($previousCountry !== null) {
            $previousCountry->getPlaces()->removeElement($this);
        }

        if ($country !== null && !$country->getPlaces()->contains($this)) {
            $country->getPlaces()->add($this);
        }

        return $this;
    }

    public function getAdministrativeDivision(): ?AdministrativeDivision
    {
        return $this->administrativeDivision;
    }

    public function setAdministrativeDivision(
        ?AdministrativeDivision $administrativeDivision
    ): static {
        if ($administrativeDivision !== null
            && $administrativeDivision->getCountry() !== $this->country
        ) {
            throw new \LogicException(
                'Le lieu et sa division administrative doivent appartenir au même pays.'
            );
        }

        if ($this->administrativeDivision === $administrativeDivision) {
            return $this;
        }

        $previousDivision = $this->administrativeDivision;
        $this->administrativeDivision = $administrativeDivision;

        if ($previousDivision !== null) {
            $previousDivision->getPlaces()->removeElement($this);
        }

        if (
            $administrativeDivision !== null
            && !$administrativeDivision->getPlaces()->contains($this)
        ) {
            $administrativeDivision->getPlaces()->add($this);
        }

        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = trim($name);

        return $this;
    }

    public function getNativeName(): ?string
    {
        return $this->nativeName;
    }

    public function setNativeName(?string $nativeName): static
    {
        $this->nativeName = $nativeName !== null
            ? trim($nativeName)
            : null;

        return $this;
    }

    public function getAsciiName(): ?string
    {
        return $this->asciiName;
    }

    public function setAsciiName(?string $asciiName): static
    {
        $this->asciiName = $asciiName !== null
            ? trim($asciiName)
            : null;

        return $this;
    }

    public function getAlternateNames(): ?array
    {
        return $this->alternateNames;
    }

    public function setAlternateNames(?array $alternateNames): static
    {
        $this->alternateNames = $alternateNames !== null
            ? array_values(array_unique(array_filter(
                array_map(
                    static fn (mixed $name): string => trim((string) $name),
                    $alternateNames
                ),
                static fn (string $name): bool => $name !== ''
            )))
            : null;

        return $this;
    }

    public function getPostalCodes(): ?array
    {
        return $this->postalCodes;
    }

    public function setPostalCodes(?array $postalCodes): static
    {
        $this->postalCodes = $postalCodes !== null
            ? array_values(array_unique(array_filter(
                array_map(
                    static fn (mixed $postalCode): string => trim((string) $postalCode),
                    $postalCodes
                ),
                static fn (string $postalCode): bool => $postalCode !== ''
            )))
            : null;

        return $this;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function setLatitude(?float $latitude): static
    {
        if ($latitude !== null && ($latitude < -90 || $latitude > 90)) {
            throw new \InvalidArgumentException(
                'La latitude doit être comprise entre -90 et 90.'
            );
        }

        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function setLongitude(?float $longitude): static
    {
        if ($longitude !== null && ($longitude < -180 || $longitude > 180)) {
            throw new \InvalidArgumentException(
                'La longitude doit être comprise entre -180 et 180.'
            );
        }

        $this->longitude = $longitude;

        return $this;
    }

    public function getLocalCode(): ?string
    {
        return $this->localCode;
    }

    public function setLocalCode(?string $localCode): static
    {
        $this->localCode = $localCode !== null
            ? trim($localCode)
            : null;

        return $this;
    }

    public function getFeatureType(): string
    {
        return $this->featureType;
    }

    public function setFeatureType(string $featureType): static
    {
        $featureType = trim($featureType);

        if ($featureType === '') {
            throw new \InvalidArgumentException(
                'Le type de lieu ne peut pas être vide.'
            );
        }

        $this->featureType = $featureType;

        return $this;
    }

    public function getSource(): ?string
    {
        return $this->source;
    }

    public function setSource(?string $source): static
    {
        $this->source = $source !== null ? trim($source) : null;

        return $this;
    }

    public function getExternalId(): ?string
    {
        return $this->externalId;
    }

    public function setExternalId(?string $externalId): static
    {
        $this->externalId = $externalId !== null
            ? trim($externalId)
            : null;

        return $this;
    }

    public function getSourceVersion(): ?string
    {
        return $this->sourceVersion;
    }

    public function setSourceVersion(?string $sourceVersion): static
    {
        $this->sourceVersion = $sourceVersion !== null
            ? trim($sourceVersion)
            : null;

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
}
