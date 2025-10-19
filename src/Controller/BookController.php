<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use App\Repository\AuthorRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/book')]
final class BookController extends AbstractController
{
    #[Route('/', name: 'app_book_index')]
    public function index(): Response
    {
        return $this->render('book/index.html.twig', [
            'controller_name' => 'BookController',
        ]);
    }

    #[Route('/showAll', name: 'showAllBooks')]
    public function showAll(BookRepository $repo): Response
    {
        $books = $repo->findAll();
        return $this->render('book/showAll.html.twig', [
            'list' => $books,
        ]);
    }

    #[Route('/add', name: 'addBook')]
    public function add(ManagerRegistry $doctrine): Response
    {
        $book = new Book();
        $book->setTitle('Book Example');
        $book->setPublishedYear(2024);
        $book->setPrice(25);

        $em = $doctrine->getManager();
        $em->persist($book);
        $em->flush();

        return $this->redirectToRoute('showAllBooks');
    }

    #[Route('/addForm', name: 'addBookForm')]
    public function addForm(Request $request, ManagerRegistry $doctrine): Response
    {
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->add('Add', SubmitType::class);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em = $doctrine->getManager();
            $em->persist($book);
            $em->flush();
            return $this->redirectToRoute('showAllBooks');
        }

        return $this->render('book/add.html.twig', [
            'formulaire' => $form->createView(),
        ]);
    }

    #[Route('/delete/{id}', name: 'deleteBook')]
    public function delete($id, BookRepository $repo, ManagerRegistry $doctrine): Response
    {
        $book = $repo->find($id);
        if (!$book) {
            throw $this->createNotFoundException('Book not found');
        }

        $em = $doctrine->getManager();
        $em->remove($book);
        $em->flush();

        return $this->redirectToRoute('showAllBooks');
    }

    #[Route('/showDetails/{id}', name: 'showBookDetails')]
    public function showDetails($id, BookRepository $repo): Response
    {
        $book = $repo->find($id);
        if (!$book) {
            throw $this->createNotFoundException('Book not found');
        }

        return $this->render('book/showDetails.html.twig', [
            'book' => $book,
        ]);
    }

    #[Route('/byAuthor/{id}', name: 'booksByAuthor')]
    public function booksByAuthor($id, AuthorRepository $authorRepo, BookRepository $bookRepo): Response
    {
        $author = $authorRepo->find($id);
        if (!$author) {
            throw $this->createNotFoundException('Author not found');
        }

        $books = $bookRepo->findBy(['author' => $author]);

        return $this->render('book/booksByAuthor.html.twig', [
            'author' => $author,
            'books' => $books,
        ]);
    }
}

