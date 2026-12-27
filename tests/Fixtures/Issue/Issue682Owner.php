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
class Issue682Owner
{
    #[ORM\Id]
    #[ORM\Column(type: Types::INTEGER)]
    #[ORM\GeneratedValue]
    private ?int $uid = null;

    /**
     * @var Collection<int, Issue682Tag>
     */
    #[ORM\ManyToMany(targetEntity: Issue682Tag::class, inversedBy: 'owners')]
    #[ORM\JoinTable(name: 'issue682_owner_tag')]
    #[ORM\JoinColumn(name: 'owner_uid', referencedColumnName: 'uid')]
    #[ORM\InverseJoinColumn(name: 'tag_code', referencedColumnName: 'code')]
    private Collection $tags;

    public function __construct(
        #[ORM\Column(type: Types::STRING)]
        private string $name,
    ) {
        $this->tags = new ArrayCollection();
    }

    public function getUid(): ?int
    {
        return $this->uid;
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return Collection<int, Issue682Tag>
     */
    public function getTags(): Collection
    {
        return $this->tags;
    }

    public function addTag(Issue682Tag $tag): void
    {
        if (!$this->tags->contains($tag)) {
            $this->tags->add($tag);
            $tag->addOwner($this);
        }
    }
}
