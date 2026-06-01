<?php

namespace App\Entity;

use App\Enum\TypeQuestionEnum;
use App\Repository\QuestionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: QuestionRepository::class)]
class Question
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'questions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Certification $certification = null;

    #[ORM\Column(enumType: TypeQuestionEnum::class)]
    private ?TypeQuestionEnum $type = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $question = null;

    #[ORM\Column(type: Types::JSON)]
    private array $options = [];

    #[ORM\Column(type: Types::JSON)]
    private array $bonnesReponses = [];

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $explication = null;

    #[ORM\Column(nullable: true)]
    private ?int $difficulte = null;

    #[ORM\Column]
    private ?bool $valideParAdmin = false;

    // Getters and Setters

    public function getId(): ?int
    {
        return $this->id;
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

    public function getType(): ?TypeQuestionEnum
    {
        return $this->type;
    }

    public function setType(TypeQuestionEnum $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getQuestion(): ?string
    {
        return $this->question;
    }

    public function setQuestion(string $question): static
    {
        $this->question = $question;
        return $this;
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function setOptions(array $options): static
    {
        $this->options = $options;
        return $this;
    }

    public function getBonnesReponses(): array
    {
        return $this->bonnesReponses;
    }

    public function setBonnesReponses(array $bonnesReponses): static
    {
        $this->bonnesReponses = $bonnesReponses;
        return $this;
    }

    public function getExplication(): ?string
    {
        return $this->explication;
    }

    public function setExplication(?string $explication): static
    {
        $this->explication = $explication;
        return $this;
    }

    public function getDifficulte(): ?int
    {
        return $this->difficulte;
    }

    public function setDifficulte(?int $difficulte): static
    {
        $this->difficulte = $difficulte;
        return $this;
    }

    public function isValideParAdmin(): ?bool
    {
        return $this->valideParAdmin;
    }

    public function setValideParAdmin(bool $valideParAdmin): static
    {
        $this->valideParAdmin = $valideParAdmin;
        return $this;
    }

    /**
     * Vérifie si une réponse utilisateur est correcte
     */
    public function isReponseCorrecte(mixed $reponseUtilisateur): bool
    {
        // Normaliser la réponse utilisateur en array
        if (!is_array($reponseUtilisateur)) {
            $reponseUtilisateur = [$reponseUtilisateur];
        }

        // Trier les deux arrays pour la comparaison
        sort($reponseUtilisateur);
        $bonnesReponses = $this->bonnesReponses;
        sort($bonnesReponses);

        return $reponseUtilisateur === $bonnesReponses;
    }
}
