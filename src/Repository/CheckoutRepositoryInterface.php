<?php

namespace App\Repository;

use App\Entity\Borrower;
use App\Entity\Checkout;
use DateTime;
use DateTimeImmutable;

interface CheckoutRepositoryInterface {

    public function findOneById(int $id): ?Checkout;

    /**
     * @param Borrower $borrower
     * @return Checkout[]
     */
    public function findActiveByBorrower(Borrower $borrower): array;

    public function hasActiveCheckouts(Borrower $borrower): bool;

    public function countActive(): int;

    public function countOverdue(DateTimeImmutable $today): int;

    public function countAll(): int;

    /**
     * @param PaginationQuery $paginationQuery
     * @param DateTimeImmutable|null $start
     * @param DateTimeImmutable|null $end
     * @param bool $onlyActive
     * @param string|null $query
     * @return PaginatedResult<Checkout>
     */
    public function find(PaginationQuery $paginationQuery, ?DateTimeImmutable $start = null, ?DateTimeImmutable $end = null, bool $onlyActive = false, bool $onlyOverdue = false, ?string $query = null): PaginatedResult;

    /**
     * @return Checkout[]
     */
    public function findAllOverdue(): array;

    public function persist(Checkout $checkout): void;
    public function remove(Checkout $checkout): void;
}
