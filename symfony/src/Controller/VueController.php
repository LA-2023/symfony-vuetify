<?php

declare(strict_types=1);


namespace App\Controller;

use App\Entity\Book;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use JsonSerializable;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/vue')]
final class VueController extends AbstractController
{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private EntityManagerInterface $entityManager,
    )
    {
    }

    #[Route('/', name: 'vue-home')]
    public function index(): Response
    {
        return $this->render('vue/base.html.twig'); // or another twig template
    }

    #[Route('/user/settings', name: 'vue-user-settings')]
    public function userSettings(): Response
    {
        return $this->render('vue/user/settings.html.twig', [
            'userDetails' => json_encode([
                'name' => 'John Doe',
                'email'=> 'John@mail.com'
            ])
        ]);
    }

    #[Route('/user/details', name: 'vue-user-details')]
    public function userDetails(): Response
    {
        $userData = [
            'name' => 'John Doe',
            'email' => 'John@mail.com',
            'skills' => [
                'Symfony',
                'Bootstrap',
                'Messenger',
                'Vue',
                'Vuetify',
                'TypeScript'
            ]
        ];

        return $this->render('vue/user/details.html.twig', [
            'userDetails' => json_encode($userData)
        ]);
    }

    #[Route('/books', name: 'vue-books')]
    public function home(): Response
    {

        $booksData = $this->bookRepository->findAll();
        $normalizedBooks = array_map(function ($book) {
            return [
                'id' => (string)$book->getId(),
                'author' => $book->getAuthor(),
                'title' => $book->getTitle(),
                'description' => $book->getDescription(),
                'coverUrl' => $book->getCoverUrl(),
            ];
        }, $booksData);


        return $this->render('vue/books/index.html.twig', [
            'booksData' => json_encode($normalizedBooks)
        ]);
    }

    #[Route('/api/books', name: 'api-get-books', methods: ['GET'])]
    public function getBooks(): Response
    {
        $booksData = $this->bookRepository->findAll();
        $normalizedBooks = array_map(function ($book) {
            return [
                'id' => (string)$book->getId(),
                'author' => $book->getAuthor(),
                'title' => $book->getTitle(),
                'description' => $book->getDescription(),
                'coverUrl' => $book->getCoverUrl(),
            ];
        }, $booksData);

        // Return a JSON response for API
        return $this->json($normalizedBooks);
    }

    #[Route('/api/books/create', name: 'vue-books-create', methods: ['POST'])]
    public function createBook(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true); // Decode JSON payload into an associative array

        // Ensure JSON is valid and contains required data
        if (!$data || !isset($data['title'], $data['author'], $data['description'], $data['coverUrl'])) {
            return new JsonResponse(['message' => 'Invalid data provided'], Response::HTTP_BAD_REQUEST);
        }

        // Map JSON data to a new Book entity
        $book = new Book(
            $data['author'],
            $data['title'],
            $data['description'],
            $data['coverUrl']
        );

        // Save the book to the database
        $this->entityManager->persist($book);
        $this->entityManager->flush();

        // Return a successful JSON response with the created book
        return new JsonResponse([
            'message' => 'Book created successfully',
            'book' => [
                'id' => (string) $book->getId(),
                'author' => $book->getAuthor(),
                'title' => $book->getTitle(),
                'description' => $book->getDescription(),
                'coverUrl' => $book->getCoverUrl(),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/api/books/{id}/update', name: 'vue-books-edit', methods: ['PUT'])]
    public function editBook(string $id, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['title']) || empty($data['author']) || empty($data['description']) || empty($data['coverUrl'])) {
            return new JsonResponse(['message' => 'Invalid data provided'], Response::HTTP_BAD_REQUEST);
        }

        $book = $this->entityManager->getRepository(Book::class)->find($id);

        if (!$book) {
            return new JsonResponse(['message' => 'Book not found'], Response::HTTP_NOT_FOUND);
        }

        $book->setTitle($data['title']);
        $book->setAuthor($data['author']);
        $book->setDescription($data['description']);
        $book->setCoverUrl($data['coverUrl']);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Book updated successfully'], Response::HTTP_OK);
    }
    #[Route('/api/books/{id}/delete', name: 'vue-books-delete', methods: ['DELETE'])]
    public function deleteBook(string $id): JsonResponse
    {
        $book = $this->entityManager->getRepository(Book::class)->find($id);

        if (!$book) {
            return new JsonResponse(['message' => 'Book not found'], Response::HTTP_NOT_FOUND);
        }

        $this->entityManager->remove($book);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Book deleted successfully'], Response::HTTP_NO_CONTENT);
    }

}
