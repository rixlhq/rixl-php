<?php

namespace Rixl\Sdk\Media\V1\Projects\Item\Videos\Item\Chapters;

use Microsoft\Kiota\Abstractions\QueryParameter;

/**
 * UpdateVideoChapters
*/
class ChaptersRequestBuilderDeleteQueryParameters 
{
    /**
     * @QueryParameter("chapters%2Estart_time_sec")
     * @var float|null $chaptersStartTimeSec 
    */
    public ?float $chaptersStartTimeSec = null;
    
    /**
     * @QueryParameter("chapters%2Etitle")
     * @var string|null $chaptersTitle 
    */
    public ?string $chaptersTitle = null;
    
    /**
     * @QueryParameter("expected_revision")
     * @var string|null $expectedRevision Revision the edit was based on. If the chapters have changed since, the request fails with ABORTED (HTTP 409) and the current chapters in the error details. Omit to apply the edit to the latest chapters.
    */
    public ?string $expectedRevision = null;
    
    /**
     * Instantiates a new ChaptersRequestBuilderDeleteQueryParameters and sets the default values.
     * @param float|null $chaptersStart_time_sec 
     * @param string|null $chaptersTitle 
     * @param string|null $expected_revision Revision the edit was based on. If the chapters have changed since, the request fails with ABORTED (HTTP 409) and the current chapters in the error details. Omit to apply the edit to the latest chapters.
    */
    public function __construct(?float $chaptersStart_time_sec = null, ?string $chaptersTitle = null, ?string $expected_revision = null) {
        $this->chaptersStartTimeSec = $chaptersStart_time_sec;
        $this->chaptersTitle = $chaptersTitle;
        $this->expectedRevision = $expected_revision;
    }

}
