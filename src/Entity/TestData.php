<?php

/**
 * This file is part of the browscap-helper package.
 *
 * Copyright (c) 2015-2026, Thomas Mueller <mimmi20@live.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace BrowscapHelper\Entity;

use DateTimeImmutable;
use ValueError;

use function array_key_exists;

final readonly class TestData
{
    /**
     * @param array<non-empty-string, non-empty-string>                                                 $headers
     * @param array<non-empty-string, array{date-first: non-empty-string, date-last: non-empty-string}> $sources
     *
     * @throws void
     */
    public function __construct(
        private array $headers,
        private DateTimeImmutable $dateFirst,
        private DateTimeImmutable $dateLast,
        private array $sources,
    ) {
        // nothing to do
    }

    /**
     * @return array<non-empty-string, non-empty-string>
     *
     * @throws void
     *
     * @api
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * @throws void
     *
     * @api
     */
    public function getDateFirst(): DateTimeImmutable
    {
        return $this->dateFirst;
    }

    /**
     * @throws void
     *
     * @api
     */
    public function getDateLast(): DateTimeImmutable
    {
        return $this->dateLast;
    }

    /**
     * @return array<non-empty-string, array{date-first: non-empty-string, date-last: non-empty-string}>
     *
     * @throws void
     *
     * @api
     */
    public function getSources(): array
    {
        return $this->sources;
    }

    /**
     * @throws void
     *
     * @api
     */
    public function withDateFirst(DateTimeImmutable $dateFirst): self
    {
        return clone ($this, ['dateFirst' => $dateFirst]);
    }

    /**
     * @throws void
     *
     * @api
     */
    public function withDateLast(DateTimeImmutable $dateLast): self
    {
        return clone ($this, ['dateLast' => $dateLast]);
    }

    /**
     * @param array<non-empty-string, array{date-first: non-empty-string, date-last: non-empty-string}> $sources
     *
     * @throws void
     *
     * @api
     */
    public function withSources(array $sources): self
    {
        if ($this->sources === []) {
            $newSources = $sources;
        } else {
            $newSources = $this->sources;

            foreach ($sources as $sourceName => $sourceDates) {
                if (!array_key_exists($sourceName, $newSources)) {
                    $newSources[$sourceName] = $sourceDates;
                } else {
                    try {
                        $dateNewFirst = DateTimeImmutable::createFromFormat(
                            'Y-m-d',
                            $sourceDates['date-first'],
                        );
                        $dateNewLast  = DateTimeImmutable::createFromFormat(
                            'Y-m-d',
                            $sourceDates['date-last'],
                        );

                        $dateOldFirst = DateTimeImmutable::createFromFormat(
                            'Y-m-d',
                            $newSources[$sourceName]['date-first'],
                        );
                        $dateOldLast  = DateTimeImmutable::createFromFormat(
                            'Y-m-d',
                            $newSources[$sourceName]['date-last'],
                        );

                        if (
                            $dateNewFirst !== false
                            && $dateOldFirst !== false
                            && $dateOldFirst > $dateNewFirst
                        ) {
                            $newSources[$sourceName]['date-first'] = $dateNewFirst->format('Y-m-d');
                        }

                        if (
                            $dateNewLast !== false
                            && $dateOldLast !== false
                            && $dateOldLast < $dateNewLast
                        ) {
                            $newSources[$sourceName]['date-last'] = $dateOldLast->format('Y-m-d');
                        }
                    } catch (ValueError) {
                        // do nothing
                    }
                }
            }
        }

        return clone ($this, ['sources' => $newSources]);
    }
}
