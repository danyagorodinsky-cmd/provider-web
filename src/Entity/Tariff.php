<?php

namespace App\Entity;

use App\Repository\TariffRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TariffRepository::class)]
class Tariff
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Назва тарифу обовʼязкова')]
    #[Assert\Length(min: 2, max: 150)]
    private ?string $name = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Вкажіть швидкість')]
    #[Assert\Range(min: 10, max: 10000, notInRangeMessage: 'Швидкість має бути від {{ min }} до {{ max }} Мбіт/с')]
    private ?int $speedMbps = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Вкажіть ціну')]
    #[Assert\Positive(message: 'Ціна має бути більшою за 0')]
    private ?int $price = null;

    #[ORM\Column]
    private bool $hasTv = false;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'tariffs')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Оберіть категорію')]
    private ?Category $category = null;

    public function __toString(): string
    {
        return $this->name ?? 'Новий тариф';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getSpeedMbps(): ?int
    {
        return $this->speedMbps;
    }

    public function setSpeedMbps(int $speedMbps): static
    {
        $this->speedMbps = $speedMbps;
        return $this;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function setPrice(int $price): static
    {
        $this->price = $price;
        return $this;
    }

    public function isHasTv(): bool
    {
        return $this->hasTv;
    }

    public function setHasTv(bool $hasTv): static
    {
        $this->hasTv = $hasTv;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;
        return $this;
    }
}