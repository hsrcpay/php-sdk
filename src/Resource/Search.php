<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Exception\ValidationException;
use Hsrcpay\Model\SearchHit;
use Hsrcpay\RequestOptions;

/**
 * Search across the resources of one account.
 *
 * @phpstan-import-type SearchParamsParams from \Hsrcpay\Params
 */
final class Search extends AbstractResource
{
    /**
     * The resources of one category that match `$text` (at least 3 characters), as a plain list (not paginated).
     *
     * @param SearchParamsParams $params `account_id` and `category` are both required
     *
     * @return list<SearchHit>
     */
    public function query(string $text, array $params, ?RequestOptions $options = null): array
    {
        if (mb_strlen($text) < 3) {
            throw new ValidationException('search.query params', ['query: must be at least 3 characters']);
        }
        $query = $this->toQuery($this->params($params, 'SearchParams', 'search.query params'));

        return $this->listOf($this->request('GET', '/v1/search/'.rawurlencode($text), $query, $options), SearchHit::class);
    }
}
