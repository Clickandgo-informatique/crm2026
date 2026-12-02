<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UuidTrait;
use App\Repository\ChecklistRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ChecklistRepository::class)]
#[ORM\Table(
    name: 'checklist',
    indexes: [
        new ORM\Index(
            name: 'idx_checklist_tenant_context',
            columns: ['tenant_id', 'context_type', 'context_id']
        ),
    ]
)]
#[ORM\HasLifecycleCallbacks]
class Checklist
{
    use TimestampableTrait;
    use UuidTrait;

    public const TYPE_CHECKBOX = 'checkbox';
    public const TYPE_ORDERED = 'ordered';
    public const TYPE_UNORDERED = 'unordered';

    public const STYLE_DEFAULT = 'default';
    public const STYLE_CIRCLE = 'circle';
    public const STYLE_CHECK = 'check';
    public const STYLE_ARROW = 'arrow';
    public const STYLE_DIAMOND = 'diamond';
    public const STYLE_DASH = 'dash';

    public const CONTEXT_KANBAN_CARD = 'kanban-card';
    public const CONTEXT_TASK = 'task';
    public const CONTEXT_ORGANIZATION = 'organization';
    public const CONTEXT_ESTABLISHMENT = 'establishment';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Tenant propriétaire de la checklist.
     */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Tenant $tenant = null;

    /**
     * Type de l'objet métier auquel la checklist est rattachée.
     */
    #[ORM\Column(name: 'context_type', length: 50)]
    #[Assert\NotBlank]
    #[Assert\Choice(choices: [
        self::CONTEXT_KANBAN_CARD,
        self::CONTEXT_TASK,
        self::CONTEXT_ORGANIZATION,
        self::CONTEXT_ESTABLISHMENT,
    ])]
    private string $contextType = self::CONTEXT_KANBAN_CARD;

    /**
     * Identifiant numérique de l'objet métier associé.
     *
     * Cette association polymorphique est vérifiée dans le service métier.
     * Elle ne constitue pas une véritable clé étrangère SQL.
     */
    #[ORM\Column(name: 'context_id')]
    #[Assert\NotNull]
    #[Assert\Positive]
    private ?int $contextId = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private string $title = '';

    /**
     * Structure d'affichage des éléments de la checklist.
     */
    #[ORM\Column(length: 20)]
    #[Assert\NotBlank]
    #[Assert\Choice(choices: [
        self::TYPE_CHECKBOX,
        self::TYPE_ORDERED,
        self::TYPE_UNORDERED,
    ])]
    private string $type = self::TYPE_CHECKBOX;

    /**
     * Style visuel des marqueurs de liste.
     */
    #[ORM\Column(length: 20)]
    #[Assert\NotBlank]
    #[Assert\Choice(choices: [
        self::STYLE_DEFAULT,
        self::STYLE_CIRCLE,
        self::STYLE_CHECK,
        self::STYLE_ARROW,
        self::STYLE_DIAMOND,
        self::STYLE_DASH,
    ])]
    private string $style = self::STYLE_DEFAULT;

    #[ORM\Column]
    #[Assert\PositiveOrZero]
    private int $position = 0;

    #[ORM\Column(options: ['default' => true])]
    private bool $isActive = true;

    /**
     * Éléments de la checklist, ordonnés par position.
     *
     * La suppression d'une checklist entraîne celle de ses éléments.
     */
    #[ORM\OneToMany(
        targetEntity: ChecklistItem::class,
        mappedBy: 'checklist',
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    #[ORM\OrderBy(['position' => 'ASC', 'id' => 'ASC'])]
    private Collection $items;

    public function __construct(Tenant $tenant)
    {
        $this->initializeUuid();
        $this->tenant = $tenant;
        $this->items = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTenant(): ?Tenant
    {
        return $this->tenant;
    }

    public function getContextType(): string
    {
        return $this->contextType;
    }

    public function setContextType(string $contextType): static
    {
        $this->contextType = $contextType;

        return $this;
    }

    public function getContextId(): ?int
    {
        return $this->contextId;
    }

    public function setContextId(int $contextId): static
    {
        $this->contextId = $contextId;

        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getStyle(): string
    {
        return $this->style;
    }

    public function setStyle(string $style): static
    {
        $this->style = $style;

        return $this;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * @return Collection<int, ChecklistItem>
     */
    public function getItems(): Collection
    {
        return $this->items;
    }

    public function addItem(ChecklistItem $item): static
    {
        if (!$this->items->contains($item)) {
            $this->items->add($item);
            $item->setChecklist($this);
        }

        return $this;
    }

    public function removeItem(ChecklistItem $item): static
    {
        if ($this->items->removeElement($item)) {
            if ($item->getChecklist() === $this) {
                $item->setChecklist(null);
            }
        }

        return $this;
    }
}