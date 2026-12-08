<?php

namespace Rixl\Sdk\Media\V1\Projects\Item\Videos\Item\Poster;

use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Rixl\Sdk\Media\V1\Projects\Item\Videos\Item\Poster\Frame\FrameRequestBuilder;

/**
 * Builds and executes requests for operations under /media/v1/projects/{project_id}/videos/{video_id}/poster
*/
class PosterRequestBuilder extends BaseRequestBuilder 
{
    /**
     * The frame property
    */
    public function frame(): FrameRequestBuilder {
        return new FrameRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new PosterRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/media/v1/projects/{project_id}/videos/{video_id}/poster');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

}
