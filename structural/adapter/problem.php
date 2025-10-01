<?php

declare(strict_types=1);

class FacebookWall
{
    public function getMessages(): array
    {
        return [];
    }

    public function getPosts(): array
    {
        return [];
    }
}

class MySpaceWall
{
    public function listMessages(): array
    {
        return [];
    }

    public function listPosts(): array
    {
        return [];
    }
}

foreach ([new FacebookWall(), new MySpaceWall()] as $wall) {
    if ($wall instanceof MySpaceWall) {
        // Messages
        $wall->listMessages();

        // Posts
        $wall->listPosts();
    }

    if ($wall instanceof FacebookWall) {
        // Messages
        $wall->getMessages();

        // Posts
        $wall->getPosts();
    }
}
