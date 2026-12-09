<?php

namespace Rixl\Sdk\Models\Activity\V1;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ListActivityResponse implements Parsable 
{
    /**
     * @var string|null $next_page_token The next_page_token property
    */
    private ?string $next_page_token = null;
    
    /**
     * @var array<ActivityRecord>|null $records The records property
    */
    private ?array $records = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ListActivityResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ListActivityResponse {
        return new ListActivityResponse();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'next_page_token' => fn(ParseNode $n) => $o->setNextPageToken($n->getStringValue()),
            'records' => fn(ParseNode $n) => $o->setRecords($n->getCollectionOfObjectValues([ActivityRecord::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the next_page_token property value. The next_page_token property
     * @return string|null
    */
    public function getNextPageToken(): ?string {
        return $this->next_page_token;
    }

    /**
     * Gets the records property value. The records property
     * @return array<ActivityRecord>|null
    */
    public function getRecords(): ?array {
        return $this->records;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('next_page_token', $this->getNextPageToken());
        $writer->writeCollectionOfObjectValues('records', $this->getRecords());
    }

    /**
     * Sets the next_page_token property value. The next_page_token property
     * @param string|null $value Value to set for the next_page_token property.
    */
    public function setNextPageToken(?string $value): void {
        $this->next_page_token = $value;
    }

    /**
     * Sets the records property value. The records property
     * @param array<ActivityRecord>|null $value Value to set for the records property.
    */
    public function setRecords(?array $value): void {
        $this->records = $value;
    }

}
