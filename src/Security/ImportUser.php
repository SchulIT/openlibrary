<?php

namespace App\Security\ImportUser;

use Override;
use Symfony\Component\Security\Core\User\UserInterface;

class ImportUser implements UserInterface {

    #[Override]
    public function getRoles(): array {
        return ['ROLE_IMPORT'];
    }

    #[Override]
    public function getUserIdentifier(): string {
        return 'import';
    }
}
