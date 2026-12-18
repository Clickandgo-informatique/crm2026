<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\KanbanColumnRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity(repositoryClass: KanbanColumnRepository::class)]
#[ORM\Table(name: 'admin_kanban_column')]
#[ORM\HasLifecycleCallbacks]
class KanbanColumn
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'uuid', unique: true)]
    private ?Uuid $uuid = null;

    #[ORM\ManyToOne(inversedBy: 'columns')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?KanbanBoard $board = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column]
    private int $position = 0;

    /**
     * @var Collection<int, KanbanCard>
     */
    #[ORM\OneToMany(
        mappedBy: 'column',
        targetEntity: KanbanCard::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $cards;

    public function __construct()
    {
        $this->uuid = Uuid::v7();
        $this->cards = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUuid(): ?Uuid
    {
        return $this->uuid;
    }

    public function getBoard(): ?KanbanBoard
    {
        return $this->board;
    }

    public function setBoard(?KanbanBoard $board): static
    {
        $this->board = $board;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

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

    /**
     * @return Collection<int, KanbanCard>
     */
    public function getCards(): Collection
    {
        return $this->cards;
    }

    public function addCard(KanbanCard $card): static
    {
        if (!$this->cards->contains($card)) {
            $this->cards->add($card);
            $card->setColumn($this);
        }

        return $this;
    }

    public function removeCard(KanbanCard $card): static
    {
        if ($this->cards->removeElement($card)) {
            if ($card->getColumn() === $this) {
                $card->setColumn(null);
            }
        }

        return $this;
    }
}
