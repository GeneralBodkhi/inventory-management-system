<?php

namespace App\Entity;

use App\Repository\StudentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: StudentRepository::class)]
#[ORM\Table(name: 'students')]
class Student
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: 'Поле branch_id обязательно для заполнения.')]
    #[Assert\Type(type: 'integer', message: 'ID филиала должно быть числом.')]
    #[Assert\Positive(message: 'ID филиала должен быть положительным числом.')]
    private ?int $branch_id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Имя студента не может быть пустым.')]
    #[Assert\Length(
        min: 2,
        max: 255,
        minMessage: 'Имя должно быть не короче {{ limit }} символов.',
        maxMessage: 'Имя не должно превышать {{ limit }} символов.'
    )]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 50, maxMessage: 'Уровень не должен превышать 50 символов.')]
    private ?string $level = null;

    /**
     * @var Collection<int, File>
     */
    #[ORM\OneToMany(targetEntity: File::class, mappedBy: 'student', orphanRemoval: true)]
    private Collection $files;

    public function __construct()
    {
        $this->files = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBranchId(): ?int
    {
        return $this->branch_id;
    }

    public function setBranchId(int $branch_id): static
    {
        $this->branch_id = $branch_id;

        return $this;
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

    public function getLevel(): ?string
    {
        return $this->level;
    }

    public function setLevel(?string $level): static
    {
        $this->level = $level;

        return $this;
    }

    /**
     * @return Collection<int, File>
     */
    public function getFiles(): Collection
    {
        return $this->files;
    }

    public function addFile(File $file): static
    {
        if (!$this->files->contains($file)) {
            $this->files->add($file);
            $file->setStudent($this);
        }

        return $this;
    }

    public function removeFile(File $file): static
    {
        if ($this->files->removeElement($file)) {
            if ($file->getStudent() === $this) {
                $file->setStudent(null);
            }
        }

        return $this;
    }
}
