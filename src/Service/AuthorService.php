<?php

namespace App\Service;

use App\Repository\AuthorRepository;

class AuthorService
{
    public function modifyAuthorNbBooks(AuthorRepository $authorRepository)
    {
        // Logic to modify author's number of books
        $authors = $authorRepository->findAll();
        foreach ($authors as $author) {
            $author->setNbBooks($author->getNbBooks() * 10);
        }
        return $authors;
    }
}