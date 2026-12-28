<?php
declare(strict_types=1);

namespace FlipPlay;

use FlipPlay\Media\Media;

class User
{
    private string $name;
    private string $userId;

    /** @var Media[] */
    private array $collection = [];

    public function __construct(string $name, string $userId)
    {
        $this->name = $name;
        $this->userId = $userId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getUserId(): string
    {
        return $this->userId;
    }

    public function addToCollection(?Media $media): bool
    {
        if ($media === null) {
            return false;
        }

        foreach ($this->collection as $item) {
            if ($item->getId() === $media->getId()) {
                return false;
            }
        }

        $this->collection[] = $media;
        return true;
    }

    /** @return Media[] */
    public function getCollection(): array
    {
        return $this->collection;
    }

    public function showCollection(): void
    {
        if ($this->collection === []) {
            echo "Koleksi masih kosong.\n";
            return;
        }

        foreach ($this->collection as $index => $media) {
            echo ($index + 1) . '. ' . $media->getDetail() . "\n";
        }
    }

    public function getCollectionCount(): int
    {
        return count($this->collection);
    }

    public function removeFromCollection(string $id): bool
    {
        foreach ($this->collection as $index => $media) {
            if ($media->getId() === $id) {
                array_splice($this->collection, $index, 1);
                return true;
            }
        }
        return false;
    }
}
