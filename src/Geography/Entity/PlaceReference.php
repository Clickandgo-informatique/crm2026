<?php

namespace App\Geography\Entity;

use App\Geography\Repository\PlaceReferenceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlaceReferenceRepository::class)]
#[ORM\Table(
    name: 'place_references',
    indexes: [
        new ORM\Index(name: 'idx_place_country_name', columns: ['country_id', 'name']),
        new ORM\Index(name: 'idx_place_country_local_code', columns: ['country_id', 'local_code']),
    ],
    uniqueConstraints: [
        new ORM\UniqueConstraint(
            name: 'uniq_place_source_external',
            columns: ['source', 'external_id']
        ),
    ]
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

    #[ORM\ManyToOne(targetEntity: AdministrativeDivision::class, inversedBy: 'places')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?AdministrativeDivision $administrativeDivision = null;

    #[ORM\Column(length: 150)]
    private ?string $name = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $nativeName = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $asciiName = null;

    #[ORM\Column(type: 'json')]
    private array $alternateNames = [];

    #[ORM\Column(type: 'json')]
    private array $postalCodes = [];

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $latitude = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $longitude = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $localCode = null;

    #[ORM\Column(length: 50)]
    private string $featureType = 'locality';

    #[ORM\Column(length: 50, nullable: true)]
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

    public function setCountry(Country $country): static
    {
        if ($this->country === $country) {
            return $this;
        }

        if (
            $this->administrativeDivision !== null
            && $this->administrativeDivision->getCountry() !== $country
        ) {
            throw new \InvalidArgumentException(
                'La localité et sa subdivision administrative doivent appartenir au même pays.'
            );
        }

        $previousCountry = $this->country;
        $this->country = $country;

        if ($previousCountry !== null) {
            $previousCountry->removePlace($this);
        }

        $country->addPlace($this);

        return $this;
    }

    public function getAdministrativeDivision(): ?AdministrativeDivision
    {
        return $this->administrativeDivision;
    }

    public function setAdministrativeDivision(?AdministrativeDivision $administrativeDivision): static
    {
        if ($this->administrativeDivision === $administrativeDivision) {
            return $this;
        }

        if (
            $administrativeDivision !== null
            && (
                $this->country === null
                || $administrativeDivision->getCountry() !== $this->country
            )
        ) {
            throw new \InvalidArgumentException(
                'La subdivision administrative doit appartenir au même pays que la localité.'
            );
        }

        $previousDivision = $this->administrativeDivision;
        $this->administrativeDivision = $administrativeDivision;

        if ($previousDivision !== null) {
            $previousDivision->removePlace($this);
        }

        if ($administrativeDivision !== null) {
            $administrativeDivision->addPlace($this);
        }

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

    public function getNativeName(): ?string
    {
        return $this->nativeName;
    }

    public function setNativeName(?string $nativeName): static
    {
        $this->nativeName = $nativeName !== null ? trim($nativeName) : null;

        return $this;
    }

    public function getAsciiName(): ?string
    {
        return $this->asciiName;
    }

    public function setAsciiName(?string $asciiName): static
    {
        $this->asciiName = $asciiName !== null ? trim($asciiName) : null;

        return $this;
    }

    /**
     * @return string[]
     */
    public function getAlternateNames(): array
    {
        return $this->alternateNames;
    }

    /**
     * @param array<int, string|int> $alternateNames
     */
    public function setAlternateNames(array $alternateNames): static
    {
        $this->alternateNames = $this->normalizeStringList($alternateNames);

        return $this;
    }

    public function addAlternateName(string $name): static
    {
        $name = trim($name);

        if ($name !== '' && !in_array($name, $this->alternateNames, true)) {
            $this->alternateNames[] = $name;
        }

        return $this;
    }

    public function removeAlternateName(string $name): static
    {
        $name = trim($name);

        $this->alternateNames = array_values(array_filter(
            $this->alternateNames,
            static fn (string $value): bool => $value !== $name
        ));

        return $this;
    }

    /**
     * @return string[]
     */
    public function getPostalCodes(): array
    {
        return $this->postalCodes;
    }

    /**
     * @param array<int, string|int> $postalCodes
     */
    public function setPostalCodes(array $postalCodes): static
    {
        $this->postalCodes = $this->normalizeStringList($postalCodes);

        return $this;
    }

    public function addPostalCode(string|int $postalCode): static
    {
        $postalCode = trim((string) $postalCode);

        if ($postalCode !== '' && !in_array($postalCode, $this->postalCodes, true)) {
            $this->postalCodes[] = $postalCode;
        }

        return $this;
    }

    public function removePostalCode(string|int $postalCode): static
    {
        $postalCode = trim((string) $postalCode);

        $this->postalCodes = array_values(array_filter(
            $this->postalCodes,
            static fn (string $value): bool => $value !== $postalCode
        ));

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
        $this->localCode = $localCode !== null ? trim($localCode) : null;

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
                'Le type de localité ne peut pas être vide.'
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
        $this->externalId = $externalId !== null ? trim($externalId) : null;

        return $this;
    }

    public function getSourceVersion(): ?string
    {
        return $this->sourceVersion;
    }

    public function setSourceVersion(?string $sourceVersion): static
    {
        $this->sourceVersion = $sourceVersion !== null ? trim($sourceVersion) : null;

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

    /**
     * @param array<int, string|int> $values
     * @return string[]
     */
    private function normalizeStringList(array $values): array
    {
        $normalized = [];

        foreach ($values as $value) {
            if (!is_string($value) && !is_int($value)) {
                continue;
            }

            $value = trim((string) $value);

            if ($value !== '' && !in_array($value, $normalized, true)) {
                $normalized[] = $value;
            }
        }

        return $normalized;
    }
}
