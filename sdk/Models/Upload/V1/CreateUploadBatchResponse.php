<?php

namespace Rixl\Sdk\Models\Upload\V1;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateUploadBatchResponse implements Parsable 
{
    /**
     * @var int|null $failed The failed property
    */
    private ?int $failed = null;
    
    /**
     * @var array<BatchUploadResult>|null $results One result per item, in request order.
    */
    private ?array $results = null;
    
    /**
     * @var int|null $succeeded The succeeded property
    */
    private ?int $succeeded = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateUploadBatchResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateUploadBatchResponse {
        return new CreateUploadBatchResponse();
    }

    /**
     * Gets the failed property value. The failed property
     * @return int|null
    */
    public function getFailed(): ?int {
        return $this->failed;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'failed' => fn(ParseNode $n) => $o->setFailed($n->getIntegerValue()),
            'results' => fn(ParseNode $n) => $o->setResults($n->getCollectionOfObjectValues([BatchUploadResult::class, 'createFromDiscriminatorValue'])),
            'succeeded' => fn(ParseNode $n) => $o->setSucceeded($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the results property value. One result per item, in request order.
     * @return array<BatchUploadResult>|null
    */
    public function getResults(): ?array {
        return $this->results;
    }

    /**
     * Gets the succeeded property value. The succeeded property
     * @return int|null
    */
    public function getSucceeded(): ?int {
        return $this->succeeded;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('failed', $this->getFailed());
        $writer->writeCollectionOfObjectValues('results', $this->getResults());
        $writer->writeIntegerValue('succeeded', $this->getSucceeded());
    }

    /**
     * Sets the failed property value. The failed property
     * @param int|null $value Value to set for the failed property.
    */
    public function setFailed(?int $value): void {
        $this->failed = $value;
    }

    /**
     * Sets the results property value. One result per item, in request order.
     * @param array<BatchUploadResult>|null $value Value to set for the results property.
    */
    public function setResults(?array $value): void {
        $this->results = $value;
    }

    /**
     * Sets the succeeded property value. The succeeded property
     * @param int|null $value Value to set for the succeeded property.
    */
    public function setSucceeded(?int $value): void {
        $this->succeeded = $value;
    }

}
