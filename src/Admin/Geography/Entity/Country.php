<?php

declare(strict_types=1);

namespace App\Admin\Geography\Entity;

use App\Admin\Geography\Repository\CountryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CountryRepository::class)]
#[ORM\Table(name: 'admin_countries')]
class Country
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 2, unique: true)]
    private ?string $isoCode2 = null;

    #[ORM\Column(length: 3, unique: true)]
    private ?string $isoCode3 = null;

    #[ORM\Column(length: 3, unique: true)]
    private ?string $numericCode = null;

    #[ORM\Column(length: 150)]
    private string $name = '';

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $nativeName = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $flag = null;

    #[ORM\Column]
    private bool $enabled = true;

    #[ORM\Column]
    private int $sortOrder = 0;

    /**
     * @var Collection<int, TimeZone>
     */
    #[ORM\ManyToMany(targetEntity: TimeZone::class, mappedBy: 'countries')]
    private Collection $timeZones;

    /**
     * @var Collection<int, PlaceReference>
     */
    #[ORM\OneToMany(
        mappedBy: 'country',
        targetEntity: PlaceReference::class,
        cascade: ['persist']
    )]
    private Collection $places;

    /**
     * @var Collection<int, AdministrativeDivision>
     */
    #[ORM\OneToMany(
        mappedBy: 'country',
        targetEntity: AdministrativeDivision::class,
        cascade: ['persist']
    )]
    private Collection $administrativeDivisions;

    public function __construct()
    {
        $this->timeZones = new ArrayCollection();
        $this->places = new ArrayCollection();
        $this->administrativeDivisions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIsoCode2(): ?string
    {
        return $this->isoCode2;
    }

    public function setIsoCode2(?string $isoCode2): static
    {
        $this->isoCode2 = $isoCode2 !== null
            ? strtoupper(trim($isoCode2))
            : null;

        return $this;
    }

    public function getIsoCode3(): ?string
    {
        return $this->isoCode3;
    }

    public function setIsoCode3(?string $isoCode3): static
    {
        $this->isoCode3 = $isoCode3 !== null
            ? strtoupper(trim($isoCode3))
            : null;

        return $this;
    }

    public function getNumericCode(): ?string
    {
        return $this->numericCode;
    }

    public function setNumericCode(?string $numericCode): static
    {
        $numericCode = $numericCode !== null
            ? trim($numericCode)
            : null;

        $this->numericCode = $numericCode !== null && $numericCode !== ''
            ? str_pad($numericCode, 3, '0', STR_PAD_LEFT)
            : null;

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

    public function getFlag(): ?string
    {
        return $this->flag;
    }

    public function setFlag(?string $flag): static
    {
        $this->flag = $flag;

        return $this;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function setEnabled(bool $enabled): static
    {
        $this->enabled = $enabled;

        return $this;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function setSortOrder(int $sortOrder): static
    {
        $this->sortOrder = $sortOrder;

        return $this;
    }

    /**
     * @return Collection<int, TimeZone>
     */
    public function getTimeZones(): Collection
    {
        return $this->timeZones;
    }

    public function addTimeZone(TimeZone $timeZone): static
    {
        if (!$this->timeZones->contains($timeZone)) {
            $this->timeZones->add($timeZone);
            $timeZone->addCountry($this);
        }

        return $this;
    }

    public function removeTimeZone(TimeZone $timeZone): static
    {
        if ($this->timeZones->removeElement($timeZone)) {
            $timeZone->removeCountry($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, PlaceReference>
     */
    public function getPlaces(): Collection
    {
        return $this->places;
    }

    public function addPlace(PlaceReference $place): static
    {
        if (!$this->places->contains($place)) {
            $place->setCountry($this);
        }

        return $this;
    }

    public function removePlace(PlaceReference $place): static
    {
        if ($this->places->removeElement($place)) {
            $place->setCountry(null);
        }

        return $this;
    }

    /**
     * @return Collection<int, AdministrativeDivision>
     */
    public function getAdministrativeDivisions(): Collection
    {
        return $this->administrativeDivisions;
    }

    public function addAdministrativeDivision(
        AdministrativeDivision $administrativeDivision
    ): static {
        if (!$this->administrativeDivisions->contains($administrativeDivision)) {
            $administrativeDivision->setCountry($this);
        }

        return $this;
    }

    public function removeAdministrativeDivision(
        AdministrativeDivision $administrativeDivision
    ): static {
        if ($this->administrativeDivisions->removeElement($administrativeDivision)) {
            $administrativeDivision->setCountry(null);
        }

        return $this;
    }
}
