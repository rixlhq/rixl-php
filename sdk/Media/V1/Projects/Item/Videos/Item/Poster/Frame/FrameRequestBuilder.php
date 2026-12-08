<?php

namespace Rixl\Sdk\Media\V1\Projects\Item\Videos\Item\Poster\Frame;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Rixl\Sdk\Models\Error;
use Rixl\Sdk\Models\Videos\V1\PosterFrameRequest;

/**
 * Builds and executes requests for operations under /media/v1/projects/{project_id}/videos/{video_id}/poster/frame
*/
class FrameRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new FrameRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/media/v1/projects/{project_id}/videos/{video_id}/poster/frame');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Queues a frame grab at timestamp_seconds that replaces the poster once the video processor completes it. A newer request for the same video supersedes a pending one.
     * @param FramePostRequestBody $body The request body
     * @param FrameRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PosterFrameRequest|null>
     * @throws Exception
    */
    public function post(FramePostRequestBody $body, ?FrameRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                'XXX' => [Error::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [PosterFrameRequest::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Queues a frame grab at timestamp_seconds that replaces the poster once the video processor completes it. A newer request for the same video supersedes a pending one.
     * @param FramePostRequestBody $body The request body
     * @param FrameRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(FramePostRequestBody $body, ?FrameRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return FrameRequestBuilder
    */
    public function withUrl(string $rawUrl): FrameRequestBuilder {
        return new FrameRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
