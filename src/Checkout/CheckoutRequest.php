<?php

namespace App\Checkout;

use App\Entity\Book;
use App\Entity\Borrower;
use App\Validator\BookCheckoutable;
use DateTimeImmutable;
use Symfony\Component\Validator\Constraints as Assert;

class CheckoutRequest {
    #[Assert\NotNull]
    #[BookCheckoutable]
    public Book $book;

    #[Assert\NotNull]
    public DateTimeImmutable $expectedEnd;

    #[Assert\NotNull]
    public Borrower $borrower;
}
