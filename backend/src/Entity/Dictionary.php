<?php

declare(strict_types=1);

namespace App\Entity;

use App\Infrastructure\Doctrine\Repository\DictionaryRepository;
use Doctrine\ORM\Mapping as ORM;
use JMS\Serializer\Annotation as Serializer;

#[ORM\Entity(repositoryClass: DictionaryRepository::class)]
#[ORM\Table(name: 'dictionary')]
#[ORM\UniqueConstraint(name: 'uniq_dictionary_type_key', columns: ['type', 'key'])]
#[ORM\Index(name: 'idx_dictionary_type_deleted', columns: ['type', 'deleted'])]
class Dictionary
{

    const EMPLOYEE_STATUS = 'employee_status';
    const EMPLOYEE_STATUS_NEW = 'new';
    const EMPLOYEE_STATUS_ACTIVE = 'active';
    const EMPLOYEE_STATUS_NOT_ACTIVE = 'not_active';


    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    #[Serializer\Groups(['Default', 'Limited', 'Settlement', 'Dictionary360', 'Min'])]
    private ?int $id = null;

    #[ORM\Column(name: '`type`', type: 'string', length: 100)]
    #[Serializer\Groups(['Default', 'Limited', 'Settlement', 'Dictionary360', 'Filter', 'OfwcaIdd360'])]
    private string $type;

    #[ORM\Column(name: '`key`', type: 'string', length: 100)]
    #[Serializer\Groups(['Default', 'Limited', 'Settlement', 'Partner360', 'Dictionary360', 'Min', 'Filter', 'OfwcaIdd360'])]
    private string $key;

    #[ORM\Column(type: 'string', length: 255)]
    #[Serializer\Groups(['Default', 'Limited', 'Settlement', 'Partner360', 'Dictionary360', 'Min', 'Filter', 'OfwcaIdd360'])]
    private string $name;

    #[ORM\Column(type: 'string', length: 32, nullable: true)]
    #[Serializer\Groups(['Default', 'Limited', 'Settlement', 'Dictionary360', 'Min', 'Filter', 'OfwcaIdd360'])]
    private ?string $color = null;

    #[ORM\Column(name: '`order`', type: 'integer', nullable: true)]
    #[Serializer\Groups(['Default', 'Limited', 'Settlement', 'Dictionary360'])]
    private ?int $order = null;

    #[ORM\Column(type: 'string', length: 64, nullable: true)]
    #[Serializer\Groups(['Default', 'Limited', 'Min'])]
    private ?string $valueType = null;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    #[Serializer\Groups(['Default', 'Limited'])]
    private bool $deleted = false;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    #[Serializer\Groups(['Default', 'Limited'])]
    private bool $secured = false;

    #[ORM\Column(type: 'string', length: 2000, nullable: true)]
    #[Serializer\Groups(['Default', 'Limited', 'Filter'])]
    private ?string $note = null;

    public function __construct(
        string $type,
        string $key,
        string $name,
        ?int $order = null,
        ?string $color = null,
        ?string $valueType = null,
        bool $secured = false,
        ?string $note = null,
    ) {
        $this->type = $type;
        $this->key = $key;
        $this->name = $name;
        $this->order = $order;
        $this->color = $color;
        $this->valueType = $valueType;
        $this->secured = $secured;
        $this->note = $note;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): void
    {
        $this->color = $color;
    }

    public function getOrder(): ?int
    {
        return $this->order;
    }

    public function setOrder(?int $order): void
    {
        $this->order = $order;
    }

    public function getValueType(): ?string
    {
        return $this->valueType;
    }

    public function setValueType(?string $valueType): void
    {
        $this->valueType = $valueType;
    }

    public function isDeleted(): bool
    {
        return $this->deleted;
    }

    public function setDeleted(bool $deleted): void
    {
        $this->deleted = $deleted;
    }

    public function markAsDeleted(): void
    {
        $this->deleted = true;
    }

    public function isSecured(): bool
    {
        return $this->secured;
    }

    public function setSecured(bool $secured): void
    {
        $this->secured = $secured;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): void
    {
        $this->note = $note;
    }

    public function __toString(): string
    {
        return sprintf('Dictionary(id=%d, type=%s, key=%s, name=%s)', (int) $this->id, $this->type, $this->key, $this->name);
    }
}
