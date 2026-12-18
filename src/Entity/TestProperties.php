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
use UaResult\Result\Result;
use ValueError;

use function array_key_exists;
use function is_string;

final readonly class TestProperties
{
    /**
     * @param non-empty-string                                                                                    $sourceName
     * @param array<non-empty-string, array{date-first: non-empty-string|null, date-last: non-empty-string|null}> $sources
     *
     * @throws void
     */
    public function __construct(
        private Result $result,
        private string | null $file,
        private string | null $dateFirst,
        private string | null $dateLast,
        private mixed $raw,
        private string $sourceName,
        private array $sources,
    ) {
        // nothing to do
    }

    /**
     * @throws void
     *
     * @api
     */
    public function getResult(): Result
    {
        return $this->result;
    }

    /**
     * @throws void
     *
     * @api
     */
    public function getDateFirst(): string | null
    {
        return $this->dateFirst;
    }

    /**
     * @throws void
     *
     * @api
     */
    public function getDateLast(): string | null
    {
        return $this->dateLast;
    }

    /**
     * @throws void
     *
     * @api
     */
    public function getFile(): string | null
    {
        return $this->file;
    }

    /**
     * @throws void
     *
     * @api
     */
    public function getRaw(): mixed
    {
        return $this->raw;
    }

    /**
     * @return non-empty-string
     *
     * @throws void
     *
     * @api
     */
    public function getSourceName(): string
    {
        return $this->sourceName;
    }

    /**
     * @return array<non-empty-string, array{date-first: non-empty-string|null, date-last: non-empty-string|null}>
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
    public function withDateFirst(string $dateFirst): self
    {
        return clone ($this, ['dateFirst' => $dateFirst]);
    }

    /**
     * @throws void
     *
     * @api
     */
    public function withDateLast(string $dateLast): self
    {
        return clone ($this, ['dateLast' => $dateLast]);
    }

    /**
     * @param non-empty-string $sourceName
     *
     * @throws void
     *
     * @api
     */
    public function withSourceName(string $sourceName): self
    {
        return clone ($this, ['sourceName' => $sourceName]);
    }

    /**
     * @param array<non-empty-string, array{date-first: non-empty-string|null, date-last: non-empty-string|null}> $sources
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
                        $dateNewFirst
                            = array_key_exists('date-first', $sourceDates)
                            && is_string($sourceDates['date-first'])
                         ? DateTimeImmutable::createFromFormat(
                             'Y-m-d',
                             $sourceDates['date-first'],
                         ) : false;

                        $dateNewLast
                            = array_key_exists('date-last', $sourceDates)
                            && is_string($sourceDates['date-last'])
                         ? DateTimeImmutable::createFromFormat(
                             'Y-m-d',
                             $sourceDates['date-last'],
                         ) : false;

                        $dateOldFirst
                            = array_key_exists('date-first', $newSources[$sourceName])
                            && is_string($newSources[$sourceName]['date-first'])
                         ? DateTimeImmutable::createFromFormat(
                             'Y-m-d',
                             $newSources[$sourceName]['date-first'],
                         ) : false;

                        $dateOldLast
                            = array_key_exists('date-last', $newSources[$sourceName])
                            && is_string($newSources[$sourceName]['date-last'])
                         ? DateTimeImmutable::createFromFormat(
                             'Y-m-d',
                             $newSources[$sourceName]['date-last'],
                         ) : false;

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
