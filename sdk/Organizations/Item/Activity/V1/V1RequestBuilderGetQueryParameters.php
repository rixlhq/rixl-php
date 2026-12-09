<?php

namespace Rixl\Sdk\Organizations\Item\Activity\V1;

use DateTime;

/**
 * ListActivity
*/
class V1RequestBuilderGetQueryParameters 
{
    /**
     * @QueryParameter("action_prefix")
     * @var string|null $actionPrefix 
    */
    public ?string $actionPrefix = null;
    
    /**
     * @QueryParameter("actor_id")
     * @var string|null $actorId 
    */
    public ?string $actorId = null;
    
    /**
     * @QueryParameter("actor_type")
     * @var string|null $actorType 
    */
    public ?string $actorType = null;
    
    /**
     * @QueryParameter("occurred_from")
     * @var DateTime|null $occurredFrom A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
    */
    public ?DateTime $occurredFrom = null;
    
    /**
     * @QueryParameter("occurred_to")
     * @var DateTime|null $occurredTo A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
    */
    public ?DateTime $occurredTo = null;
    
    /**
     * @QueryParameter("page_size")
     * @var int|null $pageSize 
    */
    public ?int $pageSize = null;
    
    /**
     * @QueryParameter("page_token")
     * @var string|null $pageToken 
    */
    public ?string $pageToken = null;
    
    /**
     * @QueryParameter("resource_id")
     * @var string|null $resourceId 
    */
    public ?string $resourceId = null;
    
    /**
     * @QueryParameter("resource_type")
     * @var string|null $resourceType 
    */
    public ?string $resourceType = null;
    
    /**
     * Instantiates a new V1RequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $action_prefix 
     * @param string|null $actor_id 
     * @param string|null $actor_type 
     * @param DateTime|null $occurred_from A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @param DateTime|null $occurred_to A point in time in RFC 3339 format, with up to nanosecond precision. Output uses UTC (`Z`); input may use an offset from UTC.
     * @param int|null $page_size 
     * @param string|null $page_token 
     * @param string|null $resource_id 
     * @param string|null $resource_type 
    */
    public function __construct(?string $action_prefix = null, ?string $actor_id = null, ?string $actor_type = null, ?DateTime $occurred_from = null, ?DateTime $occurred_to = null, ?int $page_size = null, ?string $page_token = null, ?string $resource_id = null, ?string $resource_type = null) {
        $this->actionPrefix = $action_prefix;
        $this->actorId = $actor_id;
        $this->actorType = $actor_type;
        $this->occurredFrom = $occurred_from;
        $this->occurredTo = $occurred_to;
        $this->pageSize = $page_size;
        $this->pageToken = $page_token;
        $this->resourceId = $resource_id;
        $this->resourceType = $resource_type;
    }

}
