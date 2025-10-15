<?php
namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthorController extends AbstractController
{
    // ✅ Liste des auteurs
    #[Route('/authors', name: 'list_authors')]
    public function listAuthors(EntityManagerInterface $em): Response
    {
        $authors = $em->getRepository(Author::class)->findAll();

        return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }

    // ✅ Ajouter un auteur avec données statiques (sans formulaire)
    #[Route('/author/add-static', name: 'add_author_static')]
    public function addStatic(EntityManagerInterface $em): Response
    {
        $author = new Author();
        $author->setUsername("New Author Symfony6");
        $author->setEmail("new.author@symfony.com");
        $author->setNbBooks(5);
        $author->setPicture("/images/default.jpg");

        $em->persist($author);
        $em->flush();

        return new Response("Auteur ajouté en statique avec succès !");
    }

    // ✅ Ajouter un auteur via formulaire
    #[Route('/author/add', name: 'add_author')]
    public function addAuthor(Request $request, EntityManagerInterface $em): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($author);
            $em->flush();
            return $this->redirectToRoute('list_authors');
        }

        return $this->render('author/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // ✅ Modifier un auteur
    #[Route('/author/edit/{id}', name: 'edit_author')]
    public function editAuthor(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $author = $em->getRepository(Author::class)->find($id);

        if (!$author) {
            throw $this->createNotFoundException("Auteur introuvable !");
        }

        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('list_authors');
        }

        return $this->render('author/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // ✅ Supprimer un auteur
    #[Route('/author/delete/{id}', name: 'delete_author')]
    public function deleteAuthor(int $id, EntityManagerInterface $em): Response
    {
        $author = $em->getRepository(Author::class)->find($id);

        if (!$author) {
            throw $this->createNotFoundException("Auteur introuvable !");
        }

        $em->remove($author);
        $em->flush();

        return $this->redirectToRoute('list_authors');
    }
}
