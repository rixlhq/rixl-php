<?php

namespace Rixl\Sdk\Media\V1\Projects\Item\Videos\Item\Chapters\Item;

/**
 * DeleteVideoChapter
*/
class WithStart_time_secItemRequestBuilderDeleteQueryParameters 
{
    /**
     * @QueryParameter("expected_revision")
     * @var string|null $expectedRevision Revision the edit was based on. If the chapters have changed since, the request fails with ABORTED (HTTP 409) and the current chapters in the error details. Omit to apply the edit to the latest chapters.
    */
    public ?string $expectedRevision = null;
    
    /**
     * Instantiates a new WithStart_time_secItemRequestBuilderDeleteQueryParameters and sets the default values.
     * @param string|null $expected_revision Revision the edit was based on. If the chapters have changed since, the request fails with ABORTED (HTTP 409) and the current chapters in the error details. Omit to apply the edit to the latest chapters.
    */
    public function __construct(?string $expected_revision = null) {
        $this->expectedRevision = $expected_revision;
    }

}
