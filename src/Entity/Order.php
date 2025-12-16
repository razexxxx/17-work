<?php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`order`')]
#[Vich\Uploadable]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private $id;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'orders')]
    #[ORM\JoinColumn(nullable: false)]
    private $client;

    #[ORM\Column(type: 'text', nullable: true)]
    private $comment;

    #[Vich\UploadableField(mapping: "order_document", fileNameProperty: "documentName", size: "documentSize")]
    #[Assert\File(
        maxSize: "5M",
        mimeTypes: ["application/pdf", "application/msword", "application/vnd.openxmlformats-officedocument.wordprocessingml.document", "text/plain", "image/jpeg", "image/jpg", "image/png"],
        mimeTypesMessage: "Пожалуйста, загрузите действительный документ (PDF, DOCX, TXT, JPEG, PNG)"
    )]
    private ?File $documentFile = null;

    #[ORM\Column(type: "string", nullable: true)]
    private ?string $documentName = null;

    #[ORM\Column(type: "integer", nullable: true)]
    private ?int $documentSize = null;

    #[ORM\Column(type: "datetime", nullable: true)]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\ManyToMany(targetEntity: Dish::class, cascade: ['persist'])]
    #[ORM\JoinTable(name: "order_dish")]
    #[ORM\JoinColumn(name: "order_id", referencedColumnName: "id")]
    #[ORM\InverseJoinColumn(name: "dish_id", referencedColumnName: "id")]
    #[Assert\Count(min: 1, minMessage: 'Заказ должен содержать хотя бы одно блюдо.')]
    private $dishes;

    public function __construct()
    {
        $this->dishes = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getClient(): ?Client { return $this->client; }
    public function setClient(?Client $client): self { $this->client = $client; return $this; }
    public function getComment(): ?string { return $this->comment; }
    public function setComment(?string $comment): self { $this->comment = $comment; return $this; }

    // Методы для файла
    public function setDocumentFile(?File $documentFile = null): void { $this->documentFile = $documentFile; if (null !== $documentFile) { $this->updatedAt = new \DateTimeImmutable(); } }
    public function getDocumentFile(): ?File { return $this->documentFile; }
    public function setDocumentName(?string $documentName): void { $this->documentName = $documentName; }
    public function getDocumentName(): ?string { return $this->documentName; }
    public function setDocumentSize(?int $documentSize): void { $this->documentSize = $documentSize; }
    public function getDocumentSize(): ?int { return $this->documentSize; }

    public function getDishes(): Collection { return $this->dishes; }
    public function addDish(Dish $dish): self {
        if (!$this->dishes->contains($dish)) {
            $this->dishes[] = $dish;
        }
        return $this;
    }
    public function removeDish(Dish $dish): self { $this->dishes->removeElement($dish); return $this; }
}