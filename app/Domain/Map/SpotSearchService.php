<?php

declare(strict_types=1);

namespace App\Domain\Map;

use App\Domain\Map\Spots\AbstractSpot;

class SpotSearchService
{
    /** @var array<string, list<string>> */
    private const SYNONYMS = [
        'wc' => ['toilet'],
        'kamar mandi' => ['toilet'],
        'bilas' => ['toilet'],
        'musholla' => ['masjid'],
        'mushola' => ['masjid'],
        'musala' => ['masjid'],
        'sholat' => ['masjid'],
        'salat' => ['masjid'],
        'ibadah' => ['masjid'],
        'kantin' => ['warung'],
        'makan' => ['warung'],
        'minum' => ['warung'],
        'kuliner' => ['warung'],
        'jajan' => ['warung'],
        'saung' => ['gazebo'],
        'gubuk' => ['gazebo'],
        'parkiran' => ['parkir'],
        'gerbang' => ['loket-tiket'],
        'pintu masuk' => ['loket-tiket'],
        'pelampung' => ['sewa-ban'],
        'refleksi' => ['terapi-ikan'],
        'lifeguard' => ['rescue'],
        'p3k' => ['rescue'],
        'rokok' => ['smoking-area'],
        'merokok' => ['smoking-area'],
        'aula' => ['gedung-serba-guna'],
        'gsg' => ['gedung-serba-guna'],
        'kemah' => ['camp'],
        'camping' => ['camp'],
        'outbound' => ['outbond'],
        'evakuasi' => ['titik-kumpul'],
        'joglo' => ['pendopo'],
    ];

    /**
     * @param  array<int, AbstractSpot>  $spots
     * @return list<AbstractSpot>
     */
    public function search(array $spots, string $keyword): array
    {
        $normalized = (string) preg_replace('/\s+/u', ' ', mb_strtolower(trim($keyword)));

        if ($normalized === '') {
            return array_values($spots);
        }

        // Anonymous inner class encapsulating synonym expansion and token matching for this query.
        $matcher = new class($normalized, self::SYNONYMS)
        {
            /** @var list<string> */
            private readonly array $variants;

            /**
             * @param  array<string, list<string>>  $synonyms
             */
            public function __construct(string $query, array $synonyms)
            {
                $variants = [$query];

                foreach ($synonyms as $alias => $targets) {
                    $pattern = '/\b'.preg_quote($alias, '/').'\b/u';
                    if (preg_match($pattern, $query) === 1) {
                        foreach ($targets as $target) {
                            $variants[] = (string) preg_replace($pattern, $target, $query);
                        }
                    }
                }

                $this->variants = array_values(array_unique($variants));
            }

            public function matches(AbstractSpot $spot): bool
            {
                $haystack = mb_strtolower(implode(' ', [
                    $spot->getName(),
                    $spot->getSlug(),
                    $spot->getCategory(),
                    str_replace('-', ' ', $spot->getCategory()),
                ]));

                foreach ($this->variants as $variant) {
                    if ($this->containsAllTokens($haystack, $variant)) {
                        return true;
                    }
                }

                return false;
            }

            private function containsAllTokens(string $haystack, string $phrase): bool
            {
                $tokens = preg_split('/\s+/u', trim($phrase), -1, PREG_SPLIT_NO_EMPTY);

                if ($tokens === false || $tokens === []) {
                    return false;
                }

                foreach ($tokens as $token) {
                    if (! str_contains($haystack, $token)) {
                        return false;
                    }
                }

                return true;
            }
        };

        return array_values(array_filter(
            $spots,
            static fn (AbstractSpot $spot): bool => $matcher->matches($spot),
        ));
    }
}
