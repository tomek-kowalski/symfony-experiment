<?php

namespace App\Entity;

use App\Repository\MicroPostRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MicroPostRepository::class)]
class MicroPost
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private $id;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Title cannot be empty')]
    #[Assert\Length(
        min: 5,
        max: 255,
        minMessage: 'Title is too short. Minimum {{ limit }} characters.',
        maxMessage: 'Title is too long. Maximum {{ limit }} characters.'
    )]
    private $title;

    #[ORM\Column(length: 500)]
    #[Assert\NotBlank(message: 'Text cannot be empty')]
    #[Assert\Length(
        min: 5,
        max: 500,
        minMessage: 'Text is too short. Minimum {{ limit }} characters.',
        maxMessage: 'Text is too long. Maximum {{ limit }} characters.'
    )]
    private $text;

    #[ORM\Column]
    private ?\DateTime $created = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(string $text): static
    {
        $this->text = $text;

        return $this;
    }

    public function getCreated(): ?\DateTime
    {
        return $this->created;
    }

    public function setCreated(\DateTime $created): static
    {
        $this->created = $created;

        return $this;
    }
}
