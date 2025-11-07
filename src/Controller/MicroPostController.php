<?php

namespace App\Controller;

use App\Repository\MicroPostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\MicroPost;
use App\Form\MicropostType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;

final class MicroPostController extends AbstractController
{
    #[Route('/micro-post', name: 'app_micro_post')]
    public function index(MicroPostRepository $posts, EntityManagerInterface $entityManager): Response
    {

        // $micropost = $posts->find(3);
        // $micropost->setTitle('Changed title');
        // $entityManager->flush();

        // $micropost = $posts->find(3);
        // $entityManager->remove($micropost);
        // $entityManager->flush();

        // $micropost = new MicroPost();
        // $micropost->setTitle('It comes from controller');
        // $micropost->setText('This is the text of my post from controller');
        // $micropost->setDatetime(new \DateTime('now'));
        // $entityManager->persist($micropost);
        // $entityManager->flush();

        return $this->render('micro_post/index.html.twig', [
            'controller_name' => 'MicroPostController',
            'posts' => $posts->findAll(),
        ]);
    }
    #[Route('/micro-post/{id<\d+>}', name: 'app_micro_post_show_one')]
    public function showOne(MicroPost $post): Response
    {
        if (!$post) {
            throw $this->createNotFoundException(sprintf('No post found for id %d', $post));
        }
        return $this->render('micro_post/show.html.twig', ['post' => $post]);
    }

    #[Route('/micro-post/add', name: 'app_micro_post_add')]
    public function add(Request $request, EntityManagerInterface $entityManager): Response
    {


        $form = $this->createForm(MicropostType::class, new MicroPost());

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            $post = $form->getData();
            $post->setDatetime(new \DateTime());
            $entityManager->persist($post);
            $entityManager->flush();
            $this->addFlash('success', 'Post created!');
            return $this->redirectToRoute('app_micro_post_show_one', ['id' => $post->getId()]);
        }
        return $this->render('micro_post/add.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/micro-post/{id}/edit', name: 'app_micro_post_edit')]
    public function edit(MicroPost $micropost, Request $request, EntityManagerInterface $entityManager): Response
    {

        $form = $this->createForm(MicropostType::class, $micropost);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            $post = $form->getData();
            $entityManager->persist($post);
            $entityManager->flush();
            $this->addFlash('success', 'Post updated');
            return $this->redirectToRoute('app_micro_post_show_one', ['id' => $post->getId()]);
        }
        return $this->render('micro_post/edit.html.twig', [
            'form' => $form
        ]);
    }


}
