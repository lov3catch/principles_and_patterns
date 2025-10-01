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

interface SocialNetworkWallInterface
{
    public function messages(): array;

    public function posts(): array;
}

class FacebookWallAdapter implements SocialNetworkWallInterface
{
    public function messages(): array
    {
        return (new FacebookWall())->getMessages();
    }

    public function posts(): array
    {
        return (new FacebookWall())->getPosts();
    }
}

class MySpaceWallAdapter implements SocialNetworkWallInterface
{
    public function messages(): array
    {
        return (new MySpaceWall())->listMessages();
    }

    public function posts(): array
    {
        return (new MySpaceWall())->listPosts();
    }
}

foreach ([new FacebookWallAdapter(), new MySpaceWallAdapter()] as $wall) {
    // Messages
    $wall->messages();

    // Posts
    $wall->posts();
}
