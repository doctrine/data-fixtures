<?php

declare(strict_types=1);

namespace Doctrine\Tests\Common\DataFixtures\Purger;

use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Doctrine\ORM\Mapping\Driver\AttributeDriver;
use Doctrine\ORM\Tools\SchemaTool;
use Doctrine\Tests\Common\DataFixtures\BaseTestCase;
use Doctrine\Tests\Common\DataFixtures\TestPurgeForeignKeyEntity\Photo;
use Doctrine\Tests\Common\DataFixtures\TestPurgeForeignKeyEntity\User;
use PHPUnit\Framework\Attributes\TestWith;

class ORMPurgerForeignKeyTest extends BaseTestCase
{
    /** @param list<class-string> $classNames */
    #[TestWith([[User::class, Photo::class]])]
    #[TestWith([[Photo::class, User::class]])]
    public function testPurgeWorksWhateverTheOrderOfTheClasses(array $classNames): void
    {
        $driver = new class ($classNames) extends AttributeDriver {
            /** @param list<class-string> $orderedClassNames */
            public function __construct(private array $orderedClassNames)
            {
                parent::__construct([]);
            }

            /** @return list<class-string> */
            public function getAllClassNames(): array
            {
                return $this->orderedClassNames;
            }
        };

        $em = $this->getMockSqliteEntityManager();
        $em->getConfiguration()->setMetadataDriverImpl($driver);
        $em->getConnection()->executeStatement('PRAGMA foreign_keys = ON');
        (new SchemaTool($em))->createSchema($em->getMetadataFactory()->getAllMetadata());

        $user            = new User();
        $user->mainPhoto = new Photo($user);
        $user->likedPhotos->add($user->mainPhoto);
        $em->persist($user);
        $em->persist($user->mainPhoto);
        $em->flush();

        (new ORMPurger($em))->purge();

        self::assertSame(0, $em->getRepository(User::class)->count());
        self::assertSame(0, $em->getRepository(Photo::class)->count());
    }
}
