<?php

namespace App\Geography\Entity;

use App\Geography\Repository\CommuneReferenceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommuneReferenceRepository::class)]
#[ORM\Table(name: 'commune_references')]
#[ORM\Index(columns: ['department_code'], name: 'idx_commune_department')]
#[ORM\Index(columns: ['region_code'], name: 'idx_commune_region')]
class CommuneReference
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 5, unique: true)]
    private ?string $inseeCode = null;

    #[ORM\Column(length: 150)]
    private ?string $name = null;

    #[ORM\Column(type: 'json')]
    private array $postalCodes = [];

    #[ORM\Column(length: 3)]
    private ?string $departmentCode = null;

    #[ORM\Column(length: 150)]
    private ?string $departmentName = null;

    #[ORM\Column(length: 3)]
    private ?string $regionCode = null;

    #[ORM\Column(length: 150)]
    private ?string $regionName = null;

    #[ORM\ManyToOne(targetEntity: Country::class, inversedBy: 'communes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Country $country = null;

    #[ORM\Column]
    private bool $active = true;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $sourceVersion = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInseeCode(): ?string
    {
        return $this->inseeCode;
    }

    public function setInseeCode(string $inseeCode): static
    {
        $this->inseeCode = strtoupper(trim($inseeCode));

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

    public function getPostalCodes(): array
    {
        return $this->postalCodes;
    }

    public function setPostalCodes(array $postalCodes): static
    {
        $this->postalCodes = array_values(array_unique(array_filter(
            array_map(
                static fn (string|int $postalCode): string => trim((string) $postalCode),
                $postalCodes
            ),
            static fn (string $postalCode): bool => $postalCode !== ''
        )));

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

    public function getDepartmentCode(): ?string
    {
        return $this->departmentCode;
    }

    public function setDepartmentCode(string $departmentCode): static
    {
        $this->departmentCode = $departmentCode;

        return $this;
    }

    public function getDepartmentName(): ?string
    {
        return $this->departmentName;
    }

    public function setDepartmentName(string $departmentName): static
    {
        $this->departmentName = $departmentName;

        return $this;
    }

    public function getRegionCode(): ?string
    {
        return $this->regionCode;
    }

    public function setRegionCode(string $regionCode): static
    {
        $this->regionCode = $regionCode;

        return $this;
    }

    public function getRegionName(): ?string
    {
        return $this->regionName;
    }

    public function setRegionName(string $regionName): static
    {
        $this->regionName = $regionName;

        return $this;
    }

    public function getCountry(): ?Country
    {
        return $this->country;
    }

    public function setCountry(?Country $country): static
    {
        if ($this->country === $country) {
            return $this;
        }

        $previousCountry = $this->country;
        $this->country = $country;

        if ($previousCountry !== null) {
            $previousCountry->removeCommune($this);
        }

        if ($country !== null) {
            $country->addCommune($this);
        }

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

    public function getSourceVersion(): ?string
    {
        return $this->sourceVersion;
    }

    public function setSourceVersion(?string $sourceVersion): static
    {
        $this->sourceVersion = $sourceVersion;

        return $this;
    }
}
