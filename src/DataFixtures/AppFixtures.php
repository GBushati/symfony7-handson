<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\MicroPost;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $microPost = new MicroPost();
        $microPost->setTitle('My first post');
        $microPost->setText('This is the text of my first post');
        $microPost->setDatetime(new \DateTime('now - 2 days'));
        $manager->persist($microPost);

        $microPost = new MicroPost();
        $microPost->setTitle('My second post');
        $microPost->setText('This is the text of my second post');
        $microPost->setDatetime(new \DateTime('now - 1 days'));
        $manager->persist($microPost);

        $microPost = new MicroPost();
        $microPost->setTitle('My third post');
        $microPost->setText('This is the text of my third post');
        $microPost->setDatetime(new \DateTime('now'));
        $manager->persist($microPost);


        $manager->flush();
    }
}
