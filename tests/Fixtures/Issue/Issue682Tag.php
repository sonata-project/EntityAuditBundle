<?php

declare(strict_types=1);

/*
 * This file is part of the Sonata Project package.
 *
 * (c) Thomas Rabaix <thomas.rabaix@sonata-project.org>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Sonata\EntityAuditBundle\Tests\Fixtures\Issue;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * @psalm-suppress ClassMustBeFinal
 */
#[ORM\Entity]
class Issue682Tag
{
    #[ORM\Id]
    #[ORM\Column(type: Types::INTEGER)]
    #[ORM\GeneratedValue]
    private ?int $code = null;

    /**
     * @var Collection<int, Issue682Owner>
     */
    #[ORM\ManyToMany(targetEntity: Issue682Owner::class, mappedBy: 'tags')]
    private Collection $owners;

    public function __construct(
        #[ORM\Column(type: Types::STRING)]
        private string $label,
    ) {
        $this->owners = new ArrayCollection();
    }

    public function getCode(): ?int
    {
        return $this->code;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * @return Collection<int, Issue682Owner>
     */
    public function getOwners(): Collection
    {
        return $this->owners;
    }

    public function addOwner(Issue682Owner $owner): void
    {
        if (!$this->owners->contains($owner)) {
            $this->owners->add($owner);
        }
    }
}
