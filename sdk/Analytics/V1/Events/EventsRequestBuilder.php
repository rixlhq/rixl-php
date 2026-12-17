<?php

namespace Rixl\Sdk\Analytics\V1\Events;

use Exception;
use Http\Promise\Promise;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;
use Rixl\Sdk\Models\Analytics\V1\TrackEventsRequest;
use Rixl\Sdk\Models\Error;
use Rixl\Sdk\Models\Google\Protobuf\EscapedEmpty;

/**
 * Builds and executes requests for operations under /analytics/v1/events
*/
class EventsRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new EventsRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/analytics/v1/events');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * The batch is all-or-nothing from the caller's point of view:   - OK: every event in the batch is persisted.   - INVALID_ARGUMENT: the batch was rejected before anything was written.     Fix the payload; retrying it unchanged fails again.   - UNAVAILABLE (with google.rpc.RetryInfo) or DEADLINE_EXCEEDED: some or all     events may not be persisted. Retry the same batch after the advised delay. Retries are safe when every event carries a stable event_id and the retry resends the same set of events: events already persisted by an earlier attempt are deduplicated instead of counted again. Events without an event_id get a server-generated identity and are counted again on retry.
     * @param TrackEventsRequest $body The request body
     * @param EventsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<EscapedEmpty|null>
     * @throws Exception
    */
    public function post(TrackEventsRequest $body, ?EventsRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                'XXX' => [Error::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [EscapedEmpty::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * The batch is all-or-nothing from the caller's point of view:   - OK: every event in the batch is persisted.   - INVALID_ARGUMENT: the batch was rejected before anything was written.     Fix the payload; retrying it unchanged fails again.   - UNAVAILABLE (with google.rpc.RetryInfo) or DEADLINE_EXCEEDED: some or all     events may not be persisted. Retry the same batch after the advised delay. Retries are safe when every event carries a stable event_id and the retry resends the same set of events: events already persisted by an earlier attempt are deduplicated instead of counted again. Events without an event_id get a server-generated identity and are counted again on retry.
     * @param TrackEventsRequest $body The request body
     * @param EventsRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(TrackEventsRequest $body, ?EventsRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * @return EventsRequestBuilder
    */
    public function withUrl(string $rawUrl): EventsRequestBuilder {
        return new EventsRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
