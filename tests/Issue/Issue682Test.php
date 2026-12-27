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

namespace Sonata\EntityAuditBundle\Tests\Issue;

use Sonata\EntityAuditBundle\Tests\BaseTestCase;
use Sonata\EntityAuditBundle\Tests\Fixtures\Issue\Issue682Owner;
use Sonata\EntityAuditBundle\Tests\Fixtures\Issue\Issue682Tag;

final class Issue682Test extends BaseTestCase
{
    protected $schemaEntities = [
        Issue682Owner::class,
        Issue682Tag::class,
    ];

    protected $auditedEntities = [
        Issue682Owner::class,
        Issue682Tag::class,
    ];

    public function testOwningSideManyToManyWithIdentifiersNotNamedId(): void
    {
        $em = $this->getEntityManager();
        $auditReader = $this->getAuditManager()->createAuditReader($em);

        $owner = $this->persistOwnerWithTags();

        $ownerUid = $owner->getUid();
        static::assertNotNull($ownerUid);

        $auditedOwner = $auditReader->find(Issue682Owner::class, $ownerUid, 1);

        static::assertNotNull($auditedOwner);
        static::assertCount(2, $auditedOwner->getTags());
        static::assertEqualsCanonicalizing(
            ['first', 'second'],
            array_map(static fn (Issue682Tag $tag): string => $tag->getLabel(), $auditedOwner->getTags()->toArray())
        );
    }

    public function testInverseSideManyToManyWithIdentifiersNotNamedId(): void
    {
        $em = $this->getEntityManager();
        $auditReader = $this->getAuditManager()->createAuditReader($em);

        $owner = $this->persistOwnerWithTags();

        $firstTag = $owner->getTags()->first();
        static::assertNotFalse($firstTag);
        $firstCode = $firstTag->getCode();
        static::assertNotNull($firstCode);

        $auditedTag = $auditReader->find(Issue682Tag::class, $firstCode, 1);

        static::assertNotNull($auditedTag);
        static::assertCount(1, $auditedTag->getOwners());
        $auditedOwner = $auditedTag->getOwners()->first();
        static::assertNotFalse($auditedOwner);
        static::assertSame('owner', $auditedOwner->getName());
    }

    private function persistOwnerWithTags(): Issue682Owner
    {
        $em = $this->getEntityManager();

        $owner = new Issue682Owner('owner');
        $first = new Issue682Tag('first');
        $second = new Issue682Tag('second');
        $owner->addTag($first);
        $owner->addTag($second);

        $em->persist($owner);
        $em->persist($first);
        $em->persist($second);
        $em->flush();

        return $owner;
    }
}
