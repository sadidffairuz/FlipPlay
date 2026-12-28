<?php
declare(strict_types=1);

namespace FlipPlay\Media;

abstract class Media
{
    protected string $id;
    protected string $title;
    protected string $creator;

    public function __construct(string $id, string $title, string $creator)
    {
        $this->id = $id;
        $this->title = $title;
        $this->creator = $creator;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getCreator(): string
    {
        return $this->creator;
    }

    abstract public function getDetail(): string;
}
