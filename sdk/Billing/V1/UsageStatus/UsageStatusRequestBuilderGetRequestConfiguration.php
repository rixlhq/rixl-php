<?php

namespace Rixl\Sdk\Billing\V1\UsageStatus;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class UsageStatusRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var UsageStatusRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?UsageStatusRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new UsageStatusRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param UsageStatusRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?UsageStatusRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new UsageStatusRequestBuilderGetQueryParameters.
     * @param string|null $org_id 
     * @return UsageStatusRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $org_id = null): UsageStatusRequestBuilderGetQueryParameters {
        return new UsageStatusRequestBuilderGetQueryParameters($org_id);
    }

}
