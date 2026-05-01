<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\BookRepository;
use Symfony\Component\Uid\Ulid;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BookRepository::class)]
final class Book
{

    #[ORM\Id]
    #[ORM\Column(type: 'ulid')]
    public readonly Ulid $id;

    #[ORM\Column(length: 255)]
    private string $author ;

    #[ORM\Column(length: 255)]
    private string $title ;

    #[ORM\Column(type: 'text')]
    private string $description;

    #[ORM\Column(length: 255)]
    private string $coverUrl ;


    public function __construct(
        string $author ='Unknown',
        string $title = '',
        string $description = 'no description available',
        string $coverUrl = 'https://via.placeholder.com/150'
    )
    {
        $this->id =  new Ulid();
        $this->author = $author;
        $this->title = $title;
        $this->description = $description;
        $this->coverUrl = $coverUrl;
    }

    public function getId(): ?Ulid
    {
        return $this->id;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(string $author): static
    {
        $this->author = $author;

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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCoverUrl(): ?string
    {
        return $this->coverUrl;
    }

    public function setCoverUrl(string $coverUrl): Book
    {
        $this->coverUrl = $coverUrl;

        return $this;
    }
}
