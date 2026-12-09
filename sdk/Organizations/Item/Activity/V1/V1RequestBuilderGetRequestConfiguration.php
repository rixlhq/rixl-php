<?php

namespace Rixl\Sdk\Organizations\Item\Activity\V1;

use DateTime;
use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class V1RequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var V1RequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?V1RequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new V1RequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param V1RequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?V1RequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new V1RequestBuilderGetQueryParameters.
     * @param string|null $action_prefix 
     * @param string|null $actor_id 
     * @param string|null $actor_type 
     * @param DateTime|null $occurred_from A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @param DateTime|null $occurred_to A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @param int|null $page_size 
     * @param string|null $page_token 
     * @param string|null $resource_id 
     * @param string|null $resource_type 
     * @return V1RequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $action_prefix = null, ?string $actor_id = null, ?string $actor_type = null, ?DateTime $occurred_from = null, ?DateTime $occurred_to = null, ?int $page_size = null, ?string $page_token = null, ?string $resource_id = null, ?string $resource_type = null): V1RequestBuilderGetQueryParameters {
        return new V1RequestBuilderGetQueryParameters($action_prefix, $actor_id, $actor_type, $occurred_from, $occurred_to, $page_size, $page_token, $resource_id, $resource_type);
    }

}
