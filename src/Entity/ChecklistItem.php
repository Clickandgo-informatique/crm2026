<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UuidTrait;
use App\Repository\ChecklistItemRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ChecklistItemRepository::class)]
#[ORM\Table(
    name: 'checklist_item',
    indexes: [
        new ORM\Index(
            name: 'idx_checklist_item_checklist_position',
            columns: ['checklist_id', 'position']
        ),
    ]
)]
#[ORM\HasLifecycleCallbacks]
class ChecklistItem
{
    use TimestampableTrait;
    use UuidTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Checklist propriétaire de cet élément.
     */
    #[ORM\ManyToOne(inversedBy: 'items')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Checklist $checklist = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 1000)]
    private string $content = '';

    #[ORM\Column]
    #[Assert\PositiveOrZero]
    private int $position = 0;

    #[ORM\Column(options: ['default' => false])]
    private bool $isCompleted = false;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $completedAt = null;

    public function __construct(Checklist $checklist)
    {
        $this->initializeUuid();
        $this->checklist = $checklist;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getChecklist(): ?Checklist
    {
        return $this->checklist;
    }

    /**
     * Le paramètre nullable permet de synchroniser les deux côtés
     * de la relation lors du retrait d'un élément de la collection.
     */
    public function setChecklist(?Checklist $checklist): static
    {
        $this->checklist = $checklist;

        return $this;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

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

    public function isCompleted(): bool
    {
        return $this->isCompleted;
    }

    /**
     * Met à jour automatiquement la date de complétion.
     */
    public function setIsCompleted(bool $isCompleted): static
    {
        $this->isCompleted = $isCompleted;
        $this->completedAt = $isCompleted ? new \DateTimeImmutable() : null;

        return $this;
    }

    public function getCompletedAt(): ?\DateTimeImmutable
    {
        return $this->completedAt;
    }
}