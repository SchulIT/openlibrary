<?php

namespace App\Repository;

namespace App\Repository;

use SortDirection;

class OrderBy {
    public const SortDirection DefaultOrderDirection = SortDirection::Ascending;

    /**
     * @param array $allowedColumnNames
     * @param string|null $columnName
     * @param SortDirection $order
     */
    public function __construct(
        public readonly array $allowedColumnNames,
        public string|null $columnName,
        public SortDirection $order = self::DefaultOrderDirection
    ) { }


}
