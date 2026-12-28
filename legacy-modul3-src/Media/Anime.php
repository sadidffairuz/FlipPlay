<?php
declare(strict_types=1);

namespace FlipPlay\Media;

class Anime extends Media
{
    private int $episodes;
    private string $genre;
    private float $score;

    public function __construct(
        string $id,
        string $title,
        string $creator,
        int $episodes,
        string $genre,
        float $score
    ) {
        parent::__construct($id, $title, $creator);
        $this->episodes = max(0, $episodes);
        $this->genre = $genre;
        $this->score = $score;
    }

    public function getEpisodes(): int
    {
        return $this->episodes;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function getScore(): float
    {
        return $this->score;
    }

    public function getDetail(): string
    {
        $episodeLabel = $this->episodes > 0 ? $this->episodes . ' episode' : 'episode belum diketahui';
        return "[Anime] {$this->title} | Studio/Creator: {$this->creator} | Genre: {$this->genre} | {$episodeLabel} | Score: {$this->score}";
    }
}
