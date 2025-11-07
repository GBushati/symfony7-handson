<?php

namespace App\Controller;

use App\Entity\MicroPost;
use App\Entity\User;
use App\Entity\UserProfile;
use App\Entity\Comment;
use App\Repository\MicroPostRepository;
use App\Repository\UserProfileRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;

class HelloController extends AbstractController
{

    private array $messages = [
        ['message' => 'Hello World!', 'created' => '2025-08-23'],
        ['message' => 'Bonjour le monde!', 'created' => '2024-01-02'],
        ['message' => 'Hola Mundo!', 'created' => '2024-01-03'],
    ];
    #[Route('/{limit<\d+>?}', name: 'app_index', defaults: ['limit' => null])]
    public function index(MicroPostRepository $posts, EntityManagerInterface $entityManager):  Response{


            $post = $posts->find(1);
            $limit = $limit ?? count($this->messages);
            // $post->setTitle('Hello Post');
            // $post->setText('This is my first post');
            // $post->setDatetime(new \DateTime('now'));
            //  $comment = new Comment();
            // $comment->setText('This is my first comment');

            // $post->addComment($comment);

           //
            // $comment = $post->getComments()[0];
            // $post->removeComment($comment);
            // $entityManager->persist($post);
            // $entityManager->flush();

            // $profile = $profiles->find(1);
            // $entityManager->remove($profile);
            // $entityManager->flush();
            // $user = new User();
            // $user->setEmail('john.doe@example.com');
            // $user->setPassword('securepassword');
            // $profile = new UserProfile();
            // $profile->setName('John');
            // $profile->setUser($user);
            // $entityManager->persist($profile);
            // $entityManager->flush();



        return $this->render('hello/index.html.twig',
        [
            'messages' => $this->messages,
            'limit' => $limit
        ]);


    }
    #[Route('/messages/{id<\d+>}', name: 'app_message')]
    public function showOne(int $id): Response{

        return $this->render(
            'hello/show_one.html.twig',
            ['message' => $this->messages[$id] ?? 'Not found']
        );
    }
}