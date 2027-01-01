<?php

declare(strict_types=1);

namespace Doctrine\Tests\Common\DataFixtures\TestPurgeForeignKeyEntity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class User
{
    #[ORM\Column]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    public int|null $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    public Photo|null $mainPhoto = null;

    /** @var Collection<int, Photo> */
    #[ORM\ManyToMany(targetEntity: Photo::class)]
    public Collection $likedPhotos;

    public function __construct()
    {
        $this->likedPhotos = new ArrayCollection();
    }
}
