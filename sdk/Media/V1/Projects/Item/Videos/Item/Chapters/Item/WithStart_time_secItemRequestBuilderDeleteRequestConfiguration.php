<?php

namespace Rixl\Sdk\Media\V1\Projects\Item\Videos\Item\Chapters\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class WithStart_time_secItemRequestBuilderDeleteRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var WithStart_time_secItemRequestBuilderDeleteQueryParameters|null $queryParameters Request query parameters
    */
    public ?WithStart_time_secItemRequestBuilderDeleteQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new WithStart_time_secItemRequestBuilderDeleteRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param WithStart_time_secItemRequestBuilderDeleteQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?WithStart_time_secItemRequestBuilderDeleteQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new WithStart_time_secItemRequestBuilderDeleteQueryParameters.
     * @param string|null $expected_revision Revision the edit was based on. If the chapters have changed since, the request fails with ABORTED (HTTP 409) and the current chapters in the error details. Omit to apply the edit to the latest chapters.
     * @return WithStart_time_secItemRequestBuilderDeleteQueryParameters
    */
    public static function createQueryParameters(?string $expected_revision = null): WithStart_time_secItemRequestBuilderDeleteQueryParameters {
        return new WithStart_time_secItemRequestBuilderDeleteQueryParameters($expected_revision);
    }

}
