<?php
declare(strict_types=1);

namespace FlipPlay;

use FlipPlay\Media\Media;

class Library
{
    /** @var Media[] */
    private array $mediaList = [];

    public function addMedia(Media $media): bool
    {
        if ($this->findMediaById($media->getId()) !== null) {
            return false;
        }

        $this->mediaList[] = $media;
        return true;
    }

    /** @return Media[] */
    public function getAllMedia(): array
    {
        return $this->mediaList;
    }

    public function showAllMedia(): void
    {
        if ($this->mediaList === []) {
            echo "Library masih kosong.\n";
            return;
        }

        foreach ($this->mediaList as $index => $media) {
            echo ($index + 1) . '. ' . $media->getDetail() . "\n";
        }
    }

    public function findMediaByTitle(string $title): ?Media
    {
        foreach ($this->mediaList as $media) {
            if (stripos($media->getTitle(), trim($title)) !== false) {
                return $media;
            }
        }
        return null;
    }

    public function findMediaById(string $id): ?Media
    {
        foreach ($this->mediaList as $media) {
            if ($media->getId() === $id) {
                return $media;
            }
        }
        return null;
    }

    public function getTotalMedia(): int
    {
        return count($this->mediaList);
    }
}
