<?php

declare(strict_types=1);

namespace App\Domain\Map\Spots;

use App\Domain\Map\Contracts\MapRenderable;
use App\Domain\Map\Coordinate;

abstract class AbstractSpot implements MapRenderable
{
    /**
     * @param  list<array{id: int, image_path: string, caption: ?string, sort_order: int}>  $photos
     */
    public function __construct(
        protected int $id,
        protected string $name,
        protected string $slug,
        protected string $category,
        protected Coordinate $coordinate,
        protected ?string $description = null,
        protected array $photos = [],
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getCoordinate(): Coordinate
    {
        return $this->coordinate;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @return list<array{id: int, image_path: string, caption: ?string, sort_order: int}>
     */
    public function getPhotos(): array
    {
        return $this->photos;
    }

    public function resolveIconPath(): string
    {
        $svgPath = "assets/icons/{$this->category}.svg";

        if (is_file(public_path($svgPath))) {
            return $svgPath;
        }

        return "assets/icons/{$this->category}.png";
    }

    abstract public function canBeReserved(): bool;

    /**
     * @return array<string, mixed>
     */
    abstract public function getStatusMeta(): array;

    abstract public function getRenderMode(): string;

    /**
     * @return array<string, mixed>
     */
    public function toMapPayload(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => $this->category,
            'coordinate' => $this->coordinate->toArray(),
            'icon_path' => $this->resolveIconPath(),
            'description' => $this->description,
            'photos' => $this->photos,
            'render_mode' => $this->getRenderMode(),
            'reservable' => $this->canBeReserved(),
            'status_meta' => $this->getStatusMeta(),
        ];
    }
}
