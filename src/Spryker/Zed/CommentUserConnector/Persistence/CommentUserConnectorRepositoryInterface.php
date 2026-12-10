<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\CommentUserConnector\Persistence;

interface CommentUserConnectorRepositoryInterface
{
    public function isUserCommentAuthor(int $idUser, int $idComment): bool;

    public function isUserCommentAuthorByUuid(int $idUser, string $uuid): bool;
}
