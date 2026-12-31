<?php

namespace Rixl\Sdk\Organizations\Item\ApiKeys\V1\Item\Rotate;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Rixl\Sdk\Models\Apikeys\V1\RotateApiKeyResponse;
use Rixl\Sdk\Models\Error;

/**
 * Builds and executes requests for operations under /organizations/{org_id}/api-keys/v1/{key_id}/rotate
*/
class RotateRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new RotateRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/organizations/{org_id}/api-keys/v1/{key_id}/rotate');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * RotateApiKey
     * @param RotatePostRequestBody $body An empty body replaces the secret immediately and every earlier secret stops working. overlap_seconds stages the rotation instead: the current secret keeps working until the deadline, and staging again while an overlap is active fails. replace_pending reissues the new secret during an active overlap without moving or extending the previous secret's deadline.rotate_api_key.single_mode // overlap_seconds and replace_pending are mutually exclusive
     * @param RotateRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<RotateApiKeyResponse|null>
     * @throws Exception
    */
    public function post(RotatePostRequestBody $body, ?RotateRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                'XXX' => [Error::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [RotateApiKeyResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * RotateApiKey
     * @param RotatePostRequestBody $body An empty body replaces the secret immediately and every earlier secret stops working. overlap_seconds stages the rotation instead: the current secret keeps working until the deadline, and staging again while an overlap is active fails. replace_pending reissues the new secret during an active overlap without moving or extending the previous secret's deadline.rotate_api_key.single_mode // overlap_seconds and replace_pending are mutually exclusive
     * @param RotateRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(RotatePostRequestBody $body, ?RotateRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return RotateRequestBuilder
    */
    public function withUrl(string $rawUrl): RotateRequestBuilder {
        return new RotateRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
