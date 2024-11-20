<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private ?string $firstname = null;

    #[ORM\Column(length: 30)]
    private ?string $lastname = null;

    #[ORM\Column(length: 100)]
    private ?string $email = null;

    #[ORM\Column(nullable: true)]
    private ?int $phone = null;

    #[ORM\Column(length: 255)]
    private ?string $pass = null;

    #[ORM\Column]
    private ?bool $admin = null;

    /**
     * @var Collection<int, Path>
     */
    #[ORM\OneToMany(targetEntity: Path::class, mappedBy: 'user')]
    private Collection $parcour;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?Image $image = null;

    /**
     * @var Collection<int, Note>
     */
    #[ORM\OneToMany(targetEntity: Note::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $notes;

    /**
     * @var Collection<int, Path>
     */
    #[ORM\ManyToMany(targetEntity: Path::class)]
    private Collection $favoritePath;

    /**
     * @var Collection<int, Place>
     */
    #[ORM\ManyToMany(targetEntity: Place::class)]
    private Collection $favoritePlace;

    public function __construct()
    {
        $this->parcour = new ArrayCollection();
        $this->notes = new ArrayCollection();
        $this->favoritePath = new ArrayCollection();
        $this->favoritePlace = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPhone(): ?int
    {
        return $this->phone;
    }

    public function setPhone(?int $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getPass(): ?string
    {
        return $this->pass;
    }

    public function setPass(string $pass): static
    {
        $this->pass = $pass;

        return $this;
    }

    public function isAdmin(): ?bool
    {
        return $this->admin;
    }

    public function setAdmin(bool $admin): static
    {
        $this->admin = $admin;

        return $this;
    }

    /**
     * @return Collection<int, Path>
     */
    public function getParcour(): Collection
    {
        return $this->parcour;
    }

    public function addParcour(Path $parcour): static
    {
        if (!$this->parcour->contains($parcour)) {
            $this->parcour->add($parcour);
            $parcour->setUser($this);
        }

        return $this;
    }

    public function removeParcour(Path $parcour): static
    {
        if ($this->parcour->removeElement($parcour)) {
            // set the owning side to null (unless already changed)
            if ($parcour->getUser() === $this) {
                $parcour->setUser(null);
            }
        }

        return $this;
    }

    public function getImage(): ?Image
    {
        return $this->image;
    }

    public function setImage(?Image $image): static
    {
        $this->image = $image;

        return $this;
    }

    /**
     * @return Collection<int, Note>
     */
    public function getNotes(): Collection
    {
        return $this->notes;
    }

    public function addNote(Note $note): static
    {
        if (!$this->notes->contains($note)) {
            $this->notes->add($note);
            $note->setUser($this);
        }

        return $this;
    }

    public function removeNote(Note $note): static
    {
        if ($this->notes->removeElement($note)) {
            // set the owning side to null (unless already changed)
            if ($note->getUser() === $this) {
                $note->setUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Path>
     */
    public function getFavoritePath(): Collection
    {
        return $this->favoritePath;
    }

    public function addFavoritePath(Path $favoritePath): static
    {
        if (!$this->favoritePath->contains($favoritePath)) {
            $this->favoritePath->add($favoritePath);
        }

        return $this;
    }

    public function removeFavoritePath(Path $favoritePath): static
    {
        $this->favoritePath->removeElement($favoritePath);

        return $this;
    }

    /**
     * @return Collection<int, Place>
     */
    public function getFavoritePlace(): Collection
    {
        return $this->favoritePlace;
    }

    public function addFavoritePlace(Place $favoritePlace): static
    {
        if (!$this->favoritePlace->contains($favoritePlace)) {
            $this->favoritePlace->add($favoritePlace);
        }

        return $this;
    }

    public function removeFavoritePlace(Place $favoritePlace): static
    {
        $this->favoritePlace->removeElement($favoritePlace);

        return $this;
    }
}
