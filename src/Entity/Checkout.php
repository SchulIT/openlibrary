<?php

namespace App\Entity;

use DateTime;
use DateTimeImmutable;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Checkout {
    use IdTrait;
    use UuidTrait;

    #[ORM\ManyToOne(targetEntity: Book::class, inversedBy: 'checkouts')]
    #[ORM\JoinColumn(onDelete: 'CASCADE')]
    private Book $book;

    #[ORM\ManyToOne(targetEntity: Borrower::class, inversedBy: 'checkouts')]
    #[ORM\JoinColumn(onDelete: 'SET NULL')]
    private ?Borrower $borrower = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    #[Assert\NotNull]
    private ?DateTimeImmutable $start;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    #[Assert\NotNull]
    private ?DateTimeImmutable $expectedEnd;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?DateTimeImmutable $end;

    #[ORM\Column(type: Types::STRING, nullable: true)]
    #[Assert\NotBlank(allowNull: true)]
    #[Gedmo\Blameable(field: 'end')]
    private ?string $acceptedBy = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $comment;

    use TimestampableOnCreateTrait;
    use TimestampableOnUpdateTrait;

    public function __construct() {
        $this->uuid = Uuid::v4()->toString();
    }

    public function getBook(): Book {
        return $this->book;
    }

    public function setBook(Book $book): Checkout {
        $this->book = $book;
        return $this;
    }

    public function getBorrower(): ?Borrower {
        return $this->borrower;
    }

    public function setBorrower(?Borrower $borrower): Checkout {
        $this->borrower = $borrower;
        return $this;
    }

    public function getStart(): DateTimeImmutable {
        return $this->start;
    }

    public function setStart(DateTimeImmutable $start): Checkout {
        $this->start = $start;
        return $this;
    }

    public function getExpectedEnd(): DateTimeImmutable {
        return $this->expectedEnd;
    }

    public function setExpectedEnd(DateTimeImmutable $expectedEnd): Checkout {
        $this->expectedEnd = $expectedEnd;
        return $this;
    }

    public function getEnd(): ?DateTimeImmutable {
        return $this->end;
    }

    public function setEnd(?DateTimeImmutable $end): Checkout {
        $this->end = $end;
        return $this;
    }

    public function getAcceptedBy(): ?string {
        return $this->acceptedBy;
    }

    public function setAcceptedBy(?string $acceptedBy): Checkout {
        $this->acceptedBy = $acceptedBy;
        return $this;
    }

    public function getComment(): ?string {
        return $this->comment;
    }

    public function appendComment(string $comment, string $delimiter = '\n'): Checkout {
        if(empty($this->comment)) {
            $this->comment = trim($comment);
        } else {
            $this->comment .= $delimiter . $comment;
        }

        return $this;
    }

    public function setComment(?string $comment): Checkout {
        $this->comment = $comment;
        return $this;
    }

    public function isOverdue(DateTimeInterface $today): bool {
        return $this->end === null && $this->expectedEnd < $today;
    }

    public function wasReturnedLate(): bool {
        if($this->end === null) {
            return false;
        }

        return $this->expectedEnd < $this->end;
    }

    public function lateDays(): int {
        if($this->end === null) {
            return 0;
        }

        $diff = $this->expectedEnd->diff($this->end);
        return $diff->days;
    }
}
