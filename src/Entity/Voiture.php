<?php

namespace App\Entity;

use App\Repository\VoitureRepository;
use Cocur\Slugify\Slugify;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VoitureRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Voiture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le modèle est obligatoire.')]
    private ?string $model = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Marques $marque = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Le kilométrage est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'Le kilométrage ne peut pas être négatif.')]
    private ?float $km = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotBlank(message: 'Le prix est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'Le prix ne peut pas être négatif.')]
    private ?string $prix = null;

    #[ORM\Column]
    #[Assert\PositiveOrZero(message: 'Le nombre de propriétaires ne peut pas être négatif.')]
    private ?float $nbr_proprietaire = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Ce champs est obligatoire.')]
    private ?float $cylindre = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Ce champs est obligatoire.')]
    private ?float $puissance = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Carburant $carburant = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $annee_circu = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ce champs est obligatoire.')]
    private ?string $transmission = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Ce champs est obligatoire.')]
    private ?string $description = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $option_txt = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "L'URL de couverture est obligatoire.")]
    #[Assert\Url(message: "Merci d'entrer une URL valide (ex. https://...).")]
    private ?string $cover = null;

/**
     * @var Collection<int, Img>
     */
    #[ORM\OneToMany(targetEntity: Img::class, mappedBy: 'voiture', cascade: ['persist'], orphanRemoval: true)]
    private Collection $images;

    public function __construct()
    {
        $this->images = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Crée le slug automatiquement à partir du modèle,
     * juste avant la sauvegarde (PrePersist) ou la modification (PreUpdate).
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function initializeSlug(): void
    {
        if (empty($this->slug)) {
            $slugify = new Slugify();
            $this->slug = $slugify->slugify($this->model);
        }
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(string $model): static
    {
        $this->model = $model;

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

    public function getMarque(): ?Marques
    {
        return $this->marque;
    }

    public function setMarque(?Marques $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getKm(): ?float
    {
        return $this->km;
    }

    public function setKm(float $km): static
    {
        $this->km = $km;

        return $this;
    }

    public function getPrix(): ?string
    {
        return $this->prix;
    }

    public function setPrix(string $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getNbrProprietaire(): ?float
    {
        return $this->nbr_proprietaire;
    }

    public function setNbrProprietaire(float $nbr_proprietaire): static
    {
        $this->nbr_proprietaire = $nbr_proprietaire;

        return $this;
    }

    public function getCylindre(): ?float
    {
        return $this->cylindre;
    }

    public function setCylindre(float $cylindre): static
    {
        $this->cylindre = $cylindre;

        return $this;
    }

    public function getPuissance(): ?float
    {
        return $this->puissance;
    }

    public function setPuissance(float $puissance): static
    {
        $this->puissance = $puissance;

        return $this;
    }

    public function getCarburant(): ?Carburant
    {
        return $this->carburant;
    }

    public function setCarburant(?Carburant $carburant): static
    {
        $this->carburant = $carburant;

        return $this;
    }

    public function getAnneeCircu(): ?\DateTime
    {
        return $this->annee_circu;
    }

    public function setAnneeCircu(\DateTime $annee_circu): static
    {
        $this->annee_circu = $annee_circu;

        return $this;
    }

    public function getTransmission(): ?string
    {
        return $this->transmission;
    }

    public function setTransmission(string $transmission): static
    {
        $this->transmission = $transmission;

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

    public function getOptionTxt(): ?string
    {
        return $this->option_txt;
    }

    public function setOptionTxt(?string $option_txt): static
    {
        $this->option_txt = $option_txt;

        return $this;
    }

    public function getCover(): ?string
    {
        return $this->cover;
    }

    public function setCover(string $cover): static
    {
        $this->cover = $cover;

        return $this;
    }
    
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(Img $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setVoiture($this);
        }

        return $this;
    }

    public function removeImage(Img $image): static
    {
        if ($this->images->removeElement($image)) {
            if ($image->getVoiture() === $this) {
                $image->setVoiture(null);
            }
        }

        return $this;
    }

}