<?php

namespace App\Entity;

use App\Enum\CategorieEnum;
use App\Enum\LangueEnum;
use App\Enum\NiveauEnum;
use App\Enum\OrganismeEnum;
use App\Enum\StatutEnum;
use App\Repository\CertificationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\String\Slugger\SluggerInterface;

#[ORM\Entity(repositoryClass: CertificationRepository::class)]
#[ORM\Table(name: 'certifications')]
#[ORM\Index(columns: ['organisme'], name: 'idx_cert_organisme')]
#[ORM\Index(columns: ['categorie'], name: 'idx_cert_categorie')]
#[ORM\Index(columns: ['statut'], name: 'idx_cert_statut')]
#[ORM\Index(columns: ['published_at'], name: 'idx_cert_published')]
#[ORM\HasLifecycleCallbacks]
class Certification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(enumType: OrganismeEnum::class)]
    private ?OrganismeEnum $organisme = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(length: 500)]
    private ?string $lienOfficiel = null;

    #[ORM\Column(length: 500, nullable: true)]
    private ?string $lienBon = null;

    #[ORM\Column(nullable: true)]
    private ?int $dureeValiditeMois = 0;

    #[ORM\Column(enumType: NiveauEnum::class)]
    private ?NiveauEnum $niveau = null;

    #[ORM\Column(enumType: CategorieEnum::class)]
    private ?CategorieEnum $categorie = null;

    #[ORM\Column(enumType: LangueEnum::class)]
    private LangueEnum $langue = LangueEnum::FR;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $prixOriginal = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $prerequis = null;

    #[ORM\Column(enumType: StatutEnum::class)]
    private StatutEnum $statut = StatutEnum::BROUILLON;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $publishedAt = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    private ?User $createdBy = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\OneToMany(targetEntity: Etape::class, mappedBy: 'certification', orphanRemoval: true, cascade: ['persist', 'remove'])]
    #[ORM\OrderBy(['ordre' => 'ASC'])]
    private Collection $etapes;

    #[ORM\OneToMany(targetEntity: Question::class, mappedBy: 'certification', orphanRemoval: true)]
    private Collection $questions;

    #[ORM\OneToMany(targetEntity: Rating::class, mappedBy: 'certification', orphanRemoval: true)]
    private Collection $ratings;

    #[ORM\OneToMany(targetEntity: Favorite::class, mappedBy: 'certification', orphanRemoval: true)]
    private Collection $favorites;

    #[ORM\Column(type: Types::INTEGER)]
    private int $nbVues = 0;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
        $this->etapes = new ArrayCollection();
        $this->questions = new ArrayCollection();
        $this->ratings = new ArrayCollection();
        $this->favorites = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;
        return $this;
    }

    public function computeSlug(SluggerInterface $slugger): void
    {
        if (!$this->slug || $this->slug === '') {
            $this->slug = $slugger->slug($this->nom)->lower();
        }
    }

    public function getOrganisme(): ?OrganismeEnum
    {
        return $this->organisme;
    }

    public function setOrganisme(OrganismeEnum $organisme): static
    {
        $this->organisme = $organisme;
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

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;
        return $this;
    }

    public function getLienOfficiel(): ?string
    {
        return $this->lienOfficiel;
    }

    public function setLienOfficiel(string $lienOfficiel): static
    {
        $this->lienOfficiel = $lienOfficiel;
        return $this;
    }

    public function getLienBon(): ?string
    {
        return $this->lienBon;
    }

    public function setLienBon(?string $lienBon): static
    {
        $this->lienBon = $lienBon;
        return $this;
    }

    public function getDureeValiditeMois(): ?int
    {
        return $this->dureeValiditeMois;
    }

    public function setDureeValiditeMois(?int $dureeValiditeMois): static
    {
        $this->dureeValiditeMois = $dureeValiditeMois;
        return $this;
    }

    public function getNiveau(): ?NiveauEnum
    {
        return $this->niveau;
    }

    public function setNiveau(NiveauEnum $niveau): static
    {
        $this->niveau = $niveau;
        return $this;
    }

    public function getCategorie(): ?CategorieEnum
    {
        return $this->categorie;
    }

    public function setCategorie(CategorieEnum $categorie): static
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function getLangue(): LangueEnum
    {
        return $this->langue;
    }

    public function setLangue(LangueEnum $langue): static
    {
        $this->langue = $langue;
        return $this;
    }

    public function getPrixOriginal(): ?string
    {
        return $this->prixOriginal;
    }

    public function setPrixOriginal(?string $prixOriginal): static
    {
        $this->prixOriginal = $prixOriginal;
        return $this;
    }

    public function getPrerequis(): ?string
    {
        return $this->prerequis;
    }

    public function setPrerequis(?string $prerequis): static
    {
        $this->prerequis = $prerequis;
        return $this;
    }

    public function getStatut(): StatutEnum
    {
        return $this->statut;
    }

    public function setStatut(StatutEnum $statut): static
    {
        $this->statut = $statut;
        return $this;
    }

    public function getPublishedAt(): ?\DateTimeInterface
    {
        return $this->publishedAt;
    }

    public function setPublishedAt(?\DateTimeInterface $publishedAt): static
    {
        $this->publishedAt = $publishedAt;
        return $this;
    }

    public function isPublished(): bool
    {
        return $this->statut === StatutEnum::PUBLIE && $this->publishedAt !== null;
    }

    public function publish(): static
    {
        $this->statut = StatutEnum::PUBLIE;
        if (!$this->publishedAt) {
            $this->publishedAt = new \DateTime();
        }
        return $this;
    }

    public function getCreatedBy(): ?User
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?User $createdBy): static
    {
        $this->createdBy = $createdBy;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeInterface $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $this->updatedAt = new \DateTime();
    }

    /**
     * @return Collection<int, Etape>
     */
    public function getEtapes(): Collection
    {
        return $this->etapes;
    }

    public function addEtape(Etape $etape): static
    {
        if (!$this->etapes->contains($etape)) {
            $this->etapes->add($etape);
            $etape->setCertification($this);
        }
        return $this;
    }

    public function removeEtape(Etape $etape): static
    {
        if ($this->etapes->removeElement($etape)) {
            if ($etape->getCertification() === $this) {
                $etape->setCertification(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Question>
     */
    public function getQuestions(): Collection
    {
        return $this->questions;
    }

    /**
     * @return Collection<int, Rating>
     */
    public function getRatings(): Collection
    {
        return $this->ratings;
    }

    public function getAverageRating(): float
    {
        if ($this->ratings->isEmpty()) {
            return 0.0;
        }

        $total = 0;
        foreach ($this->ratings as $rating) {
            $total += $rating->getNote();
        }

        return round($total / $this->ratings->count(), 1);
    }

    public function getRatingCount(): int
    {
        return $this->ratings->count();
    }

    /**
     * @return Collection<int, Favorite>
     */
    public function getFavorites(): Collection
    {
        return $this->favorites;
    }

    public function getFavoriteCount(): int
    {
        return $this->favorites->count();
    }

    public function getNbVues(): int
    {
        return $this->nbVues;
    }

    public function incrementVues(): static
    {
        $this->nbVues++;
        return $this;
    }

    public function __toString(): string
    {
        return $this->nom ?? '';
    }
}
