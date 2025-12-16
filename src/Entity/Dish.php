<?php

namespace App\Entity;

use App\Repository\DishRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: DishRepository::class)]
#[Vich\Uploadable]
class Dish
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private $id;

    #[ORM\Column(type: 'string', length: 255)]
    #[Assert\NotBlank(message: 'Название блюда обязательно.')]
    private $name;

    #[ORM\Column(type: 'float')]
    #[Assert\Positive(message: 'Цена должна быть положительной.')]
    private $price;

    #[Vich\UploadableField(mapping: "dish_image", fileNameProperty: "imageName", size: "imageSize")]
    #[Assert\Image(
        maxSize: "2M",
        mimeTypes: ["image/jpeg", "image/jpg", "image/png"],
        mimeTypesMessage: "Пожалуйста, загрузите действительное изображение (JPEG или PNG)"
    )]
    private ?File $imageFile = null;

    #[ORM\Column(type: "string", nullable: true)]
    private ?string $imageName = null;

    #[ORM\Column(type: "integer", nullable: true)]
    private ?int $imageSize = null;

    #[ORM\Column(type: "datetime", nullable: true)]
    private ?\DateTimeInterface $updatedAt = null;

    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }
    public function getPrice(): ?float { return $this->price; }
    public function setPrice(float $price): self { $this->price = $price; return $this; }

    // Методы для файла
    public function setImageFile(?File $imageFile = null): void { $this->imageFile = $imageFile; if (null !== $imageFile) { $this->updatedAt = new \DateTimeImmutable(); } }
    public function getImageFile(): ?File { return $this->imageFile; }
    public function setImageName(?string $imageName): void { $this->imageName = $imageName; }
    public function getImageName(): ?string { return $this->imageName; }
    public function setImageSize(?int $imageSize): void { $this->imageSize = $imageSize; }
    public function getImageSize(): ?int { return $this->imageSize; }
}