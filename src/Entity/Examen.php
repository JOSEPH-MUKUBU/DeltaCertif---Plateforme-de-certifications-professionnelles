<?php

namespace App\Entity;

use App\Enum\TypeExamenEnum;
use App\Repository\ExamenRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExamenRepository::class)]
class Examen
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'examens')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Certification $certification = null;

    #[ORM\Column(enumType: TypeExamenEnum::class)]
    private ?TypeExamenEnum $type = null;

    #[ORM\Column(type: Types::JSON)]
    private array $questions = [];

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    private ?string $score = null;

    #[ORM\Column]
    private ?int $dureeTotaleMinutes = null;

    #[ORM\Column]
    private ?bool $termine = false;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $ipAddress = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $userAgent = null;

    #[ORM\OneToOne(mappedBy: 'examen', cascade: ['persist', 'remove'])]
    private ?Payment $payment = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    // Getters and Setters

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;
        return $this;
    }

    public function getCertification(): ?Certification
    {
        return $this->certification;
    }

    public function setCertification(?Certification $certification): static
    {
        $this->certification = $certification;
        return $this;
    }

    public function getType(): ?TypeExamenEnum
    {
        return $this->type;
    }

    public function setType(TypeExamenEnum $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getQuestions(): array
    {
        return $this->questions;
    }

    public function setQuestions(array $questions): static
    {
        $this->questions = $questions;
        return $this;
    }

    public function getScore(): ?float
    {
        return $this->score !== null ? (float) $this->score : null;
    }

    public function setScore(?float $score): static
    {
        $this->score = $score !== null ? (string) $score : null;
        return $this;
    }

    public function getDureeTotaleMinutes(): ?int
    {
        return $this->dureeTotaleMinutes;
    }

    public function setDureeTotaleMinutes(int $dureeTotaleMinutes): static
    {
        $this->dureeTotaleMinutes = $dureeTotaleMinutes;
        return $this;
    }

    public function isTermine(): ?bool
    {
        return $this->termine;
    }

    public function setTermine(bool $termine): static
    {
        $this->termine = $termine;
        return $this;
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function setIpAddress(?string $ipAddress): static
    {
        $this->ipAddress = $ipAddress;
        return $this;
    }

    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }

    public function setUserAgent(?string $userAgent): static
    {
        $this->userAgent = $userAgent;
        return $this;
    }

    public function getPayment(): ?Payment
    {
        return $this->payment;
    }

    public function setPayment(?Payment $payment): static
    {
        if ($payment === null && $this->payment !== null) {
            $this->payment->setExamen(null);
        }

        if ($payment !== null && $payment->getExamen() !== $this) {
            $payment->setExamen($this);
        }

        $this->payment = $payment;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    /**
     * Vérifie si l'examen est réussi (score >= 70%)
     */
    public function estReussi(): bool
    {
        return $this->score !== null && (float) $this->score >= 70.0;
    }
}
