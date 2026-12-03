<?php

namespace App\Geography\Entity;

use App\Geography\Repository\AdministrativeDivisionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdministrativeDivisionRepository::class)]
#[ORM\Table(
    name: 'administrative_divisions',
    indexes: [
        new ORM\Index(name: 'idx_admin_division_country_level', columns: ['country_id', 'level']),
        new ORM\Index(name: 'idx_admin_division_code', columns: ['code']),
    ],
    uniqueConstraints: [
        new ORM\UniqueConstraint(
            name: 'uniq_admin_division_source_external',
            columns: ['source', 'external_id']
        ),
    ]
)]
class AdministrativeDivision
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Country::class, inversedBy: 'administrativeDivisions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Country $country = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'children')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?self $parent = null;

    /**
     * @var Collection<int, AdministrativeDivision>
     */
    #[ORM\OneToMany(mappedBy: 'parent', targetEntity: self::class)]
    private Collection $children;

    /**
     * @var Collection<int, PlaceReference>
     */
    #[ORM\OneToMany(mappedBy: 'administrativeDivision', targetEntity: PlaceReference::class)]
    private Collection $places;

    #[ORM\Column(length: 150)]
    private ?string $name = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $nativeName = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $code = null;

    #[ORM\Column]
    private int $level = 1;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $type = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $source = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $externalId = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $sourceVersion = null;

    #[ORM\Column]
    private bool $active = true;

    public function __construct()
    {
        $this->children = new ArrayCollection();
        $this->places = new ArrayCollection();
    }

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

        if ($this->parent !== null && $this->parent->getCountry() !== $country) {
            throw new \InvalidArgumentException(
                'La subdivision parente doit appartenir au même pays.'
            );
        }

        foreach ($this->children as $child) {
            if ($child->getCountry() !== $country) {
                throw new \InvalidArgumentException(
                    'Toutes les subdivisions enfants doivent appartenir au même pays.'
                );
            }
        }

        foreach ($this->places as $place) {
            if ($place->getCountry() !== $country) {
                throw new \InvalidArgumentException(
                    'Toutes les localités rattachées doivent appartenir au même pays.'
                );
            }
        }

        $previousCountry = $this->country;
        $this->country = $country;

        if ($previousCountry !== null) {
            $previousCountry->removeAdministrativeDivision($this);
        }

        $country->addAdministrativeDivision($this);

        return $this;
    }

    public function getParent(): ?self
    {
        return $this->parent;
    }

    public function setParent(?self $parent): static
    {
        if ($this->parent === $parent) {
            return $this;
        }

        if ($parent === $this) {
            throw new \InvalidArgumentException(
                'Une subdivision ne peut pas être son propre parent.'
            );
        }

        if ($parent !== null) {
            if ($this->country === null || $parent->getCountry() !== $this->country) {
                throw new \InvalidArgumentException(
                    'La subdivision parente doit appartenir au même pays.'
                );
            }

            $ancestor = $parent;

            while ($ancestor !== null) {
                if ($ancestor === $this) {
                    throw new \InvalidArgumentException(
                        'Cette relation créerait un cycle dans la hiérarchie administrative.'
                    );
                }

                $ancestor = $ancestor->getParent();
            }
        }

        $previousParent = $this->parent;
        $this->parent = $parent;

        if ($previousParent !== null) {
            $previousParent->removeChild($this);
        }

        if ($parent !== null) {
            $parent->addChild($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, AdministrativeDivision>
     */
    public function getChildren(): Collection
    {
        return $this->children;
    }

    public function addChild(self $child): static
    {
        if (!$this->children->contains($child)) {
            $child->setParent($this);
        }

        return $this;
    }

    public function removeChild(self $child): static
    {
        if ($this->children->contains($child)) {
            $child->setParent(null);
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
            $place->setAdministrativeDivision($this);
        }

        return $this;
    }

    public function removePlace(PlaceReference $place): static
    {
        if ($this->places->contains($place)) {
            $place->setAdministrativeDivision(null);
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

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): static
    {
        $this->code = $code !== null ? trim($code) : null;

        return $this;
    }

    public function getLevel(): int
    {
        return $this->level;
    }

    public function setLevel(int $level): static
    {
        if ($level < 1) {
            throw new \InvalidArgumentException(
                'Le niveau administratif doit être supérieur ou égal à 1.'
            );
        }

        $this->level = $level;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type !== null ? trim($type) : null;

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
}
