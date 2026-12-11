<?php

declare(strict_types=1);

namespace Hsrcpay;

/**
 * One page of a list endpoint. Pages start at 1.
 *
 * Iterate the page itself for its items, or `autoPagingIterator()` to walk every item across all pages:
 *
 * ```php
 * foreach ($client->payments->list(['limit' => 100])->autoPagingIterator() as $payment) { ... }
 * ```
 *
 * @template T of HsrcpayObject
 *
 * @implements \IteratorAggregate<int, T>
 */
final class Page implements \IteratorAggregate, \Countable
{
    /**
     * @param list<T>                              $data      items of this page
     * @param int                                  $total     number of items across all pages
     * @param int                                  $page      number of this page, starting at 1
     * @param int                                  $limit     page size that was applied
     * @param int                                  $pages     number of pages
     * @param (\Closure(int): Page<T>)|null        $fetchPage loads another page with the same filters
     */
    public function __construct(
        public readonly array $data,
        public readonly int $total,
        public readonly int $page,
        public readonly int $limit,
        public readonly int $pages,
        private readonly ?\Closure $fetchPage = null,
    ) {
    }

    /** Whether a page comes after this one. */
    public function hasNext(): bool
    {
        return $this->page < $this->pages;
    }

    /**
     * The next page, or `null` on the last one.
     *
     * @return Page<T>|null
     */
    public function nextPage(): ?self
    {
        if (!$this->hasNext() || null === $this->fetchPage) {
            return null;
        }

        return ($this->fetchPage)($this->page + 1);
    }

    /**
     * Every item from this page on, loading the following pages on demand.
     *
     * @return \Generator<int, T>
     */
    public function autoPagingIterator(): \Generator
    {
        $page = $this;
        while (null !== $page) {
            foreach ($page->data as $item) {
                yield $item;
            }
            $page = $page->nextPage();
        }
    }

    /**
     * @return \ArrayIterator<int, T>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->data);
    }

    public function count(): int
    {
        return \count($this->data);
    }
}
